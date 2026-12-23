<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseOutlineResource;
use App\Models\Course;
use App\Models\CourseOutline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseOutlineController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'order_no' => ['sometimes', 'integer', 'min:0'],
        ]);
        $data['order_no'] ??= ((int) $course->outlines()->max('order_no')) + 1;

        return (new CourseOutlineResource($course->outlines()->create($data)))->response()->setStatusCode(201);
    }

    public function update(Request $request, CourseOutline $outline)
    {
        $this->authorize('update', $outline->course);
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'order_no' => ['sometimes', 'integer', 'min:0'],
        ]);
        $outline->update($data);

        return (new CourseOutlineResource($outline->fresh()))->response();
    }

    public function destroy(CourseOutline $outline)
    {
        $this->authorize('update', $outline->course);
        $outline->delete();

        return response()->json(['data' => ['message' => 'Course section deleted.']]);
    }

    public function reorder(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $data = $request->validate(['items' => ['required', 'array', 'min:1'], 'items.*' => ['required', 'integer', 'distinct']]);
        $ids = $course->outlines()->whereIn('id', $data['items'])->pluck('id')->all();
        abort_unless(count($ids) === count($data['items']), 422, 'Every section must belong to this course.');

        DB::transaction(function () use ($data) {
            foreach ($data['items'] as $index => $id) {
                CourseOutline::whereKey($id)->update(['order_no' => $index]);
            }
        });

        return response()->json(['data' => ['message' => 'Section order saved.']]);
    }
}
