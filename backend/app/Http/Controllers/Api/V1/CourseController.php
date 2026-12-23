<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $canManage = $user && ($user->hasRole('admin') || $user->hasRole('instructor'));
        $courses = Course::query()
            ->with(['category', 'instructor'])
            ->withCount('lessons')
            ->when(! $canManage, fn ($query) => $query->where('status', 'published'))
            ->when($canManage && ! $user->hasRole('admin'), fn ($query) => $query->where('instructor_id', $user->id))
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%' . $request->string('search') . '%'))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->orderByDesc('created_at')
            ->paginate(max(1, min(100, $request->integer('per_page', 20))));

        return CourseResource::collection($courses)->response();
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $this->authorize('create', Course::class);
        $data = $request->validated();
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $request->validate(['instructor_id' => ['required', 'integer', Rule::exists('users', 'id')]]);
            $instructor = User::with('roles')->findOrFail($data['instructor_id']);
            abort_unless($instructor->hasRole('instructor'), 422, 'The assigned account must have the instructor role.');
            $instructorId = $instructor->id;
        } else {
            $instructorId = $user->id;
        }

        $thumbnail = $request->file('thumbnail')?->store('course-thumbnails', 'public');
        $course = Course::create([
            'instructor_id' => $instructorId,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['title']),
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'price' => $data['type'] === 'paid' ? ($data['price'] ?? 0) : 0,
            'price_status' => $data['type'] === 'paid' && ! $user->hasRole('admin') ? 'pending' : 'approved',
            'thumbnail' => $thumbnail,
            'status' => $data['status'] ?? 'draft',
        ]);

        return (new CourseResource($course->load(['category', 'instructor'])->loadCount('lessons')))
            ->response()->setStatusCode(201);
    }

    public function show(string $course): JsonResponse
    {
        $model = Course::query()->where('slug', $course);
        if (ctype_digit($course)) {
            $model->orWhere('id', (int) $course);
        }
        $courseModel = $model->firstOrFail();
        $this->authorize('view', $courseModel);

        return (new CourseResource($courseModel->load([
            'category', 'instructor', 'outlines.lessons.attachments',
        ])->loadCount('lessons')))->response();
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);
        $data = $request->validated();
        $user = $request->user();

        if (isset($data['instructor_id']) && $user->hasRole('admin')) {
            $instructor = User::with('roles')->findOrFail($data['instructor_id']);
            abort_unless($instructor->hasRole('instructor'), 422, 'The assigned account must have the instructor role.');
        } else {
            unset($data['instructor_id']);
        }

        if (isset($data['title']) && ! isset($data['slug']) && ! $course->slug) {
            $data['slug'] = $this->uniqueSlug($data['title']);
        } elseif (isset($data['slug'])) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $course->id);
        }

        if (isset($data['type']) && $data['type'] === 'free') {
            $data['price'] = 0;
            $data['price_status'] = 'approved';
        } elseif (! $user->hasRole('admin') && (isset($data['price']) || isset($data['type']))) {
            $data['price_status'] = 'pending';
        }

        $previousThumbnail = $course->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('course-thumbnails', 'public');
        }

        $course->update($data);
        if ($request->hasFile('thumbnail') && $previousThumbnail) {
            Storage::disk('public')->delete($previousThumbnail);
        }

        return (new CourseResource($course->fresh()->load(['category', 'instructor'])->loadCount('lessons')))->response();
    }

    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);
        $course->update(['status' => 'archived']);

        return (new CourseResource($course->load(['category', 'instructor'])))->response();
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'course';
        $slug = $base;
        $counter = 2;
        while (Course::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
