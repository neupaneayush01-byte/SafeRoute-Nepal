
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @include('partials.favicon')
    <title>Create Account | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <div class="text-center mb-7">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                 alt="SafeRoute Nepal"
                 class="h-16 w-auto mx-auto mb-4">

            <h1 class="text-2xl font-bold text-slate-900">
                Create your account
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Join the community and help make Nepal's roads safer.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm mb-5">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                    Full name
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your full name"
                >
            </div>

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
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="At least 8 characters"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                    Confirm password
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your password again"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">
                Log in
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
