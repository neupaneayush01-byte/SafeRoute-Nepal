<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Verified;

class EmailVerificationController extends Controller
{
    /**
     * Display the email verification page.
     */
    public function notice(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email', compact('user'));
    }

    /**
     * Generate and send a verification link and OTP.
     */
    public function sendVerificationNotification(
        Request $request,
        User $user
    ): void {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'email_verification_code' => Hash::make($code),
            'email_verification_expires_at' => now()->addMinutes(10),
        ])->save();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        // Temporary in-memory notification data.
        $user->verification_url = $verificationUrl;
        $user->verification_code = $code;

        $user->sendEmailVerificationNotification();

        // Display verification details only on localhost.
        if (app()->environment('local')) {
            $request->session()->flash(
                'local_verification_url',
                $verificationUrl
            );

            $request->session()->flash(
                'local_verification_code',
                $code
            );
        }
    }

    /**
     * Verify an account through its signed email link.
     */
    public function verifyLink(Request $request, string $id, string $hash)
    {
        $user = User::findOrFail($id);

        if (! hash_equals(
            sha1($user->getEmailForVerification()),
            $hash
        )) {
            abort(403, 'Invalid email verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('success', 'Your email address is already verified. You can log in.');
        }

        $this->completeVerification($user);

        if (Auth::check() && Auth::id() === $user->id) {
            return redirect()->route('dashboard')
                ->with('success', 'Your email address has been verified successfully!');
        }

        return redirect()->route('login')
            ->with('success', 'Your email address has been verified. You can now log in.');
    }

    /**
     * Verify an account using its six-digit OTP.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if (
            ! $user->email_verification_code ||
            ! $user->email_verification_expires_at ||
            $user->email_verification_expires_at->isPast() ||
            ! Hash::check(
                $request->input('code'),
                $user->email_verification_code
            )
        ) {
            return back()->withErrors([
                'code' => 'The verification code is invalid or has expired.',
            ]);
        }

        $this->completeVerification($user);

        return redirect()->route('dashboard')
            ->with('success', 'Your email address has been verified successfully!');
    }

    /**
     * Resend a fresh verification link and OTP.
     */
    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $this->sendVerificationNotification($request, $user);

        return back()->with(
            'success',
            'A new verification link and code have been generated.'
        );
    }

    /**
     * Mark the account as verified and invalidate the OTP.
     */
    private function completeVerification(User $user): void
    {
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $user->forceFill([
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
        ])->save();
    }
}
