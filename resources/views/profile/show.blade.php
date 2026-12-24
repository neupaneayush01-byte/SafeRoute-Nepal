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

            <a
                href="{{ route('dashboard') }}"
                class="rounded-lg border border-[#E1EBE7] px-4 py-2 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
            >
                Back to Dashboard
            </a>

        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">

        <div class="mb-7">
            <h1 class="text-2xl font-bold text-[#092B46]">
                My Profile
            </h1>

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
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Please correct the following errors:</p>

                <ul class="mt-2 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ACCOUNT INFORMATION -->
        <section class="mb-6 rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">
                    Account Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Your SafeRoute Nepal account details.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Account Role
                    </p>

                    <p class="mt-1 font-semibold capitalize text-[#092B46]">
                        {{ $user->isSuperAdmin() ? 'Super Admin' : str_replace('_', ' ', $user->role) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Account Status
                    </p>

                    <p class="mt-1 font-semibold {{ $user->isActive() ? 'text-green-700' : 'text-red-700' }}">
                        {{ $user->isActive() ? 'Active' : 'Suspended' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Member Since
                    </p>

                    <p class="mt-1 font-medium text-[#092B46]">
                        {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Email Verification
                    </p>

                    <p class="mt-1 font-semibold {{ $user->email_verified_at ? 'text-green-700' : 'text-amber-700' }}">
                        {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                    </p>
                </div>

            </div>

        </section>

        <!-- EDIT PROFILE -->
        <section class="mb-6 rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">
                    Personal Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Update your name and email address.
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

                <div class="mb-5">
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

                <button
                    type="submit"
                    class="rounded-lg bg-[#006B5A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#005747]"
                >
                    Save Changes
                </button>

            </form>

        </section>

        <!-- CHANGE PASSWORD -->
        <section class="rounded-2xl border border-[#E1EBE7] bg-white p-6 shadow-sm">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-[#092B46]">
                    Change Password
                </h2>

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

                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        New Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >
                </div>

                <div class="mb-5">
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Confirm New Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-[#DCE7E2] px-4 py-3 text-sm outline-none focus:border-[#078F83] focus:ring-2 focus:ring-[#078F83]/20"
                    >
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
