<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'instructor_id' => $this->instructor_id,
            'instructor_name' => $this->whenLoaded('instructor', fn () => $this->instructor?->name),
            'category_id' => $this->category_id,
            'category' => $this->whenLoaded('category', fn () => $this->category?->name),
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'type' => $this->type,
            'price' => $this->price,
            'price_status' => $this->price_status,
            'thumbnail_url' => $this->thumbnail ? url(Storage::disk('public')->url($this->thumbnail)) : null,
            'status' => $this->status,
            'order_no' => $this->order_no,
            'lesson_count' => $this->whenCounted('lessons'),
            'outlines' => CourseOutlineResource::collection($this->whenLoaded('outlines')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
