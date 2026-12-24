<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.favicon')
    <title>Forgot Password | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <div class="text-center mb-7">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                 alt="SafeRoute Nepal"
                 class="h-16 w-auto mx-auto mb-4">

            <h1 class="text-2xl font-bold text-slate-900">
                Forgot your password?
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Enter your registered email address and we'll send you a password-reset link.
            </p>
        </div>

        @if (session('status'))
            <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm mb-5">
                {{ session('status') }}
            </div>
        @endif

        {{-- Local development reset link --}}
        @if (app()->environment('local') && session('local_reset_url'))
            <div class="bg-teal-50 border border-teal-200 rounded-xl p-4 mb-5">
                <h2 class="text-sm font-bold text-teal-900 mb-2">
                    Local Testing: Password Reset Link
                </h2>

                <p class="text-xs text-teal-800 mb-3">
                    Your reset link is ready. You can copy it or open the reset page directly.
                </p>

                <input
                    type="text"
                    id="localResetUrl"
                    value="{{ session('local_reset_url') }}"
                    readonly
                    class="w-full bg-white border border-teal-200 rounded-lg px-3 py-2 text-xs text-slate-700 mb-3"
                >

                <div class="flex gap-2">
                    <button
                        type="button"
                        onclick="copyResetLink()"
                        class="flex-1 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold py-2.5 rounded-lg transition"
                    >
                        Copy Reset Link
                    </button>

                    <a
                        href="{{ session('local_reset_url') }}"
                        class="flex-1 text-center bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold py-2.5 rounded-lg transition"
                    >
                        Open Reset Page
                    </a>
                </div>

                <p id="copyMessage" class="hidden text-xs text-teal-800 mt-2">
                    Reset link copied successfully.
                </p>

                <p class="text-xs text-teal-700 mt-3">
                    Development use only. This panel is disabled outside the local environment.
                </p>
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

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                    autofocus
                    autocomplete="email"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="you@example.com"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Send Password Reset Link
            </button>
        </form>

        <p class="text-center text-sm mt-6">
            <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">
                ← Back to Login
            </a>
        </p>

    </main>

    <script>
        function copyResetLink() {
            const resetInput = document.getElementById('localResetUrl');
            const message = document.getElementById('copyMessage');

            resetInput.select();
            resetInput.setSelectionRange(0, 99999);

            navigator.clipboard.writeText(resetInput.value)
                .then(() => {
                    message.textContent = 'Reset link copied successfully.';
                    message.classList.remove('hidden');
                })
                .catch(() => {
                    document.execCommand('copy');
                    message.textContent = 'Reset link copied.';
                    message.classList.remove('hidden');
                });
        }
    </script>

</body>
</html>
