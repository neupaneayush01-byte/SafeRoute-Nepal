<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile.show', compact('user'));
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function update(
        Request $request,
        EmailVerificationController $emailVerification
    ) {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $emailChanged = $user->email !== $validated['email'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->email_verification_code = null;
            $user->email_verification_expires_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $emailVerification->sendVerificationNotification($request, $user);

            return redirect()
                ->route('verification.notice')
                ->with('success', 'Your email address has changed. Please verify your new email address.');
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Your profile has been updated successfully.');
    }

    /**
     * Change the authenticated user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Your password has been changed successfully.');
    }
}
