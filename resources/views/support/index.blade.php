@extends(auth()->check() ? 'layouts.app' : 'layouts.auth')

@section('title', 'Contact Support | SafeRoute Nepal')
@section('content')
    <section class="sr-support-page">
        <header class="sr-support-heading">
            <p class="sr-support-eyebrow">SafeRoute Nepal support</p>
            <h1>Contact our team</h1>
            <p>Need help while travelling or using SafeRoute Nepal? Send us a message and include enough detail for us to assist.</p>
        </header>
    @if (session('success'))
        <div class="sr-support-alert sr-support-alert--success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="sr-support-alert sr-support-alert--error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('support.store') }}" class="sr-support-form">
        @csrf

        <div class="sr-support-field">
            <label for="support-name">Your name</label>
            <input id="support-name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" maxlength="120" autocomplete="name" required>
            @error('name') <p class="sr-support-field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sr-support-field">
            <label for="support-email">Email address</label>
            <input id="support-email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" maxlength="255" autocomplete="email" required>
            @error('email') <p class="sr-support-field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sr-support-field">
            <label for="support-subject">Subject</label>
            <input id="support-subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="150" required>
            @error('subject') <p class="sr-support-field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sr-support-field">
            <label for="support-message">How can we help?</label>
            <textarea id="support-message" name="message" rows="6" maxlength="5000" required>{{ old('message') }}</textarea>
            @error('message') <p class="sr-support-field-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="sr-button-primary sr-support-submit">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
            <span>Send message</span>
        </button>
    </form>

        <p class="sr-support-note">For immediate road danger, contact the appropriate local emergency services. SafeRoute Nepal support is not an emergency response service.</p>
    </section>
@endsection
