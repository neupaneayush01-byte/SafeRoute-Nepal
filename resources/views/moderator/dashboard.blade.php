
@extends('layouts.app')

@section('title', 'Moderator Dashboard | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8">

    <section class="sr-dashboard-hero sr-dashboard-hero--navy">
        <p class="sr-dashboard-eyebrow text-sm font-semibold uppercase tracking-wider">
            Community Moderation
        </p>

        <h1 class="mt-3 text-3xl font-bold">
            Welcome, {{ Auth::user()->name }}!
        </h1>

        <p class="mt-2">
            Moderator Dashboard
        </p>

        <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6">
            Help maintain a reliable and safe community by reviewing
            hazard reports and supporting community verification.
        </p>
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-[#092B46]">
            Moderation Workspace
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Access your moderation tools.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="sr-card p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl">
                    🛡️
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    Hazard Report Verification
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Review and verify hazard reports submitted by
                    registered users.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#078F83]">
                    Coming in the hazard verification milestone
                </p>
            </div>

            <div class="sr-card p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                    📋
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    Community Verification
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Support the verification of community-submitted
                    information.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#078F83]">
                    Coming in the community verification milestone
                </p>
            </div>

        </div>
    </section>

</main>
@endsection
