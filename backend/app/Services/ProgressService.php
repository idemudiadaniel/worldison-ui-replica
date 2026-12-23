<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use RuntimeException;

class ProgressService
{
    public function markComplete(User $user, Lesson $lesson): array
    {
        $course = $lesson->course;
        if (! Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->where('status', 'active')->exists()) {
            throw new RuntimeException('You must be enrolled to update lesson progress.');
        }

        $progress = LessonProgress::firstOrNew([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);
        $progress->course_id = $course->id;
        $progress->completed = true;
        $progress->completed_at = now();
        $progress->save();

        $courseEnrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->firstOrFail();
        $courseEnrollment->update([
            'last_lesson_id' => $lesson->id,
            'last_accessed_at' => now(),
        ]);

        return $this->summary($user, $course);
    }

    public function touch(User $user, Lesson $lesson): void
    {
        Enrollment::where('user_id', $user->id)
            ->where('course_id', $lesson->course_id)
            ->where('status', 'active')
            ->update(['last_lesson_id' => $lesson->id, 'last_accessed_at' => now()]);
    }

    public function summary(User $user, Course $course): array
    {
        $eligibleLessonIds = $course->lessons()->where('status', 'published')->pluck('id');
        $total = $eligibleLessonIds->count();
        $completed = $total === 0 ? 0 : LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('completed', true)
            ->whereIn('lesson_id', $eligibleLessonIds)
            ->count();
        $percent = $total === 0 ? 0 : (int) round(($completed / $total) * 100);

        return [
            'completed' => $completed,
            'total' => $total,
            'percent' => $percent,
            'completed_course' => $total > 0 && $completed >= $total,
        ];
    }
}
