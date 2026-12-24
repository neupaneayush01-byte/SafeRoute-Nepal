<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">

    @include('partials.favicon')

    <title>My Profile | SafeRoute Nepal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7FAF9]">

    <header class="border-b border-[#E1EBE7] bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                    alt="SafeRoute Nepal"
                    class="h-10 w-10 object-contain"
                >

                <span class="text-lg font-bold text-[#092B46]">
                    SafeRoute Nepal
                </span>
            </a>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-lg border border-[#E1EBE7] px-4 py-2 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
                >
                    Back to Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg border border-[#E1EBE7] px-4 py-2 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
                    >
                        Log out
                    </button>
                </form>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">

        <div class="mb-7">
            <h1 class="text-2xl font-bold text-[#092B46]">My Profile</h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage your personal information and account security.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <p class="font-semibold">Please correct the following errors:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mb-6 rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">Account Information</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Your SafeRoute Nepal account details.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account Role</p>
                    <p class="mt-1 font-semibold capitalize text-[#092B46]">
                        {{ $user->isSuperAdmin() ? 'Super Admin' : str_replace('_', ' ', $user->role) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account Status</p>
                    <p class="mt-1 font-semibold {{ $user->isActive() ? 'text-green-700' : 'text-red-700' }}">
                        {{ $user->isActive() ? 'Active' : 'Suspended' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Member Since</p>
                    <p class="mt-1 font-medium text-[#092B46]">
                        {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email Verification</p>
                    <p class="mt-1 font-semibold {{ $user->email_verified_at ? 'text-green-700' : 'text-amber-700' }}">
                        {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="mb-6 rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">Personal Information</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update your name, email address and phone number.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Full Name
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255"
                        autocomplete="name"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >
                </div>

                <div class="mb-4">
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >
                </div>

                <div class="mb-5">
                    <label for="phone" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Phone Number
                    </label>

                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        required
                        maxlength="20"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="Enter your phone number"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Include your country code if applicable.
                    </p>
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-[#006B5A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#005747]"
                >
                    Save Changes
                </button>
            </form>
        </section>

        <section class="rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">Change Password</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Use your current password to set a new password.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label for="current_password" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Current Password
                    </label>

                    <div class="sr-password-wrapper">
                        <input
                            id="current_password"
                            type="password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your current password"
                            data-password-field
                            class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 pr-12 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                        >

                        <button type="button" class="sr-password-toggle" data-password-toggle="current_password" aria-label="Show password" aria-pressed="false">
                            <svg class="sr-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="sr-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        New Password
                    </label>

                    <div class="sr-password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Enter a new password"
                            data-password-field
                            class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 pr-12 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                        >

                        <button type="button" class="sr-password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                            <svg class="sr-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="sr-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                            </svg>
                        </button>
                    </div>

                    <p class="sr-password-hint">Your new password must contain:</p>
                    <ul class="sr-password-requirements">
                        <li>At least 8 characters</li>
                        <li>One uppercase and one lowercase letter</li>
                        <li>At least one number</li>
                        <li>At least one special character</li>
                    </ul>
                </div>

                <div class="mb-5">
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Confirm New Password
                    </label>

                    <div class="sr-password-wrapper">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Confirm your new password"
                            data-password-field
                            class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 pr-12 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                        >

                        <button type="button" class="sr-password-toggle" data-password-toggle="password_confirmation" aria-label="Show password" aria-pressed="false">
                            <svg class="sr-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="sr-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-[#092B46] px-5 py-3 text-sm font-semibold text-white hover:bg-[#123C5A]"
                >
                    Update Password
                </button>
            </form>
        </section>

    </main>

</body>
</html>
