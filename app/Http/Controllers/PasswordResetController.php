<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    /**
     * Display the forgot-password form.
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Send a reset notification and expose the link locally only.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Do not send reset links to suspended accounts.
        if ($user && $user->isActive()) {
            Password::sendResetLink(
                $request->only('email'),
                function (User $user, string $token) {
                    // Send the existing custom SafeRoute Nepal notification.
                    $user->sendPasswordResetNotification($token);

                    // Display the same reset link only in local development.
                    if (app()->environment('local')) {
                        $resetUrl = URL::route('password.reset', [
                            'token' => $token,
                            'email' => $user->getEmailForPasswordReset(),
                        ]);

                        session()->flash('local_reset_url', $resetUrl);
                    }

                    return Password::RESET_LINK_SENT;
                }
            );
        }

        return back()->with(
            'status',
            'If an active account exists with that email address, a password-reset link will be sent.'
        );
    }

    /**
     * Display the password-reset form.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Reset the user's password using a valid token.
     */
    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'string',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
        ]);

        $status = Password::reset(
            $validated,
            function (User $user, string $password) {
                if (!$user->isActive()) {
                    throw ValidationException::withMessages([
                        'email' => 'Your account has been suspended. Please contact an administrator.',
                    ]);
                }

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Your password has been reset successfully. You can now log in.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => __($status),
            ]);
    }
}
