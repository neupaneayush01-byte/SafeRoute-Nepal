<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'user'): User
    {
        return User::factory()->create([
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_regular_user_cannot_access_role_dashboards(): void
    {
        $user = $this->createUser('user');

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($user)
            ->get('/moderator/dashboard')
            ->assertForbidden();

        $this->actingAs($user)
            ->get('/super-admin/dashboard')
            ->assertForbidden();
    }

    public function test_moderator_has_only_moderator_dashboard_permission(): void
    {
        $moderator = $this->createUser('moderator');

        $this->assertTrue(
            Gate::forUser($moderator)->allows('access-moderator-dashboard')
        );

        $this->assertFalse(
            Gate::forUser($moderator)->allows('access-admin-dashboard')
        );

        $this->assertFalse(
            Gate::forUser($moderator)->allows('access-super-admin-dashboard')
        );
    }

    public function test_admin_has_only_admin_dashboard_permission(): void
    {
        $admin = $this->createUser('admin');

        $this->assertTrue(
            Gate::forUser($admin)->allows('access-admin-dashboard')
        );

        $this->assertFalse(
            Gate::forUser($admin)->allows('access-moderator-dashboard')
        );

        $this->assertFalse(
            Gate::forUser($admin)->allows('access-super-admin-dashboard')
        );
    }

    public function test_super_admin_has_all_dashboard_permissions(): void
    {
        $superAdmin = $this->createUser('user');

        $superAdmin->update([
            'email' => 'neupaneayush01@gmail.com',
        ]);

        $this->assertTrue(
            Gate::forUser($superAdmin)->allows('access-admin-dashboard')
        );

        $this->assertTrue(
            Gate::forUser($superAdmin)->allows('access-moderator-dashboard')
        );

        $this->assertTrue(
            Gate::forUser($superAdmin)->allows('access-super-admin-dashboard')
        );
    }

    public function test_regular_user_and_moderator_cannot_access_user_management(): void
    {
        $user = $this->createUser('user');
        $moderator = $this->createUser('moderator');

        $this->actingAs($user)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($moderator)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk();
    }

    public function test_unauthenticated_user_cannot_access_protected_dashboards(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect('/login');

        $this->get('/moderator/dashboard')
            ->assertRedirect('/login');

        $this->get('/super-admin/dashboard')
            ->assertRedirect('/login');
    }
}
