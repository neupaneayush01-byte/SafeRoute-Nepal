@extends('layouts.app')

@section('title', 'Admin Dashboard | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8">

    <section class="sr-dashboard-hero sr-dashboard-hero--green">
        <p class="sr-dashboard-eyebrow text-sm font-semibold uppercase tracking-wider">
            System Administration
        </p>

        <h1 class="mt-3 text-3xl font-bold">
            Welcome, {{ Auth::user()->name }}!
        </h1>

        <p class="mt-2">
            Administrator Dashboard
        </p>

        <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6">
            Manage permitted user accounts and moderator access
            within the SafeRoute Nepal platform.
        </p>
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-[#092B46]">
            Administration Workspace
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Access your available administration tools.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <a
                href="{{ route('admin.users.index') }}"
                class="sr-card p-6 transition hover:shadow-md"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-[#078F83]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    User Management
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    View registered users and moderators and manage
                    their permitted account roles.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#006B5A]">
                    Open User Management →
                </p>
            </a>

            <div class="sr-card p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#092B46]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/>
                        <path d="M12 8v4m0 4h.01"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    Moderation Oversight
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Support moderator operations and community
                    verification workflows.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#078F83]">
                    Moderation tools planned
                </p>
            </div>

        </div>
    </section>

</main>
@endsection
