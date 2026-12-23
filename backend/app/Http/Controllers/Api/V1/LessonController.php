<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $data = $this->validateLesson($request, $course);
        $videoPath = $request->file('video_file')?->store('course-media', 'public');
        $data['video_url'] = $videoPath ?? ($data['video_url'] ?? null);
        $data['order_no'] ??= ((int) $course->lessons()->max('order_no')) + 1;
        $data['course_id'] = $course->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['reading_time'] = max(0, (int) ceil(str_word_count(strip_tags($data['content'] ?? '')) / 180));

        $lesson = DB::transaction(function () use ($course, $data, $request) {
            $lesson = $course->lessons()->create($data);
            $this->saveAttachments($request, $lesson);

            return $lesson;
        });

        return (new LessonResource($lesson->load('attachments')))->response()->setStatusCode(201);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson->course);
        $data = $this->validateLesson($request, $lesson->course, $lesson);
        $oldVideo = $lesson->video_url;
        if (isset($data['title']) && ! isset($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $lesson->id);
        }
        if (array_key_exists('content', $data)) {
            $data['reading_time'] = max(0, (int) ceil(str_word_count(strip_tags($data['content'] ?? '')) / 180));
        }
        if ($request->hasFile('video_file')) {
            $data['video_url'] = $request->file('video_file')->store('course-media', 'public');
        }

        $lesson->update($data);
        if ($request->hasFile('video_file') && $oldVideo && ! str_starts_with($oldVideo, 'http')) {
            Storage::disk('public')->delete($oldVideo);
        }
        $this->saveAttachments($request, $lesson);

        return (new LessonResource($lesson->fresh()->load('attachments')))->response();
    }

    public function destroy(Lesson $lesson)
    {
        $this->authorize('delete', $lesson->course);
        $files = $lesson->attachments()->pluck('file_path')->all();
        if ($lesson->video_url && ! str_starts_with($lesson->video_url, 'http')) {
            $files[] = $lesson->video_url;
        }
        $lesson->delete();
        Storage::disk('public')->delete($files);

        return response()->json(['data' => ['message' => 'Lesson deleted.']]);
    }

    public function reorder(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $data = $request->validate(['items' => ['required', 'array', 'min:1'], 'items.*' => ['required', 'integer', 'distinct']]);
        $ids = $course->lessons()->whereIn('id', $data['items'])->pluck('id')->all();
        abort_unless(count($ids) === count($data['items']), 422, 'Every lesson must belong to this course.');

        DB::transaction(function () use ($data) {
            foreach ($data['items'] as $index => $id) {
                Lesson::whereKey($id)->update(['order_no' => $index]);
            }
        });

        return response()->json(['data' => ['message' => 'Lesson order saved.']]);
    }

    public function destroyAttachment(Lesson $lesson, LessonAttachment $attachment)
    {
        $this->authorize('update', $lesson->course);
        abort_unless($attachment->lesson_id === $lesson->id, 404);
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return response()->json(['data' => ['message' => 'Attachment deleted.']]);
    }

    private function validateLesson(Request $request, Course $course, ?Lesson $lesson = null): array
    {
        $required = $lesson ? 'sometimes' : 'required';

        return $request->validate([
            'title' => [$required, 'string', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', Rule::unique('lessons', 'slug')->ignore($lesson?->id)],
            'outline_id' => ['sometimes', 'nullable', 'integer', Rule::exists('course_outline', 'id')->where('course_id', $course->id)],
            'seo_title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'meta_description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string', 'max:200000'],
            'content_format' => ['sometimes', Rule::in(['html', 'text', 'markdown'])],
            'video_url' => ['sometimes', 'nullable', 'url:http,https', 'max:500'],
            'description' => ['sometimes', 'nullable', 'string', 'max:200000'],
            'duration' => ['sometimes', 'nullable', 'string', 'max:50'],
            'lesson_type' => ['sometimes', Rule::in(['text', 'video', 'mixed'])],
            'order_no' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', Rule::in(['draft', 'published'])],
            'video_file' => ['sometimes', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:204800'],
            'attachments' => ['sometimes', 'array', 'max:10'],
            'attachments.*' => ['file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,jpg,jpeg,png,webp', 'max:20480'],
        ]);
    }

    private function saveAttachments(Request $request, Lesson $lesson): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('lesson-attachments', 'public');
            $lesson->attachments()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
            ]);
        }
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'lesson';
        $slug = $base;
        $counter = 2;
        while (Lesson::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
