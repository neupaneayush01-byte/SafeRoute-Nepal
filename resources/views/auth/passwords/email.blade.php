@extends('layouts.auth')

@section('title', 'Forgot Password')
@section('heading', 'Forgot your password?')
@section('description', "Enter your registered email address and we'll send you a password-reset link.")

@section('content')

    @if (session('status'))
        <div class="sr-auth-message sr-auth-message-success" role="status">
            {{ session('status') }}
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

    @if (app()->environment('local') && session('local_reset_url'))
        <div class="sr-auth-local-panel">
            <h2>Local Testing: Password Reset Link</h2>
            <p>Your reset link is ready. You can copy it or open the reset page directly.</p>

            <input
                type="text"
                id="localResetUrl"
                value="{{ session('local_reset_url') }}"
                readonly
            >

            <div class="sr-auth-local-actions">
                <button type="button" onclick="copyResetLink()">Copy Reset Link</button>
                <a href="{{ session('local_reset_url') }}">Open Reset Page</a>
            </div>

            <p id="copyMessage" class="sr-auth-copy-message" hidden>
                Reset link copied successfully.
            </p>

            <small>Development use only. This panel is disabled outside the local environment.</small>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="sr-auth-form">
        @csrf

        <div class="sr-auth-field">
            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="you@example.com"
            >
        </div>

        <button type="submit" class="sr-auth-submit">
            Send Password Reset Link
        </button>
    </form>

    <a href="{{ route('login') }}" class="sr-auth-back">
        ← Back to Login
    </a>

@endsection

@push('scripts')
<script>
    function copyResetLink() {
        const resetInput = document.getElementById('localResetUrl');
        const message = document.getElementById('copyMessage');

        resetInput.select();
        resetInput.setSelectionRange(0, 99999);

        navigator.clipboard.writeText(resetInput.value)
            .then(() => {
                message.hidden = false;
            })
            .catch(() => {
                document.execCommand('copy');
                message.hidden = false;
            });
    }
</script>
@endpush
