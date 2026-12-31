<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_active' => true,
        ], $attributes));
    }

    public function test_authenticated_user_can_view_their_profile(): void
    {
        $user = $this->createActiveUser();

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk();
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    public function test_user_can_update_their_profile_and_must_verify_new_email(): void
    {
        $user = $this->createActiveUser();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Test User',
            'email' => 'updated@example.com',
            'phone' => '9800000002',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Test User',
            'email' => 'updated@example.com',
            'phone' => '9800000002',
            'email_verified_at' => null,
        ]);

        $user->refresh();

        $this->assertNotNull($user->email_verification_code);
        $this->assertNotNull($user->email_verification_expires_at);
    }

    public function test_user_cannot_update_profile_with_an_existing_email(): void
    {
        $user = $this->createActiveUser();
        $anotherUser = $this->createActiveUser();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => $anotherUser->email,
            'phone' => '9800000003',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }

    public function test_user_can_change_password_with_correct_current_password(): void
    {
        $user = $this->createActiveUser([
            'password' => 'old-password-123',
        ]);

        $response = $this->actingAs($user)->patch(route('profile.password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertRedirect(route('profile.show'));
        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertTrue(Hash::check('New-password-123!', $user->password));
    }

    public function test_user_cannot_change_password_with_incorrect_current_password(): void
    {
        $user = $this->createActiveUser([
            'password' => 'old-password-123',
        ]);

        $response = $this->actingAs($user)->patch(route('profile.password.update'), [
            'current_password' => 'incorrect-password',
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertSessionHasErrors('current_password');

        $user->refresh();

        $this->assertTrue(Hash::check('old-password-123', $user->password));
    }

    public function test_guest_cannot_access_profile_page(): void
    {
        $response = $this->get(route('profile.show'));

        $response->assertRedirect(route('login'));
    }
}
