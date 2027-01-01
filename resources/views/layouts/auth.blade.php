
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('Images/apple-touch-icon.png') }}">

    @include('partials.favicon')

    <title>@yield('title') | SafeRoute Nepal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="sr-auth-body">

    <div class="sr-auth-shell">

        <header class="sr-welcome-header sr-auth-public-header">
            <nav class="sr-welcome-container sr-welcome-nav">

                <a href="{{ route('home') }}"
                   class="sr-welcome-brand"
                   aria-label="SafeRoute Nepal home">

                    <img
                        src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                        alt="SafeRoute Nepal logo"
                    >

                    <span>SafeRoute Nepal</span>
                </a>

                <div class="sr-auth-header-right">

                    <button type="button" id="sr-install-app"
                        class="sr-welcome-icon-link sr-install-app"
                        aria-label="Install SafeRoute Nepal"
                        title="Install SafeRoute Nepal" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 3v12m-5-5 5 5 5-5"/>
                            <path d="M5 17v3h14v-3"/>
                        </svg>
                    </button>

                    <span class="sr-auth-tagline">
                        Safer journeys,<br>
                        brighter tomorrows
                    </span>

                    @if (request()->routeIs('login'))
                        <a href="{{ route('register') }}"
                           class="sr-welcome-icon-link sr-welcome-icon-link--primary"
                           aria-label="Create account"
                           title="Create account">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                                <path d="M19 8v6"/>
                                <path d="M22 11h-6"/>
                            </svg>
                        </a>

                    @elseif (request()->routeIs('register'))
                        <a href="{{ route('login') }}"
                           class="sr-welcome-icon-link sr-welcome-icon-link--primary"
                           aria-label="Log in"
                           title="Log in">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                <path d="m10 17 5-5-5-5"/>
                                <path d="M15 12H3"/>
                            </svg>
                        </a>

                    @elseif (request()->routeIs('verification.notice'))
                        <a href="{{ route('home') }}"
                           class="sr-welcome-icon-link sr-welcome-icon-link--primary"
                           aria-label="Back to home"
                           title="Back to home">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="m3 10 9-7 9 7"/>
                                <path d="M5 9v12h14V9"/>
                                <path d="M9 21v-7h6v7"/>
                            </svg>
                        </a>

                    @else
                        <a href="{{ route('login') }}"
                           class="sr-welcome-icon-link sr-welcome-icon-link--primary"
                           aria-label="Back to login"
                           title="Back to login">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M19 12H5"/>
                                <path d="m12 19-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif

                </div>
            </nav>
        </header>

        <main class="sr-auth-main">
            <section class="sr-auth-card sr-auth-page">

                <div class="sr-auth-heading">
                    <h1>@yield('heading')</h1>
                    <p>@yield('description')</p>
                </div>

                @yield('content')

            </section>
        </main>

        <footer class="sr-welcome-footer sr-auth-public-footer">
            <div class="sr-welcome-container sr-welcome-footer-inner">
                <span>© {{ date('Y') }} SafeRoute Nepal. All rights reserved.</span>
                <span class="sr-site-footer-credit">Developed by
                    <a href="https://ayushneupane13.com.np/" target="_blank" rel="noopener noreferrer">Ayush Neupane</a>
                </span>
                <a href="{{ route('support.show') }}">Contact support</a>
            </div>
        </footer>

    </div>

    @stack('scripts')

</body>
</html>
