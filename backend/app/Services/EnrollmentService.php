<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EnrollmentService
{
    public function enrollFree(User $user, Course $course): Enrollment
    {
        if ($course->status !== 'published') {
            throw new RuntimeException('Only published courses can be enrolled in.');
        }
        if ($course->type !== 'free') {
            throw new RuntimeException('Paid courses require verified payment enrollment.');
        }

        return DB::transaction(function () use ($user, $course) {
            $existing = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                if ($existing->status === 'cancelled') {
                    $existing->update(['status' => 'active', 'enrolled_at' => now()]);
                    return $existing->fresh();
                }
                throw new RuntimeException('You are already enrolled in this course.');
            }

            return Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'active',
                'enrolled_at' => now(),
            ]);
        });
    }

    public function isActive(User $user, Course $course): bool
    {
        return Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();
    }
}
