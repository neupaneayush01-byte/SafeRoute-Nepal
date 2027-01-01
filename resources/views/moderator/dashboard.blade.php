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

        <p class="mt-2">Moderator Dashboard</p>

        <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6">
            Review community hazard reports and support reliable
            community verification.
        </p>
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-[#092B46]">
            Moderation Workspace
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">

            <a href="{{ route('admin.hazard-reports.index') }}"
               class="sr-card p-6 transition hover:shadow-md">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl">
                    🛡️
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    Hazard Report Management
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    View, create, edit, approve, reject and delete
                    community hazard reports.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#078F83]">
                    Open Hazard Management →
                </p>
            </a>

            <a href="{{ route('admin.hazard-reports.create') }}"
               class="sr-card p-6 transition hover:shadow-md">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                    +
                </div>

                <h3 class="mt-4 text-lg font-bold text-[#092B46]">
                    Create Hazard Report
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Add a hazard report when moderation or
                    administrative reporting requires it.
                </p>

                <p class="mt-5 text-sm font-semibold text-[#078F83]">
                    Create Report →
                </p>
            </a>

        </div>
    </section>

</main>
@endsection
