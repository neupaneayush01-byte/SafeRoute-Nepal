<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_active' => true,
        ], $attributes));
    }

    public function test_admin_can_assign_moderator_role(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);
        $user = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($admin)
            ->patch(route('users.update-role', $user), [
                'role' => 'moderator',
            ])
            ->assertSessionHas('success');

        $this->assertSame('moderator', $user->fresh()->role);
    }

    public function test_admin_can_assign_admin_role_to_another_user(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);
        $user = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($admin)
            ->patch(route('users.update-role', $user), [
                'role' => 'admin',
            ])
            ->assertSessionHas('success');

        $this->assertSame('admin', $user->fresh()->role);
    }

    public function test_regular_user_cannot_assign_roles(): void
    {
        $regularUser = $this->createActiveUser(['role' => 'user']);
        $targetUser = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($regularUser)
            ->patch(route('users.update-role', $targetUser), [
                'role' => 'moderator',
            ])
            ->assertForbidden();

        $this->assertSame('user', $targetUser->fresh()->role);
    }

    public function test_admin_cannot_change_super_admin_role(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $superAdmin = $this->createActiveUser([
            'email' => 'neupaneayush01@gmail.com',
            'role' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->patch(route('users.update-role', $superAdmin), [
                'role' => 'user',
            ])
            ->assertSessionHas('error');

        $this->assertSame('super_admin', $superAdmin->fresh()->role);
    }

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('users.update-role', $admin), [
                'role' => 'moderator',
            ])
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);
        $user = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($admin)
            ->patch(route('users.update-role', $user), [
                'role' => 'super_admin',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_unauthenticated_user_cannot_assign_roles(): void
    {
        $user = $this->createActiveUser(['role' => 'user']);

        $this->patch(route('users.update-role', $user), [
            'role' => 'moderator',
        ])->assertRedirect(route('login'));

        $this->assertSame('user', $user->fresh()->role);
    }
}
