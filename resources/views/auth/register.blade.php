@extends('layouts.auth')

@section('title', 'Create Account')
@section('heading', 'Create your account')
@section('description', 'Join SafeRoute Nepal and help make journeys safer.')

@section('content')

    @if ($errors->any())
        <div class="sr-auth-message sr-auth-message-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="sr-auth-form">
        @csrf

        <div class="sr-auth-field">
            <label for="name">Full name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Enter your full name"
            >
        </div>

        <div class="sr-auth-field">
            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="you@example.com"
            >
        </div>

        <div class="sr-auth-field">
            <label for="phone">Phone number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                required
                autocomplete="tel"
                placeholder="Enter your phone number"
            >
        </div>

        <div class="sr-auth-field">
            <label for="password">Password</label>

            <div class="sr-password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create a password"
                    data-password-field
                >

                <button
                    type="button"
                    class="sr-password-toggle"
                    data-password-toggle="password"
                    aria-label="Show password"
                    aria-pressed="false"
                >
                    <svg class="sr-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg class="sr-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                    </svg>
                </button>
            </div>

            <div class="sr-password-feedback" id="password-feedback">
                <p class="sr-password-feedback-title">Password requirements:</p>

                <ul>
                    <li data-password-rule="length">At least 8 characters</li>
                    <li data-password-rule="uppercase">One uppercase letter</li>
                    <li data-password-rule="lowercase">One lowercase letter</li>
                    <li data-password-rule="number">One number</li>
                    <li data-password-rule="symbol">One special character</li>
                </ul>
            </div>
        </div>

        <div class="sr-auth-field">
            <label for="password_confirmation">Confirm password</label>

            <div class="sr-password-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm your password"
                    data-password-field
                >

                <button
                    type="button"
                    class="sr-password-toggle"
                    data-password-toggle="password_confirmation"
                    aria-label="Show password"
                    aria-pressed="false"
                >
                    <svg class="sr-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg class="sr-eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 3 18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="sr-auth-submit">
            Create Account
        </button>
    </form>

    <p class="sr-auth-switch">
        Already have an account?
        <a href="{{ route('login') }}">Log in</a>
    </p>

    <a href="{{ route('home') }}" class="sr-auth-back">
        ← Back to Welcome
    </a>

@endsection
