<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LearningService
{
    public function __construct(private ProgressService $progress) {}

    public function myLearning(User $user): array
    {
        return $user->enrollments()
            ->with(['course.instructor', 'course.category', 'course.lessons'])
            ->where('status', 'active')
            ->latest('enrolled_at')
            ->get()
            ->map(function (Enrollment $enrollment) use ($user) {
                $course = $enrollment->course;
                $summary = $this->progress->summary($user, $course);
                $resumeLesson = $enrollment->last_lesson_id
                    ? $course->lessons()->whereKey($enrollment->last_lesson_id)->where('status', 'published')->first()
                    : null;

                if (! $resumeLesson) {
                    $resumeLesson = $course->lessons()->where('status', 'published')->first();
                }

                return [
                    'id' => $enrollment->id,
                    'course' => [
                        'id' => $course->id,
                        'title' => $course->title,
                        'slug' => $course->slug,
                        'thumbnail_url' => $course->thumbnail ? url(Storage::disk('public')->url($course->thumbnail)) : null,
                        'instructor_name' => $course->instructor?->name,
                        'category' => $course->category?->name,
                    ],
                    'progress' => $summary,
                    'resume_lesson_id' => $resumeLesson?->id,
                    'enrolled_at' => $enrollment->enrolled_at?->toISOString(),
                ];
            })
            ->values()
            ->all();
    }

    public function course(User $user, Course $course): array
    {
        $this->requireAccess($user, $course);

        $lessons = $course->lessons()->where('status', 'published')->with('attachments')->get();
        $progressMap = LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->pluck('completed', 'lesson_id');
        $outlines = $course->outlines()->orderBy('order_no')->orderBy('id')->get();

        $curriculum = $outlines->map(function ($outline) use ($lessons, $progressMap) {
            return [
                'id' => $outline->id,
                'title' => $outline->title,
                'description' => $outline->description,
                'order_no' => $outline->order_no,
                'lessons' => $lessons->where('outline_id', $outline->id)->values()->map(fn (Lesson $lesson) => $this->lessonSummary($lesson, (bool) ($progressMap[$lesson->id] ?? false))),
            ];
        })->values();

        $withoutOutline = $lessons->whereNull('outline_id')->values()->map(fn (Lesson $lesson) => $this->lessonSummary($lesson, (bool) ($progressMap[$lesson->id] ?? false)));
        if ($withoutOutline->isNotEmpty()) {
            $curriculum->push(['id' => null, 'title' => 'General', 'description' => null, 'order_no' => 0, 'lessons' => $withoutOutline]);
        }

        $enrollment = $course->enrollments()->where('user_id', $user->id)->where('status', 'active')->firstOrFail();
        $resume = $enrollment->last_lesson_id
            ? $lessons->firstWhere('id', $enrollment->last_lesson_id)
            : $lessons->first();

        return [
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'thumbnail_url' => $course->thumbnail ? url(Storage::disk('public')->url($course->thumbnail)) : null,
                'description' => $course->description,
                'instructor_name' => $course->instructor?->name,
            ],
            'curriculum' => $curriculum,
            'resume_lesson_id' => $resume?->id,
            'progress' => $this->progress->summary($user, $course),
        ];
    }

    public function lesson(User $user, Lesson $lesson): array
    {
        $course = $lesson->course;
        $this->requireAccess($user, $course);
        if ($lesson->status !== 'published') {
            throw new NotFoundHttpException('Lesson is not available.');
        }

        $this->progress->touch($user, $lesson);
        $publishedLessons = $course->lessons()->where('status', 'published')->orderBy('order_no')->orderBy('id')->get();
        $index = $publishedLessons->search(fn (Lesson $item) => $item->id === $lesson->id);
        $previous = $index > 0 ? $publishedLessons->get($index - 1) : null;
        $next = $index !== false && $index + 1 < $publishedLessons->count() ? $publishedLessons->get($index + 1) : null;
        $progressRecord = LessonProgress::where('user_id', $user->id)->where('lesson_id', $lesson->id)->first();

        $videoUrl = $lesson->video_url;
        if ($videoUrl && ! str_starts_with($videoUrl, 'http://') && ! str_starts_with($videoUrl, 'https://')) {
            $videoUrl = url(Storage::disk('public')->url($videoUrl));
        }

        return [
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'content' => $lesson->content,
                'video_url' => $videoUrl,
                'lesson_type' => $lesson->lesson_type,
                'duration' => $lesson->duration,
                'attachments' => $lesson->attachments->map(fn ($attachment) => [
                    'id' => $attachment->id,
                    'file_name' => $attachment->file_name,
                    'file_type' => $attachment->file_type,
                    'url' => url(Storage::disk('public')->url($attachment->file_path)),
                ]),
                'completed' => (bool) ($progressRecord?->completed ?? false),
            ],
            'course' => ['id' => $course->id, 'title' => $course->title],
            'previous_lesson_id' => $previous?->id,
            'next_lesson_id' => $next?->id,
            'progress' => $this->progress->summary($user, $course),
            'curriculum' => $this->course($user, $course)['curriculum'],
        ];
    }

    private function requireAccess(User $user, Course $course): void
    {
        if ($course->status !== 'published') {
            throw new NotFoundHttpException('Course is not available.');
        }

        $active = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->where('status', 'active')->exists();
        if (! $active) {
            throw new AccessDeniedHttpException('You must be enrolled in this course.');
        }

        if ($course->type === 'paid' && $course->price_status !== 'approved') {
            throw new AccessDeniedHttpException('This paid course is not currently available.');
        }
    }

    private function lessonSummary(Lesson $lesson, bool $completed): array
    {
        return [
            'id' => $lesson->id,
            'title' => $lesson->title,
            'duration' => $lesson->duration,
            'lesson_type' => $lesson->lesson_type,
            'completed' => $completed,
        ];
    }
}
