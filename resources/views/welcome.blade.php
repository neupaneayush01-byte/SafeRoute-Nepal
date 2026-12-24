<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#14532d">
    @include('partials.favicon')
    <title>SafeRoute Nepal | Safer Roads Together</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

    <!-- Navigation -->
    <header class="bg-white shadow-sm">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                    alt="SafeRoute Nepal"
                    class="h-12 w-auto"
                >

                <span class="text-xl font-bold text-green-800">
                    SafeRoute Nepal
                </span>
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <a href="/" class="hover:text-green-700">Home</a>
                <a href="#about" class="hover:text-green-700">About</a>
                <a href="#features" class="hover:text-green-700">Features</a>
                <a href="#contact" class="hover:text-green-700">Contact</a>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('login') }}"
                   class="rounded-lg border border-green-700 px-4 py-2 font-medium text-green-800">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-lg bg-green-700 px-4 py-2 font-medium text-white hover:bg-green-800">
                    Register
                </a>
            </div>

        </nav>
    </header>

    <!-- Hero Section -->
    <main>

        <section id="about" class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2">

            <div>
                <p class="mb-4 font-semibold uppercase tracking-wider text-green-700">
                    Community-powered road safety
                </p>

                <h1 class="text-4xl font-extrabold leading-tight text-slate-900 md:text-6xl">
                    Your Community.
                    <span class="text-green-700">Safer Roads.</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    Report road hazards, share real-time information and
                    help your community make safer travel decisions across Nepal.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                        Get Started
                    </a>

                    <a href="#features"
                       class="rounded-lg border border-slate-300 px-6 py-3 font-semibold hover:bg-slate-100">
                        Explore Features
                    </a>
                </div>
            </div>

            <div class="rounded-3xl bg-green-100 p-8 text-center">
                <div class="text-8xl">🛣️</div>

                <h2 class="mt-6 text-2xl font-bold text-green-900">
                    Safer journeys start with awareness
                </h2>

                <p class="mt-3 text-green-800">
                    Stay informed. Report hazards. Help others travel safely.
                </p>
            </div>

        </section>

        <!-- Public Interactive Map -->
        <section id="public-map" class="bg-white px-6 py-16">

            <div class="mx-auto max-w-7xl">

                <div class="mb-8 text-center">
                    <p class="font-semibold uppercase tracking-wider text-green-700">
                        Explore Nepal
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900">
                        Explore the Road Safety Map
                    </h2>

                    <p class="mx-auto mt-3 max-w-2xl text-slate-600">
                        Explore the map of Nepal and use your current location
                        to get a better understanding of the surrounding area.
                    </p>
                </div>

                <!-- Leaflet Map -->
                <div
                    id="saferoute-map"
                    class="h-[420px] w-full overflow-hidden rounded-2xl border border-slate-200 shadow-sm md:h-[520px]"
                ></div>

                <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">

                    <p class="text-sm text-slate-500">
                        Map data © OpenStreetMap contributors.
                    </p>

                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800"
                    >
                        Join SafeRoute Nepal
                    </a>

                </div>

            </div>

        </section>

        <!-- Features -->
        <section id="features" class="bg-slate-50 px-6 py-20">

            <div class="mx-auto max-w-7xl">

                <h2 class="text-center text-3xl font-bold text-slate-900">
                    What SafeRoute Nepal Offers
                </h2>

                <div class="mt-12 grid gap-8 md:grid-cols-3">

                    <article class="rounded-2xl border bg-white p-8">
                        <div class="text-4xl">📍</div>

                        <h3 class="mt-4 text-xl font-bold">
                            Hazard Reporting
                        </h3>

                        <p class="mt-3 text-slate-600">
                            Report road hazards with their location and details.
                        </p>
                    </article>

                    <article class="rounded-2xl border bg-white p-8">
                        <div class="text-4xl">🗺️</div>

                        <h3 class="mt-4 text-xl font-bold">
                            Interactive Map
                        </h3>

                        <p class="mt-3 text-slate-600">
                            Explore the map and view available road safety information.
                        </p>
                    </article>

                    <article class="rounded-2xl border bg-white p-8">
                        <div class="text-4xl">🔔</div>

                        <h3 class="mt-4 text-xl font-bold">
                            Safety Notifications
                        </h3>

                        <p class="mt-3 text-slate-600">
                            Receive updates about relevant road hazards.
                        </p>
                    </article>

                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer id="contact" class="bg-green-950 px-6 py-8 text-center text-white">

        <p class="font-semibold">
            SafeRoute Nepal
        </p>

        <p class="mt-2 text-sm text-green-200">
            Your Community. Safer Roads.
        </p>

        <p class="mt-4 text-xs text-green-300">
            © {{ date('Y') }} SafeRoute Nepal. All rights reserved.
        </p>

    </footer>

</body>
</html>
