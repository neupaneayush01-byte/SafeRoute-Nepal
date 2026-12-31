<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('partials.favicon')

    <title>@yield('title', 'SafeRoute Nepal')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen bg-[#F7FAF9]">

    @auth
        @php
            $currentUser = Auth::user();

            $isSuperAdmin = $currentUser->isSuperAdmin();
            $isAdmin = $currentUser->hasRole('admin');
            $isModerator = $currentUser->hasRole('moderator');
        @endphp

        <!-- HEADER -->
        <header class="sticky top-0 z-50 border-b border-[#E1EBE7] bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3">

                <!-- LOGO -->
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

                <!-- NAVIGATION -->
                <nav class="flex flex-wrap items-center gap-2">

                    @if($isSuperAdmin)
                        <a
                            href="{{ route('super-admin.dashboard') }}"
                            class="rounded-lg bg-[#092B46] px-3 py-2 text-sm font-semibold text-white hover:bg-[#123C5A]"
                        >
                            Super Admin Dashboard
                        </a>

                    @elseif($isAdmin)
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="rounded-lg bg-[#006B5A] px-3 py-2 text-sm font-semibold text-white hover:bg-[#005747]"
                        >
                            Admin Dashboard
                        </a>

                    @elseif($isModerator)
                        <a
                            href="{{ route('moderator.dashboard') }}"
                            class="rounded-lg bg-[#078F83] px-3 py-2 text-sm font-semibold text-white hover:bg-[#06766D]"
                        >
                            Moderator Dashboard
                        </a>
                    @endif

                    <!-- MY PROFILE -->
                    <a
                        href="{{ route('profile.show') }}"
                        class="rounded-lg border border-[#E1EBE7] px-3 py-2 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
                    >
                        My Profile
                    </a>

                    <!-- LOGOUT -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="rounded-lg border border-[#E1EBE7] px-3 py-2 text-sm font-semibold text-[#092B46] hover:bg-[#F7FAF9]"
                        >
                            Log out
                        </button>
                    </form>

                </nav>
            </div>
        </header>
    @endauth

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>