
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.favicon')
    <title>Verify Email | SafeRoute Nepal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">

    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <!-- Logo and Heading -->
        <div class="text-center mb-7">
            <img
                src="{{ asset('Images/SafeRouteNepal_logo.png') }}"
                alt="SafeRoute Nepal"
                class="h-16 w-auto mx-auto mb-4"
            >

            <h1 class="text-2xl font-bold text-slate-900">
                Verify Your Email
            </h1>

            <p class="text-sm text-slate-500 mt-2 leading-6">
                Hello {{ $user->name }}! Verify your email address to continue using SafeRoute Nepal.
            </p>

            <p class="text-sm font-semibold text-slate-700 mt-2 break-all">
                {{ $user->email }}
            </p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- General Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm mb-5">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Email Link Instructions -->
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-5">
            <h2 class="text-sm font-semibold text-slate-800 mb-1">
                Verify using your email link
            </h2>

            <p class="text-sm text-slate-600 leading-5">
                Open the verification link sent to your registered email address.
                The link expires after 60 minutes.
            </p>
        </div>

        <!-- OTP Verification -->
        <form method="POST" action="{{ route('verification.code') }}" class="space-y-4">
            @csrf

            <div>
                <label for="code" class="block text-sm font-medium text-slate-700 mb-1">
                    Or enter your six-digit verification code
                </label>

                <input
                    id="code"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    required
                    placeholder="Enter 6-digit code"
                    value="{{ old('code') }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-center text-lg tracking-[0.5em] focus:outline-none focus:ring-2 focus:ring-blue-600"
                >

                @error('code')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror

                <p class="text-xs text-slate-500 mt-2">
                    Your verification code expires after 10 minutes.
                </p>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Verify Email
            </button>
        </form>

        <!-- Resend Verification -->
        <div class="border-t border-slate-200 mt-6 pt-5">
            <p class="text-sm text-slate-600 text-center mb-3">
                Didn't receive your verification email?
            </p>

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full border border-blue-700 text-blue-700 hover:bg-blue-50 font-semibold py-3 rounded-lg transition"
                >
                    Resend Verification Link and Code
                </button>
            </form>
        </div>

        <!-- Local Development Credentials -->
        @if (app()->environment('local') && session('local_verification_url'))
            <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-4">

                <h2 class="text-sm font-bold text-amber-900 mb-2">
                    Local Development Verification
                </h2>

                <p class="text-xs text-amber-800 leading-5 mb-4">
                    These verification details are displayed only in your local development environment.
                    They will not appear on the deployed website.
                </p>

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Verification Code
                </label>

                <div class="flex gap-2 mb-4">
                    <input
                        id="local-code"
                        type="text"
                        readonly
                        value="{{ session('local_verification_code') }}"
                        class="min-w-0 flex-1 rounded-lg border border-amber-300 bg-white px-3 py-2 font-mono text-lg tracking-widest"
                    >

                    <button
                        type="button"
                        onclick="copyVerificationValue('local-code')"
                        class="bg-amber-600 hover:bg-amber-700 text-white px-3 rounded-lg text-sm"
                    >
                        Copy
                    </button>
                </div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Verification Link
                </label>

                <textarea
                    id="local-link"
                    readonly
                    rows="3"
                    class="w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs break-all"
                >{{ session('local_verification_url') }}</textarea>

                <button
                    type="button"
                    onclick="copyVerificationValue('local-link')"
                    class="w-full mt-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 rounded-lg transition"
                >
                    Copy Verification Link
                </button>

                <a
                    href="{{ session('local_verification_url') }}"
                    class="block text-center mt-3 text-sm font-semibold text-blue-700 hover:underline"
                >
                    Open Verification Link
                </a>
            </div>
        @endif

        <!-- Logout -->
        <div class="text-center mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="text-sm text-slate-500 hover:text-red-600"
                >
                    Log out
                </button>
            </form>
        </div>

    </main>

    <script>
        function copyVerificationValue(elementId) {
            const field = document.getElementById(elementId);

            navigator.clipboard.writeText(field.value);
        }
    </script>

</body>
</html>
