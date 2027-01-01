@extends('layouts.auth')

@section('title', '419 - Session expired')
@section('heading', 'Session expired')
@section('description', 'Your session has expired for security reasons.')

@section('content')
    <div class="sr-error-page" role="status">
        <div class="sr-error-code" aria-hidden="true">419</div>
        <p>Return to the previous page and try again. If you were submitting a form, review your details before resubmitting.</p>
        <div class="sr-error-actions">
            <a href="{{ route('home') }}" class="sr-welcome-action sr-welcome-action--primary">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9"/><path d="M9 21v-7h6v7"/></svg>
                <span>Go to SafeRoute Nepal</span>
            </a>
            <button type="button" class="sr-welcome-action sr-welcome-action--secondary" onclick="window.location.reload()">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.8-2L20 12M4 12l2.6 5a7 7 0 0 0 11.8-2"/></svg>
                <span>Try again</span>
            </button>
        </div>
    </div>
@endsection
