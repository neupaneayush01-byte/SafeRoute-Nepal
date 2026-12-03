
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50">

    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                     alt="SafeRoute Nepal"
                     class="h-10 w-auto">

                <span class="font-bold text-lg text-slate-900">
                    SafeRoute Nepal
                </span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    Log Out
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">

        <section class="bg-blue-700 text-white rounded-2xl p-6 sm:p-8">
            <p class="text-blue-100 text-sm mb-2">
                Welcome to SafeRoute Nepal
            </p>

            <h1 class="text-2xl sm:text-3xl font-bold">
                Hello, {{ Auth::user()->name }}!
            </h1>

            <p class="mt-3 text-blue-100">
                You're now part of a community working towards safer roads in Nepal.
            </p>
        </section>

        <section class="mt-8">
            <h2 class="text-xl font-bold text-slate-900 mb-4">
                Your Dashboard
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-semibold text-slate-900">
                        Report a Hazard
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Help other road users by reporting road hazards.
                    </p>
                    <span class="inline-block mt-4 text-sm text-slate-400">
                        Coming soon
                    </span>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-semibold text-slate-900">
                        Explore Road Map
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        View road conditions and reported hazards.
                    </p>
                    <span class="inline-block mt-4 text-sm text-slate-400">
                        Coming soon
                    </span>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-semibold text-slate-900">
                        My Reports
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Manage the hazards you've reported.
                    </p>
                    <span class="inline-block mt-4 text-sm text-slate-400">
                        Coming soon
                    </span>
                </div>

            </div>
        </section>

    </main>

</body>
</html>
