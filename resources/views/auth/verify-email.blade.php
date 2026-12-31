@extends('layouts.auth')

@section('title', 'Verify Email')
@section('heading', 'Verify your email')
@section('description', 'Verify your email address to continue using SafeRoute Nepal.')

@section('content')

    <div class="sr-auth-user-details">
        <p>Hello {{ $user->name }}!</p>
        <strong>{{ $user->email }}</strong>
    </div>

    @if (session('success'))
        <div class="sr-auth-message sr-auth-message-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="sr-auth-message sr-auth-message-info" role="status">
            {{ session('info') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="sr-auth-message sr-auth-message-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sr-auth-info-panel">
        <h2>Verify using your email link</h2>
        <p>
            Open the verification link sent to your registered email address.
            The link expires after 60 minutes.
        </p>
    </div>

    <form method="POST" action="{{ route('verification.code') }}" class="sr-auth-form">
        @csrf

        <div class="sr-auth-field">
            <label for="code">Or enter your six-digit verification code</label>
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
                class="sr-auth-code-input"
            >

            <small>Your verification code expires after 10 minutes.</small>

            @error('code')
                <span class="sr-auth-field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="sr-auth-submit">
            Verify Email
        </button>
    </form>

    <div class="sr-auth-resend">
        <p>Didn't receive your verification email?</p>

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="sr-auth-secondary-button">
                Resend Verification Link and Code
            </button>
        </form>
    </div>

    @if (app()->environment('local') && session('local_verification_url'))
        <div class="sr-auth-local-panel">
            <h2>Local Development Verification</h2>

            <p>
                These verification details are displayed only in your local
                development environment.
            </p>

            <label for="local-code">Verification Code</label>

            <div class="sr-auth-local-actions">
                <input
                    id="local-code"
                    type="text"
                    readonly
                    value="{{ session('local_verification_code') }}"
                >

                <button type="button" onclick="copyVerificationValue('local-code')">
                    Copy
                </button>
            </div>

            <label for="local-link">Verification Link</label>

            <textarea id="local-link" readonly rows="3">{{ session('local_verification_url') }}</textarea>

            <button
                type="button"
                class="sr-auth-local-full-button"
                onclick="copyVerificationValue('local-link')"
            >
                Copy Verification Link
            </button>

            <a
                href="{{ session('local_verification_url') }}"
                class="sr-auth-local-open"
            >
                Open Verification Link
            </a>
        </div>
    @endif

    <div class="sr-auth-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    function copyVerificationValue(elementId) {
        const field = document.getElementById(elementId);

        if (!field) {
            return;
        }

        const value = field.value;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value);
        } else {
            field.select();
            field.setSelectionRange(0, 99999);
            document.execCommand('copy');
        }
    }
</script>
@endpush
