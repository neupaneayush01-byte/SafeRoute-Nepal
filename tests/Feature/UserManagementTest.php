<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create an active user for testing.
     */
    private function createActiveUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_active' => true,
        ], $attributes));
    }

    public function test_admin_can_view_user_list(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertViewIs('admin.users');
    }

    public function test_regular_user_cannot_view_user_list(): void
    {
        $user = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_only_sees_users_and_moderators(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $regularUser = $this->createActiveUser(['role' => 'user']);
        $moderator = $this->createActiveUser(['role' => 'moderator']);
        $anotherAdmin = $this->createActiveUser(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($regularUser->name)
            ->assertSee($moderator->name)
            ->assertDontSee($anotherAdmin->email);
    }

    public function test_user_list_can_search_by_name(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $matchingUser = $this->createActiveUser([
            'name' => 'Searchable Person',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee($matchingUser->name);
    }

    public function test_user_list_can_search_by_email(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $matchingUser = $this->createActiveUser([
            'email' => 'findme@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', [
                'search' => 'findme@example.com',
            ]))
            ->assertOk()
            ->assertSee($matchingUser->email);
    }

    public function test_user_list_can_filter_by_role(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $moderator = $this->createActiveUser(['role' => 'moderator']);
        $regularUser = $this->createActiveUser(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'moderator']))
            ->assertOk()
            ->assertSee($moderator->name)
            ->assertDontSee($regularUser->name);
    }

    public function test_user_list_supports_json_search(): void
    {
        $admin = $this->createActiveUser(['role' => 'admin']);

        $matchingUser = $this->createActiveUser([
            'name' => 'JSON Search Person',
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.users.index', [
                'search' => 'JSON Search',
            ]))
            ->assertOk()
            ->assertJsonFragment([
                'name' => $matchingUser->name,
            ]);
    }
}
