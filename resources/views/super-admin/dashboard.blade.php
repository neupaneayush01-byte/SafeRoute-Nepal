<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">
    @include('partials.favicon')

    <title>Super Admin Dashboard | SafeRoute Nepal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7FAF9]">

    <header class="sticky top-0 z-50 border-b border-[#E1EBE7] bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">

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
                    class="rounded-xl border border-[#E1EBE7] px-4 py-2.5 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
                >
                    Main Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-xl bg-[#092B46] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#123C5A]"
                    >
                        Log out
                    </button>
                </form>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">

        <section class="sr-dashboard-hero sr-dashboard-hero--navy">
            <p class="sr-dashboard-eyebrow text-sm font-semibold uppercase tracking-wider">
                Platform Oversight
            </p>

            <h1 class="mt-3 text-3xl font-bold">
                Welcome, {{ Auth::user()->name }}!
            </h1>

            <p class="mt-2">
                Super Administrator Dashboard
            </p>

            <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6">
                Oversee the SafeRoute Nepal platform and manage
                administrator access, users and moderators.
            </p>
        </section>

        <section class="mt-8">
            <h2 class="text-xl font-bold text-[#092B46]">
                System Management
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Access your platform administration tools.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                <a
                    href="{{ route('admin.users.index') }}"
                    class="sr-card p-6 transition hover:shadow-md"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl">
                        👥
                    </div>

                    <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                        User Management
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Oversee registered accounts and manage permitted
                        user, moderator and administrator roles.
                    </p>

                    <p class="mt-5 text-sm font-semibold text-[#006B5A]">
                        Open User Management →
                    </p>
                </a>

                <div class="sr-card p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                        🔐
                    </div>

                    <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                        Super Administrator Access
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Your account has the highest level of authority
                        within the platform.
                    </p>

                    <p class="mt-5 text-sm font-semibold text-emerald-700">
                        Protected Account
                    </p>
                </div>

            </div>
        </section>

    </main>

</body>
</html>