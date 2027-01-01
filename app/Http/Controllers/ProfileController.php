<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile.show', compact('user'));
    }

    /**
     * Display the user's submitted reports and community responses.
     */
    public function activity(Request $request)
    {
        $user = $request->user();

        $reports = $user->hazardReports()
            ->with('media')
            ->withCount([
                'verifications as confirmations_count' => function ($query) {
                    $query->where('response', 'confirm');
                },
                'verifications as disputes_count' => function ($query) {
                    $query->where('response', 'dispute');
                },
            ])
            ->latest()
            ->paginate(10, ['*'], 'reports_page');

        $responses = $user->hazardVerifications()
            ->with([
                'hazardReport' => function ($query) {
                    $query->withTrashed();
                },
            ])
            ->latest()
            ->paginate(10, ['*'], 'responses_page');

        $totalReports = $user->hazardReports()->count();

        $totalConfirmations = $user->hazardVerifications()
            ->where('response', 'confirm')
            ->count();

        $totalDisputes = $user->hazardVerifications()
            ->where('response', 'dispute')
            ->count();

        return view('profile.activity', compact(
            'user',
            'reports',
            'responses',
            'totalReports',
            'totalConfirmations',
            'totalDisputes'
        ));
    }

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
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+?[0-9\s\-()]{7,20}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        $emailChanged = $user->email !== $validated['email'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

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
                PasswordRule::min(8)->mixedCase()->numbers()->symbols(),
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