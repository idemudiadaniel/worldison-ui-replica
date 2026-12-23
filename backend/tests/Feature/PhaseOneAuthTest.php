<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PhaseOneAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['student', 'instructor', 'admin'] as $name) {
            Role::create(['name' => $name]);
        }
    }

    private function createUser(array $roles = ['student']): User
    {
        $user = User::factory()->create();
        $user->assignRoles($roles);

        return $user;
    }

    public function test_registration_creates_a_student_and_returns_no_password(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'New Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['admin'],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.email', 'student@example.com')
            ->assertJsonPath('data.roles.0', 'student')
            ->assertJsonMissing(['password']);

        $this->assertTrue($response->json('data.roles') === ['student']);
    }

    public function test_login_logout_and_current_user(): void
    {
        $user = $this->createUser(['student']);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $login->assertOk()->assertJsonPath('data.email', $user->email);

        $this->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);

        $this->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('data.message', 'Logout successful.');

        Auth::forgetGuards();
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->createUser(['student']);
        $user->update(['is_active' => false]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertForbidden()->assertJsonPath('code', 'ACCOUNT_DEACTIVATED');
    }

    public function test_unauthenticated_user_cannot_read_or_manage_users(): void
    {
        $this->getJson('/api/v1/admin/users')->assertUnauthorized();
        $this->postJson('/api/v1/admin/users', [])->assertUnauthorized();
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        $student = $this->createUser(['student']);

        $this->actingAs($student)
            ->getJson('/api/v1/admin/users')
            ->assertForbidden();

        $this->actingAs($student)
            ->postJson('/api/v1/admin/users', [])
            ->assertForbidden();
    }

    public function test_admin_can_list_create_update_and_deactivate_users(): void
    {
        $admin = $this->createUser(['admin']);

        $created = $this->actingAs($admin)->postJson('/api/v1/admin/users', [
            'name' => 'Instructor Account',
            'email' => 'instructor@example.com',
            'password' => 'password123',
            'roles' => ['instructor', 'student'],
        ]);

        $created->assertCreated()
            ->assertJsonPath('data.email', 'instructor@example.com')
            ->assertJsonMissing(['password']);

        $targetId = $created->json('data.id');

        $this->actingAs($admin)->patchJson("/api/v1/admin/users/{$targetId}", [
            'name' => 'Updated Instructor',
            'roles' => ['instructor'],
        ])->assertOk()->assertJsonPath('data.name', 'Updated Instructor');

        $this->actingAs($admin)->getJson('/api/v1/admin/users')
            ->assertOk()
            ->assertJsonFragment(['email' => 'instructor@example.com']);

        $this->actingAs($admin)->deleteJson("/api/v1/admin/users/{$targetId}")
            ->assertOk()
            ->assertJsonPath('data.is_active', false);
    }

    public function test_admin_cannot_deactivate_their_own_account(): void
    {
        $admin = $this->createUser(['admin']);

        $this->actingAs($admin)
            ->deleteJson("/api/v1/admin/users/{$admin->id}")
            ->assertUnprocessable();
    }

    public function test_user_can_hold_multiple_roles(): void
    {
        $user = $this->createUser(['instructor', 'student']);

        $this->actingAs($user)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonFragment(['instructor'])
            ->assertJsonFragment(['student']);

        $this->assertTrue($user->hasRole('instructor'));
        $this->assertTrue($user->hasRole('student'));
        $this->assertFalse($user->hasRole('admin'));
    }
}
