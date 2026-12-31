<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\SafeRoutePasswordResetNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_active' => true,
        ], $attributes));
    }

    public function test_guest_can_view_forgot_password_page(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
        $response->assertSee('Forgot your password?');
    }

    public function test_guest_can_view_password_reset_page(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'test-token',
            'email' => 'user@example.com',
        ]));

        $response->assertOk();
        $response->assertSee('Create a new password');
    }

    public function test_active_user_can_request_a_password_reset_link(): void
    {
        Notification::fake();

        $user = $this->createActiveUser();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertSentTo(
            $user,
            SafeRoutePasswordResetNotification::class
        );
    }

    public function test_suspended_user_does_not_receive_a_password_reset_link(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'is_active' => false,
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_user_can_reset_password_with_a_valid_token(): void
    {
        $user = $this->createActiveUser([
            'password' => 'old-password-123',
        ]);

        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertTrue(
            Hash::check('New-password-123!', $user->password)
        );
    }

    public function test_invalid_password_reset_token_is_rejected(): void
    {
        $user = $this->createActiveUser([
            'password' => 'old-password-123',
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertTrue(
            Hash::check('old-password-123', $user->password)
        );
    }

    public function test_suspended_user_cannot_reset_password(): void
    {
        $user = User::factory()->create([
            'is_active' => false,
            'password' => 'old-password-123',
        ]);

        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertTrue(
            Hash::check('old-password-123', $user->password)
        );
    }
}
