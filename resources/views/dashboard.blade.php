
@extends('layouts.app')

@section('title', 'SafeRoute Nepal | Dashboard')

@section('content')
<main class="sr-map-dashboard">

    {{-- Floating search and report controls --}}
    <header class="sr-map-topbar">

        <div class="sr-map-search">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>

            <input
                type="search"
                id="map-search"
                placeholder="Search location, road or place..."
                aria-label="Search location, road or place"
                autocomplete="off"
            >
        </div>

        <a
            href="{{ route('hazards.create') }}"
            class="sr-map-report-button"
            aria-label="Report a hazard"
            title="Report a hazard"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            <span>Report Hazard</span>
        </a>

    </header>

    {{-- Full-screen map --}}
    <section class="sr-map-main" aria-label="Live road hazard map">

        <div
            id="saferoute-map"
            role="application"
            aria-label="Interactive map showing verified road hazards across Nepal"
        ></div>

        <div class="sr-map-label">
            <span class="sr-map-live-dot"></span>
            Live Road Map
        </div>

    </section>

    {{-- Bottom navigation --}}
    <nav class="sr-bottom-navigation" aria-label="Main navigation">

        {{-- Map --}}
        <a
            href="{{ route('dashboard') }}"
            class="sr-bottom-nav-item active"
            aria-current="page"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/>
                <path d="M9 3v15M15 6v15"/>
            </svg>
            <span>Map</span>
        </a>

        {{-- Hazard reporting --}}
        <a
            href="{{ route('hazards.create') }}"
            class="sr-bottom-nav-item"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="6" cy="18" r="3"/>
                <circle cx="18" cy="6" r="3"/>
                <path d="m8 16 8-8"/>
            </svg>
            <span>Report</span>
        </a>

        {{-- Profile --}}
        <a
            href="{{ route('profile.show') }}"
            class="sr-bottom-nav-item"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21a8 8 0 0 1 16 0"/>
            </svg>
            <span>Profile</span>
        </a>

    </nav>

</main>
@endsection
