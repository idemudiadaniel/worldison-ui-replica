<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseOutline extends Model
{
    protected $table = 'course_outline';

    protected $fillable = ['course_id', 'title', 'description', 'order_no'];

    protected function casts(): array
    {
        return ['order_no' => 'integer'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'outline_id')->orderBy('order_no')->orderBy('id');
    }
}
