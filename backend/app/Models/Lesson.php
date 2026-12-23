<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'outline_id', 'title', 'slug', 'seo_title', 'meta_description',
        'content', 'content_format', 'reading_time', 'video_url', 'description',
        'duration', 'lesson_type', 'order_no', 'status',
    ];

    protected function casts(): array
    {
        return ['reading_time' => 'integer', 'order_no' => 'integer'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function outline(): BelongsTo
    {
        return $this->belongsTo(CourseOutline::class, 'outline_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(LessonAttachment::class)->orderBy('created_at')->orderBy('id');
    }
}
