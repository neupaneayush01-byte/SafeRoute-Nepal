<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">

    @include('partials.favicon')

    <title>Login | SafeRoute Nepal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <div class="text-center mb-7">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                 alt="SafeRoute Nepal"
                 class="h-16 w-auto mx-auto mb-4">

            <h1 class="text-2xl font-bold text-slate-900">
                Welcome back
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Log in to continue to SafeRoute Nepal.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm mb-5">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email address
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="you@example.com"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your password"
                >

                <div class="text-right mt-2">
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-blue-700 font-semibold hover:underline">
                        Forgot Password?
                    </a>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-slate-300 text-blue-700 focus:ring-blue-600"
                >
                Remember me
            </label>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Log In
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:underline">
                Create an account
            </a>
        </p>

        <p class="text-center mt-4">
            <a href="/" class="text-sm text-slate-500 hover:text-blue-700">
                ← Back to Home
            </a>
        </p>

    </main>
</body>
</html>
