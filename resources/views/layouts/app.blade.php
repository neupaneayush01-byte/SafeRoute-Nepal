<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">

    @include('partials.favicon')

    <title>@yield('title', 'SafeRoute Nepal')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-[#F7FAF9]">

    <header class="sr-welcome-header">
        <nav class="sr-welcome-nav sr-welcome-container">

            <a href="{{ route('home') }}" class="sr-welcome-brand">
                <img
                    src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                    alt="SafeRoute Nepal"
                >
                <span>SafeRoute Nepal</span>
            </a>

            <div class="sr-auth-tagline">
                Safer journeys,<br>
                brighter tomorrows
            </div>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>
