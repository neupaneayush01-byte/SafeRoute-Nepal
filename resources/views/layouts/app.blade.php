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

            $onCommonDashboard = request()->routeIs('dashboard');
            $onProfile = request()->routeIs('profile.show');
            $onActivity = request()->routeIs('profile.activity');

            $roleDashboardRoute = null;
            $roleDashboardLabel = null;

            if ($isSuperAdmin) {
                $roleDashboardRoute = 'super-admin.dashboard';
                $roleDashboardLabel = 'Super Admin Dashboard';
            } elseif ($isAdmin) {
                $roleDashboardRoute = 'admin.dashboard';
                $roleDashboardLabel = 'Admin Dashboard';
            } elseif ($isModerator) {
                $roleDashboardRoute = 'moderator.dashboard';
                $roleDashboardLabel = 'Moderator Dashboard';
            }

            $onRoleDashboard = request()->routeIs(
                'admin.dashboard',
                'moderator.dashboard',
                'super-admin.dashboard'
            );
        @endphp

        <header class="sr-app-header">
            <div class="sr-app-header-inner">

                {{-- Brand --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="sr-app-brand"
                    aria-label="SafeRoute Nepal home"
                >
                    <img
                        src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                        alt="SafeRoute Nepal"
                        class="sr-app-logo"
                    >

                    <span>SafeRoute Nepal</span>
                </a>

                <nav class="sr-app-nav" aria-label="Main navigation">

                    {{-- Common landing dashboard --}}
                    @unless($onCommonDashboard)
                        <a
                            href="{{ route('dashboard') }}"
                            class="sr-app-nav-link"
                            aria-label="Main Dashboard"
                            title="Main Dashboard"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                                <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                                <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                            </svg>
                        </a>
                    @endunless

                    {{-- Additional dashboard for privileged roles --}}
                    @if($roleDashboardRoute && !$onRoleDashboard)
                        <a
                            href="{{ route($roleDashboardRoute) }}"
                            class="sr-app-nav-link"
                            aria-label="{{ $roleDashboardLabel }}"
                            title="{{ $roleDashboardLabel }}"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3 20 6v5c0 5-3.4 8.2-8 10-4.6-1.8-8-5-8-10V6l8-3Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </a>
                    @endif

                    {{-- My Activity --}}
                    @unless($onActivity)
                        <a
                            href="{{ route('profile.activity') }}"
                            class="sr-app-nav-link"
                            aria-label="My Activity"
                            title="My Activity"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 3v18h18"/>
                                <path d="m7 14 4-4 4 3 5-7"/>
                            </svg>
                        </a>
                    @endunless

                    {{-- Profile --}}
                    @unless($onProfile)
                        <a
                            href="{{ route('profile.show') }}"
                            class="sr-app-nav-link"
                            aria-label="My Profile"
                            title="My Profile"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>
                        </a>
                    @endunless

                    {{-- Logout --}}
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="sr-app-logout-form"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="sr-app-nav-link sr-app-logout"
                            aria-label="Log out"
                            title="Log out"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>
                        </button>
                    </form>

                </nav>

            </div>
        </header>
    @endauth

    <main>
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>