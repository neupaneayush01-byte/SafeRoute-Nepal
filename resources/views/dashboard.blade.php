<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">
    @include('partials.favicon')

    <title>SafeRoute Nepal | Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7FAF9]">

    @php
        $currentUser = Auth::user();

        $isSuperAdmin = $currentUser->isSuperAdmin();
        $isAdmin = $currentUser->hasRole('admin');
        $isModerator = $currentUser->hasRole('moderator');
    @endphp

    <!-- COMPACT HEADER -->
    <header class="sticky top-0 z-50 border-b border-[#E1EBE7] bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">

            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                <img
                    src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                    alt="SafeRoute Nepal logo"
                    class="h-10 w-10 shrink-0 object-contain"
                >

                <span class="truncate text-base font-bold tracking-tight text-[#092B46] sm:text-lg">
                    SafeRoute Nepal
                </span>
            </a>

            <nav class="flex shrink-0 items-center gap-2">

                @if($isSuperAdmin)
                    <a
                        href="{{ route('super-admin.dashboard') }}"
                        class="hidden rounded-lg bg-[#092B46] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#123C5A] sm:inline-flex"
                    >
                        Super Admin
                    </a>
                @elseif($isAdmin)
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="hidden rounded-lg bg-[#006B5A] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#005747] sm:inline-flex"
                    >
                        Admin
                    </a>
                @elseif($isModerator)
                    <a
                        href="{{ route('moderator.dashboard') }}"
                        class="hidden rounded-lg bg-[#078F83] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#06766D] sm:inline-flex"
                    >
                        Moderator
                    </a>
                @endif

                <a
                    href="{{ route('profile.show') }}"
                    aria-label="My profile"
                    title="My profile"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-[#E1EBE7] px-3 text-sm font-semibold text-[#092B46] transition hover:bg-[#F7FAF9]"
                >
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                    <span class="hidden sm:inline">My Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        aria-label="Log out"
                        title="Log out"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-[#E1EBE7] px-3 text-sm font-semibold text-[#092B46] transition hover:bg-[#F7FAF9]"
                    >
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>
                        <span class="hidden sm:inline">Log out</span>
                    </button>
                </form>

            </nav>
        </div>

        @if($isSuperAdmin || $isAdmin || $isModerator)
            <div class="border-t border-[#E1EBE7] px-4 py-2 sm:hidden">
                @if($isSuperAdmin)
                    <a href="{{ route('super-admin.dashboard') }}" class="text-sm font-semibold text-[#092B46]">
                        Open Super Admin Dashboard →
                    </a>
                @elseif($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-[#006B5A]">
                        Open Admin Dashboard →
                    </a>
                @elseif($isModerator)
                    <a href="{{ route('moderator.dashboard') }}" class="text-sm font-semibold text-[#078F83]">
                        Open Moderator Dashboard →
                    </a>
                @endif
            </div>
        @endif
    </header>

    <main class="mx-auto max-w-7xl px-4 pb-10 pt-6 sm:px-6 sm:pt-8">

        <!-- WELCOME -->
        <section class="mb-6 sm:mb-8">
            <p class="mb-1 text-sm font-semibold text-[#006B5A]">
                YOUR TRAVEL SAFETY COMPANION
            </p>

            <h1 class="text-2xl font-bold leading-tight tracking-tight text-[#092B46] sm:text-3xl">
                Hello, {{ $currentUser->name }}!
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                Stay informed. Travel safely.
            </p>
        </section>

        <!-- SEARCH -->
        <section class="mb-6 sm:mb-8">
            <label for="dashboard-search" class="sr-only">
                Search locations or road conditions
            </label>

            <div class="relative">
                <svg
                    viewBox="0 0 24 24"
                    class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                <input
                    id="dashboard-search"
                    type="search"
                    placeholder="Search locations or road conditions..."
                    class="sr-control min-h-12 py-3 pl-12 pr-4 text-sm sm:text-base"
                >
            </div>
        </section>

        <!-- LIVE ROAD MAP -->
        <section>
            <div class="mb-3 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#092B46] sm:text-xl">
                        Live Road Map
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                        Explore roads across Nepal
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E7F5F1] px-3 py-1.5 text-xs font-semibold text-[#006B5A]">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z"/>
                        <path d="M9 3v15"/>
                        <path d="M15 6v15"/>
                    </svg>
                    Nepal
                </span>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E1EBE7] bg-white shadow-sm">
                <div
                    id="saferoute-map"
                    class="h-[300px] w-full sm:h-[420px] lg:h-[520px]"
                    aria-label="Interactive road map of Nepal"
                ></div>
            </div>

            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                Map data © OpenStreetMap contributors.
            </p>
        </section>

        <!-- MAIN ACTIONS -->
        <section class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">

            <a
                href="{{ route('hazards.create') }}"
                class="sr-button-primary min-h-14 w-full px-5 py-4 text-base shadow-sm"
            >
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>
                Report a Hazard
            </a>

            <button
                type="button"
                class="sr-button-secondary min-h-14 w-full px-5 py-4 text-base"
            >
                <svg
    viewBox="0 0 24 24"
    class="h-6 w-6"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>
    <circle cx="6" cy="19" r="2"/>
    <circle cx="18" cy="5" r="2"/>
    <path d="M8 19h3a3 3 0 0 0 3-3v-5a3 3 0 0 1 3-3"/>
    <path d="M14 5h2"/>
</svg>
                Monitor a Route
            </button>

        </section>

    </main>
</body>
</html>