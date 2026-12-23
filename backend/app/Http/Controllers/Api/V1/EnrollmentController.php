<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollCourseRequest;
use App\Models\Course;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class EnrollmentController extends Controller
{
    public function __construct(private EnrollmentService $enrollments) {}

    public function store(EnrollCourseRequest $request): JsonResponse
    {
        $course = Course::findOrFail($request->integer('course_id'));

        try {
            $enrollment = $this->enrollments->enrollFree($request->user(), $course);
        } catch (RuntimeException $exception) {
            return response()->json(['code' => 'ENROLLMENT_ERROR', 'message' => $exception->getMessage()], 422);
        }

        return response()->json(['data' => [
            'id' => $enrollment->id,
            'course_id' => $enrollment->course_id,
            'status' => $enrollment->status,
            'enrolled_at' => $enrollment->enrolled_at?->toISOString(),
        ]], 201);
    }
}
