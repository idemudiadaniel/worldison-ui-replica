<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\LearningService;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class LearningController extends Controller
{
    public function __construct(private LearningService $learning, private ProgressService $progress) {}

    public function myLearning(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->learning->myLearning($request->user())]);
    }

    public function course(Request $request, Course $course): JsonResponse
    {
        return response()->json(['data' => $this->learning->course($request->user(), $course)]);
    }

    public function lesson(Request $request, Lesson $lesson): JsonResponse
    {
        return response()->json(['data' => $this->learning->lesson($request->user(), $lesson)]);
    }

    public function complete(Request $request, Lesson $lesson): JsonResponse
    {
        try {
            $summary = $this->progress->markComplete($request->user(), $lesson);
        } catch (RuntimeException $exception) {
            return response()->json(['code' => 'PROGRESS_ERROR', 'message' => $exception->getMessage()], 403);
        }

        return response()->json(['data' => [
            'lesson_id' => $lesson->id,
            'course_id' => $lesson->course_id,
            'completed' => true,
            'progress' => $summary,
        ]]);
    }
}
