<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'course_id', 'status', 'last_lesson_id', 'last_accessed_at', 'enrolled_at'];

    protected function casts(): array
    {
        return ['last_accessed_at' => 'datetime', 'enrolled_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function lastLesson(): BelongsTo { return $this->belongsTo(Lesson::class, 'last_lesson_id'); }
}
