@extends('layouts.auth')

@section('title', 'Login')
@section('heading', 'Welcome back')
@section('description', "Log in to continue making Nepal's roads safer.")

@section('content')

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

    <form method="POST" action="{{ route('login') }}" class="sr-auth-form">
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

        <div class="sr-auth-field">
            <label for="password">Password</label>

            <div class="sr-password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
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
        </div>

        <div class="sr-auth-login-options">
            <label class="sr-auth-remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Remember me</span>
            </label>

            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>

        <button type="submit" class="sr-auth-submit">
            Log In
        </button>
    </form>

    <p class="sr-auth-switch">
        Don't have an account?
        <a href="{{ route('register') }}">Create an account</a>
    </p>

    <a href="{{ route('home') }}" class="sr-auth-back">
        ← Back to Welcome
    </a>

@endsection
