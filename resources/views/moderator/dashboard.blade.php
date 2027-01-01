@extends('layouts.app')

@section('title', 'Moderator Dashboard | SafeRoute Nepal')

@section('content')
<main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
    <section class="sr-dashboard-hero sr-dashboard-hero--navy">
        <p class="sr-dashboard-eyebrow text-sm font-semibold uppercase tracking-wider">Community moderation</p>
        <h1 class="mt-3 text-3xl font-bold sm:text-4xl">Welcome, {{ Auth::user()->name }}!</h1>
        <p class="mt-2 text-lg">Moderator Dashboard</p>
        <p class="sr-dashboard-description mt-4 max-w-2xl text-sm leading-6 sm:text-base">
            Review community hazard reports, assess supporting evidence and help keep road safety information reliable.
        </p>
    </section>

    <section class="mt-8" aria-labelledby="moderation-workspace-title">
        <div class="mb-5">
            <h2 id="moderation-workspace-title" class="text-xl font-bold text-[#092B46] sm:text-2xl">Moderation workspace</h2>
            <p class="mt-1 text-sm text-slate-500">Your tools for reviewing and validating community reports.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <a href="{{ route('admin.hazard-reports.index') }}" class="sr-card sr-dashboard-action-card p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="sr-dashboard-action-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-[#092B46]">Hazard report management</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">Review reports, inspect submitted evidence and approve or reject reports.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#078F83]">Open report management <span aria-hidden="true">→</span></span>
            </a>

            <a href="{{ route('dashboard') }}" class="sr-card sr-dashboard-action-card p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="sr-dashboard-action-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/></svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-[#092B46]">Community hazard map</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">Explore reported road hazards and their locations on the live map.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#078F83]">Open hazard map <span aria-hidden="true">→</span></span>
            </a>

            <a href="{{ route('profile.activity') }}" class="sr-card sr-dashboard-action-card p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="sr-dashboard-action-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 5-7"/></svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-[#092B46]">My activity</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">Review your own reports and community verification activity.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#078F83]">View my activity <span aria-hidden="true">→</span></span>
            </a>

            <a href="{{ route('support.show') }}" class="sr-card sr-dashboard-action-card p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="sr-dashboard-action-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 13h3v6H6a2 2 0 0 1-2-2v-4Zm16 0h-3v6h1a2 2 0 0 0 2-2v-4Z"/><path d="M17 19c-.8 1.2-2.2 2-4 2h-1"/></svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-[#092B46]">Contact support</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">Get help with moderation tools or report a platform issue.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#078F83]">Open support <span aria-hidden="true">→</span></span>
            </a>
        </div>
    </section>
</main>
@endsection
