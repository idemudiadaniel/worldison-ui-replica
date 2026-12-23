<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseOutline;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        foreach (['student', 'instructor', 'admin'] as $name) {
            Role::create(['name' => $name]);
        }
    }

    private function user(string ...$roles): User
    {
        $user = User::factory()->create();
        $user->assignRoles($roles);

        return $user;
    }

    private function course(User $owner, string $status = 'draft', array $attributes = []): Course
    {
        return Course::create(array_merge([
            'instructor_id' => $owner->id,
            'title' => 'Course ' . fake()->unique()->word(),
            'slug' => fake()->unique()->slug(),
            'type' => 'free',
            'price' => 0,
            'price_status' => 'approved',
            'status' => $status,
        ], $attributes));
    }

    public function test_instructor_can_create_update_and_archive_owned_course(): void
    {
        $instructor = $this->user('instructor');
        $category = Category::create(['name' => 'HSE']);

        $created = $this->actingAs($instructor)->postJson('/api/v1/courses', [
            'title' => 'Workplace Safety',
            'category_id' => $category->id,
            'type' => 'paid',
            'price' => 125000,
            'status' => 'draft',
        ]);

        $created->assertCreated()
            ->assertJsonPath('data.instructor_id', $instructor->id)
            ->assertJsonPath('data.slug', 'workplace-safety')
            ->assertJsonPath('data.price_status', 'pending');
        $courseId = $created->json('data.id');

        $this->actingAs($instructor)->patchJson("/api/v1/courses/{$courseId}", [
            'title' => 'Workplace Safety Updated',
            'type' => 'free',
        ])->assertOk()->assertJsonPath('data.price', '0.00');

        $this->actingAs($instructor)->deleteJson("/api/v1/courses/{$courseId}")
            ->assertOk()->assertJsonPath('data.status', 'archived');
    }

    public function test_instructor_cannot_view_or_modify_another_instructors_draft(): void
    {
        $owner = $this->user('instructor');
        $other = $this->user('instructor');
        $course = $this->course($owner);

        $this->actingAs($other)->getJson("/api/v1/courses/{$course->id}")->assertForbidden();
        $this->actingAs($other)->patchJson("/api/v1/courses/{$course->id}", ['title' => 'Hijacked'])->assertForbidden();
        $this->actingAs($other)->deleteJson("/api/v1/courses/{$course->id}")->assertForbidden();
    }

    public function test_admin_can_assign_an_instructor_and_publish_course(): void
    {
        $admin = $this->user('admin');
        $instructor = $this->user('instructor');

        $response = $this->actingAs($admin)->postJson('/api/v1/courses', [
            'title' => 'Admin Managed Course',
            'type' => 'free',
            'status' => 'published',
            'instructor_id' => $instructor->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.instructor_id', $instructor->id)
            ->assertJsonPath('data.status', 'published');
    }

    public function test_public_catalogue_only_lists_published_courses(): void
    {
        $instructor = $this->user('instructor');
        $published = $this->course($instructor, 'published');
        $this->course($instructor, 'draft');

        $this->getJson('/api/v1/courses')
            ->assertOk()
            ->assertJsonFragment(['id' => $published->id])
            ->assertJsonMissing(['status' => 'draft']);
    }

    public function test_categories_are_admin_managed_and_deletion_sets_course_category_null(): void
    {
        $admin = $this->user('admin');
        $instructor = $this->user('instructor');
        $category = Category::create(['name' => 'Fire Safety']);
        $course = $this->course($instructor, 'draft', ['category_id' => $category->id]);

        $this->actingAs($instructor)->postJson('/api/v1/admin/categories', ['name' => 'Unauthorized'])->assertForbidden();
        $this->actingAs($admin)->patchJson("/api/v1/admin/categories/{$category->id}", ['name' => 'Fire Prevention'])
            ->assertOk()->assertJsonPath('data.name', 'Fire Prevention');
        $this->actingAs($admin)->deleteJson("/api/v1/admin/categories/{$category->id}")->assertOk();

        $this->assertNull($course->fresh()->category_id);
    }

    public function test_instructor_can_manage_course_sections_and_lessons_with_uploads(): void
    {
        $instructor = $this->user('instructor');
        $course = $this->course($instructor);
        $this->actingAs($instructor);

        $section = $this->postJson("/api/v1/courses/{$course->id}/outlines", [
            'title' => 'Foundations',
            'description' => 'Introduction module',
        ])->assertCreated()->json('data');

        $lesson = $this->post("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'Safety Briefing',
            'outline_id' => $section['id'],
            'content' => '<p>Lesson text.</p>',
            'lesson_type' => 'mixed',
            'status' => 'draft',
            'video_file' => UploadedFile::fake()->create('briefing.mp4', 100, 'video/mp4'),
            'attachments' => [UploadedFile::fake()->create('reference.pdf', 32, 'application/pdf')],
        ], ['Accept' => 'application/json']);

        $lesson->assertCreated()->assertJsonPath('data.outline_id', $section['id']);
        $lessonId = $lesson->json('data.id');
        $this->assertDatabaseHas('lesson_attachments', ['lesson_id' => $lessonId]);
        $this->assertDatabaseHas('lessons', ['id' => $lessonId, 'status' => 'draft']);

        $this->patchJson("/api/v1/lessons/{$lessonId}", ['status' => 'published'])
            ->assertOk()->assertJsonPath('data.status', 'published');
        $this->putJson("/api/v1/courses/{$course->id}/lessons/order", ['items' => [$lessonId]])->assertOk();
        $this->deleteJson("/api/v1/lessons/{$lessonId}")->assertOk();
        $this->assertDatabaseMissing('lessons', ['id' => $lessonId]);
    }

    public function test_lesson_rejects_foreign_section_and_unsupported_uploads(): void
    {
        $instructor = $this->user('instructor');
        $course = $this->course($instructor);
        $otherCourse = $this->course($instructor);
        $section = CourseOutline::create(['course_id' => $otherCourse->id, 'title' => 'Other section']);

        $this->actingAs($instructor)->postJson("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'Invalid section lesson',
            'outline_id' => $section->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('outline_id');

        $this->actingAs($instructor)->post("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'Bad video',
            'video_file' => UploadedFile::fake()->create('script.php', 32, 'application/x-php'),
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('video_file');
    }
}
