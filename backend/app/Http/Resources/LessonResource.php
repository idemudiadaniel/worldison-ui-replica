<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $videoUrl = $this->video_url;
        if ($videoUrl && ! str_starts_with($videoUrl, 'http://') && ! str_starts_with($videoUrl, 'https://')) {
            $videoUrl = url(Storage::disk('public')->url($videoUrl));
        }

        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'outline_id' => $this->outline_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'seo_title' => $this->seo_title,
            'meta_description' => $this->meta_description,
            'content' => $this->content,
            'content_format' => $this->content_format,
            'reading_time' => $this->reading_time,
            'video_url' => $videoUrl,
            'description' => $this->description,
            'duration' => $this->duration,
            'lesson_type' => $this->lesson_type,
            'order_no' => $this->order_no,
            'status' => $this->status,
            'attachments' => $this->whenLoaded('attachments', fn () => $this->attachments->map(fn ($attachment) => [
                'id' => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_type' => $attachment->file_type,
                'url' => url(Storage::disk('public')->url($attachment->file_path)),
            ])),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
