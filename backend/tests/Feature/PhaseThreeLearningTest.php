<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseOutline;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseThreeLearningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['student', 'instructor', 'admin'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        }
    }

    private function user(array $roles = ['student']): User
    {
        $user = User::factory()->create();
        $user->assignRoles($roles);
        return $user;
    }

    private function course(User $instructor, array $attributes = []): Course
    {
        return Course::create(array_merge([
            'instructor_id' => $instructor->id,
            'title' => 'Safety Course',
            'slug' => 'safety-course-' . fake()->unique()->numberBetween(1, 999999),
            'type' => 'free',
            'price' => 0,
            'price_status' => 'approved',
            'status' => 'published',
        ], $attributes));
    }

    public function test_student_can_enroll_in_published_free_course_once(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $course = $this->course($instructor);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $course->id])
            ->assertCreated()->assertJsonPath('data.course_id', $course->id);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $course->id])
            ->assertUnprocessable()->assertJsonPath('code', 'ENROLLMENT_ERROR');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_paid_and_draft_courses_cannot_be_free_enrolled(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $paid = $this->course($instructor, ['type' => 'paid', 'price' => 50000]);
        $draft = $this->course($instructor, ['status' => 'draft']);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $paid->id])->assertUnprocessable();
        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $draft->id])->assertUnprocessable();
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_instructor_with_student_role_can_enroll_and_use_learning_access(): void
    {
        $instructor = $this->user(['instructor', 'student']);
        $course = $this->course($instructor);

        $this->actingAs($instructor)->postJson('/api/v1/enrollments', ['course_id' => $course->id])->assertCreated();
        $this->actingAs($instructor)->getJson('/api/v1/me/enrollments')->assertOk();
    }

    public function test_unenrolled_user_cannot_open_course_or_lesson(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $course = $this->course($instructor);
        $outline = CourseOutline::create(['course_id' => $course->id, 'title' => 'Core', 'order_no' => 0]);
        $lesson = Lesson::create(['course_id' => $course->id, 'outline_id' => $outline->id, 'title' => 'First', 'slug' => 'first', 'status' => 'published', 'order_no' => 0]);

        $this->actingAs($student)->getJson("/api/v1/learning/courses/{$course->id}")->assertForbidden();
        $this->actingAs($student)->getJson("/api/v1/learning/lessons/{$lesson->id}")->assertForbidden();
        $this->actingAs($student)->postJson("/api/v1/learning/lessons/{$lesson->id}/complete")->assertForbidden();
    }

    public function test_duplicate_completion_and_progress_calculation_are_consistent(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $course = $this->course($instructor);
        $outline = CourseOutline::create(['course_id' => $course->id, 'title' => 'Core', 'order_no' => 0]);
        $first = Lesson::create(['course_id' => $course->id, 'outline_id' => $outline->id, 'title' => 'First', 'slug' => 'first', 'status' => 'published', 'order_no' => 0]);
        $second = Lesson::create(['course_id' => $course->id, 'outline_id' => $outline->id, 'title' => 'Second', 'slug' => 'second', 'status' => 'draft', 'order_no' => 1]);
        Lesson::create(['course_id' => $course->id, 'outline_id' => $outline->id, 'title' => 'Third', 'slug' => 'third', 'status' => 'published', 'order_no' => 2]);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $course->id])->assertCreated();
        $this->actingAs($student)->postJson("/api/v1/learning/lessons/{$first->id}/complete")
            ->assertOk()->assertJsonPath('data.progress.completed', 1)->assertJsonPath('data.progress.total', 2)->assertJsonPath('data.progress.percent', 50);
        $this->actingAs($student)->postJson("/api/v1/learning/lessons/{$first->id}/complete")
            ->assertOk()->assertJsonPath('data.progress.completed', 1);

        $this->assertDatabaseCount('lesson_progress', 1);
        $this->assertDatabaseHas('lesson_progress', ['user_id' => $student->id, 'lesson_id' => $first->id, 'completed' => 1]);
        $this->assertDatabaseMissing('lesson_progress', ['lesson_id' => $second->id]);

        $learning = $this->actingAs($student)->getJson('/api/v1/me/enrollments')->assertOk();
        $learning->assertJsonPath('data.0.resume_lesson_id', $first->id);
    }

    public function test_draft_lesson_is_not_visible_in_course_player(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $course = $this->course($instructor);
        $outline = CourseOutline::create(['course_id' => $course->id, 'title' => 'Core']);
        $draft = Lesson::create(['course_id' => $course->id, 'outline_id' => $outline->id, 'title' => 'Draft', 'slug' => 'draft', 'status' => 'draft']);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $course->id])->assertCreated();
        $this->actingAs($student)->getJson("/api/v1/learning/lessons/{$draft->id}")->assertNotFound();
    }

    public function test_cancelled_enrollment_is_reactivated_for_free_enrollment(): void
    {
        $instructor = $this->user(['instructor']);
        $student = $this->user(['student']);
        $course = $this->course($instructor);
        Enrollment::create(['user_id' => $student->id, 'course_id' => $course->id, 'status' => 'cancelled', 'enrolled_at' => now()]);

        $this->actingAs($student)->postJson('/api/v1/enrollments', ['course_id' => $course->id])->assertCreated();
        $this->assertDatabaseHas('enrollments', ['user_id' => $student->id, 'course_id' => $course->id, 'status' => 'active']);
    }
}
