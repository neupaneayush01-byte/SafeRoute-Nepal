
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.favicon')
    <title>Reset Password | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <div class="text-center mb-7">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                 alt="SafeRoute Nepal"
                 class="h-16 w-auto mx-auto mb-4">

            <h1 class="text-2xl font-bold text-slate-900">
                Create a new password
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Choose a new password for your SafeRoute Nepal account.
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

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="you@example.com"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    New password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your new password"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                    Confirm new password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Confirm your new password"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Reset Password
            </button>
        </form>

        <p class="text-center text-sm mt-6">
            <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">
                ← Back to Login
            </a>
        </p>

    </main>
</body>
</html>
