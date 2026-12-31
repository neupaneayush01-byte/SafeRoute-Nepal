<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\SafeRouteEmailVerificationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createUnverifiedUser(): User
    {
        return User::factory()->unverified()->create([
            'is_active' => true,
        ]);
    }

    public function test_registration_creates_unverified_account_and_sends_notification(): void
    {
        Notification::fake();

        $response = $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '9800000001',
            'password' => 'SafeRoute123!',
            'password_confirmation' => 'SafeRoute123!',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $response->assertSessionHas('success');

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->email_verification_code);
        $this->assertNotNull($user->email_verification_expires_at);
        $this->assertTrue(
            Hash::check('000000', $user->email_verification_code) === false
        );

        Notification::assertSentTo(
            $user,
            SafeRouteEmailVerificationNotification::class
        );
    }

    public function test_user_can_verify_email_with_valid_otp(): void
    {
        $user = $this->createUnverifiedUser();

        $user->forceFill([
            'email_verification_code' => Hash::make('123456'),
            'email_verification_expires_at' => now()->addMinutes(10),
        ])->save();

        $response = $this->actingAs($user)->post(
            route('verification.code'),
            ['code' => '123456']
        );

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->email_verification_code);
        $this->assertNull($user->email_verification_expires_at);
    }

    public function test_invalid_otp_is_rejected(): void
    {
        $user = $this->createUnverifiedUser();

        $user->forceFill([
            'email_verification_code' => Hash::make('123456'),
            'email_verification_expires_at' => now()->addMinutes(10),
        ])->save();

        $response = $this->actingAs($user)->post(
            route('verification.code'),
            ['code' => '654321']
        );

        $response->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_expired_otp_is_rejected(): void
    {
        $user = $this->createUnverifiedUser();

        $user->forceFill([
            'email_verification_code' => Hash::make('123456'),
            'email_verification_expires_at' => now()->subMinute(),
        ])->save();

        $response = $this->actingAs($user)->post(
            route('verification.code'),
            ['code' => '123456']
        );

        $response->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_user_can_verify_email_using_valid_signed_link(): void
    {
        $user = $this->createUnverifiedUser();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->get($url);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_expired_signed_verification_link_is_rejected(): void
    {
        $user = $this->createUnverifiedUser();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinute(),
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->get($url);

        $response->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_user_cannot_access_dashboard(): void
    {
        $user = $this->createUnverifiedUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_user_can_resend_verification_notification(): void
    {
        Notification::fake();

        $user = $this->createUnverifiedUser();

        $response = $this->actingAs($user)->post(
            route('verification.resend')
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertNotNull($user->email_verification_code);
        $this->assertNotNull($user->email_verification_expires_at);
        $this->assertTrue($user->email_verification_expires_at->isFuture());

        Notification::assertSentTo(
            $user,
            SafeRouteEmailVerificationNotification::class
        );
    }
}
