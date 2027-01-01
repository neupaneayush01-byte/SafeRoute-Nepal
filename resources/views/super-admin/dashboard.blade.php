@extends('layouts.app')

@section('title', 'Super Admin Dashboard | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8">

    <section class="sr-dashboard-hero sr-dashboard-hero--navy">
        <p class="sr-dashboard-eyebrow text-sm font-semibold uppercase tracking-wider">
            Platform Oversight
        </p>

        <h1 class="mt-3 text-3xl font-bold">
            Welcome, {{ Auth::user()->name }}!
        </h1>

        <p class="mt-2">Super Administrator Dashboard</p>

        <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6">
            Oversee SafeRoute Nepal, user accounts, community
            hazard reports and moderation activity.
        </p>
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-[#092B46]">
            System Management
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">

            <a href="{{ route('admin.users.index') }}"
               class="sr-card p-6 transition hover:shadow-md">

                <h3 class="text-lg font-bold text-[#092B46]">
                    User Management
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Manage registered users, moderators and permitted roles.
                </p>
            </a>

            <a href="{{ route('admin.hazard-reports.index') }}"
               class="sr-card p-6 transition hover:shadow-md">

                <h3 class="text-lg font-bold text-[#092B46]">
                    Hazard Report Management
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    View, create, edit, approve, reject and delete hazard reports.
                </p>
            </a>

            <a href="{{ route('admin.hazard-reports.deletion-logs') }}"
               class="sr-card p-6 transition hover:shadow-md">

                <h3 class="text-lg font-bold text-[#092B46]">
                    Hazard Deletion Audit
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    See who deleted each hazard report, when it happened,
                    the reason and the original report details.
                </p>
            </a>

        </div>
    </section>

</main>
@endsection
