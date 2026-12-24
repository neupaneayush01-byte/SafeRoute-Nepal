<header class="sr-public-header">
    <nav class="sr-public-header-inner">
        <a href="{{ route('home') }}" class="sr-public-brand">
            <img
                src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                alt="SafeRoute Nepal"
            >
            <span>SafeRoute Nepal</span>
        </a>

        <div class="sr-public-header-right">
            <span class="sr-public-tagline">
                Safer journeys,<br>
                brighter tomorrows
            </span>

            @if (request()->routeIs('login'))
                <a href="{{ route('register') }}" class="sr-public-header-action">
                    Create account
                </a>
            @elseif (request()->routeIs('register'))
                <a href="{{ route('login') }}" class="sr-public-header-action">
                    Log in
                </a>
            @elseif (request()->routeIs('verification.notice'))
                <a href="{{ route('home') }}" class="sr-public-header-action">
                    Home
                </a>
            @else
                <a href="{{ route('login') }}" class="sr-public-header-action">
                    Back to login
                </a>
            @endif
        </div>
    </nav>
</header>
