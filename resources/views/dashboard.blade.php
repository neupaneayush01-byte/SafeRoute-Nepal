@extends('layouts.app')

@section('title', 'SafeRoute Nepal | Dashboard')

@section('content')
<main class="mx-auto max-w-7xl px-4 pb-8">

    <section class="pb-5 pt-8">
        <h1 class="text-2xl font-bold text-[#092B46]">
            Hello, {{ Auth::user()->name }}!
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Stay informed. Travel safely.
        </p>
    </section>

    <section class="mb-6">
        <input
            type="text"
            placeholder="Search locations or road conditions..."
            aria-label="Search locations or road conditions"
            class="sr-control px-4 py-3 text-sm"
        >
    </section>

    <section>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-[#092B46]">
                Live Road Map
            </h2>

            <span class="text-xs font-medium text-[#006B5A]">
                Nepal
            </span>
        </div>

        <div
            id="saferoute-map"
            class="h-[420px] w-full overflow-hidden rounded-2xl border border-[#E1EBE7] shadow-sm"
        ></div>
    </section>

    <section class="py-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <a
                href="{{ route('hazards.create') }}"
                class="sr-button-primary flex w-full items-center justify-center gap-2 px-5 py-4"
            >
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Report a Hazard
            </a>

            <button
                type="button"
                class="sr-button-secondary w-full px-5 py-4"
            >
                Monitor a Route
            </button>

        </div>
    </section>

</main>
@endsection
