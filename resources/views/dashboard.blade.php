<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF9FD]">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

            <!-- Logo and App Name -->
            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                    alt="SafeRoute Nepal"
                    class="h-10 w-10 object-contain"
                >

                <span class="font-bold text-lg text-[#001938]">
                    SafeRoute Nepal
                </span>
            </a>

            <!-- Header Actions -->
            <div class="flex items-center gap-2">

                <button
                    type="button"
                    aria-label="Notifications"
                    class="relative h-11 w-11 rounded-xl border border-slate-200 flex items-center justify-center text-[#001938] hover:bg-slate-50"
                >
                    <span class="text-xl">♧</span>

                    <span class="absolute top-0 right-0 h-5 w-5 rounded-full bg-[#001938] text-white text-xs flex items-center justify-center">
                        3
                    </span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        aria-label="Log out"
                        class="h-11 w-11 rounded-xl border border-slate-200 flex items-center justify-center text-[#001938] hover:bg-slate-50"
                    >
                        <span class="text-lg">♙</span>
                    </button>
                </form>

            </div>
        </div>
    </header>

    <!-- Main Dashboard -->
    <main class="min-h-screen bg-[#FAF9FD]">

        <!-- Welcome and Search Section -->
        <section class="max-w-6xl mx-auto px-4 pt-6 pb-4">

            <h1 class="text-2xl font-bold text-[#001938]">
                Hello, {{ Auth::user()->name }}!
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Stay informed. Travel safely.
            </p>

            <!-- Search Bar -->
            <div class="mt-5">
                <input
                    type="text"
                    placeholder="Search locations or road conditions..."
                    aria-label="Search locations or road conditions"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#006B5A]"
                >
            </div>

        </section>
<!-- Map Section -->
<section class="max-w-6xl mx-auto px-4">

    <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold text-[#001938]">
            Live Road Map
        </h2>

        <span class="text-xs text-[#006B5A] font-medium">
            Nepal
        </span>
    </div>

    <!-- Leaflet Map -->
    <div
        id="saferoute-map"
        class="w-full h-[420px] rounded-2xl border border-slate-200 overflow-hidden shadow-sm"
    ></div>

</section>


        </section>

        <!-- Main Actions -->
        <section class="max-w-6xl mx-auto px-4 py-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <button
                    type="button"
                    class="rounded-xl bg-[#001938] text-white py-4 px-5 font-semibold hover:bg-[#002E5D]"
                >
                    + Report a Hazard
                </button>

                <button
                    type="button"
                    class="rounded-xl bg-[#006B5A] text-white py-4 px-5 font-semibold hover:bg-[#005747]"
                >
                    Monitor a Route
                </button>

            </div>

        </section>

    </main>

</body>
</html>
