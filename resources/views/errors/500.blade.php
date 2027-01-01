<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092B46">
    <title>Something went wrong | SafeRoute Nepal</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #092B46; background: #F7FAF9; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; }
        .card { width: min(100%, 520px); padding: clamp(28px, 6vw, 48px); background: #fff; border: 1px solid #E1EBE7; border-radius: 24px; box-shadow: 0 18px 55px rgba(9,43,70,.08); text-align: center; }
        .brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 34px; font-weight: 800; font-size: 20px; }
        .brand img { width: 44px; height: 44px; object-fit: contain; }
        .icon { width: 64px; height: 64px; margin: 0 auto 22px; display: grid; place-items: center; border-radius: 20px; color: #078F83; background: #EAF7F4; }
        .icon svg { width: 32px; height: 32px; }
        .eyebrow { margin: 0 0 10px; color: #078F83; font-size: 12px; font-weight: 800; letter-spacing: .14em; }
        h1 { margin: 0 0 12px; font-size: clamp(28px, 6vw, 36px); line-height: 1.15; }
        .message { margin: 0; color: #64748B; font-size: 16px; line-height: 1.7; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 28px; }
        .actions a { min-height: 46px; display: inline-flex; align-items: center; justify-content: center; padding: 0 20px; border-radius: 12px; text-decoration: none; font-weight: 700; }
        .primary { color: white; background: #078F83; }
        .secondary { color: #092B46; border: 1px solid #D7E3DF; background: white; }
        .footnote { margin: 26px 0 0; color: #94A3B8; font-size: 12px; line-height: 1.6; }
        @media (max-width: 420px) { .actions { flex-direction: column; } .actions a { width: 100%; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}" alt="">
            <span>SafeRoute Nepal</span>
        </div>
        <div class="icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4"/><path d="M12 17h.01"/>
                <path d="M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3l-7.6-13.1a2 2 0 0 0-3.4 0Z"/>
            </svg>
        </div>
        <p class="eyebrow">SAFEROUTE NEPAL</p>
        <h1>Something went wrong</h1>
        <p class="message">We couldn't complete your request right now. Please try again in a moment.</p>
        <div class="actions">
            <a class="primary" href="{{ url('/') }}">Return to homepage</a>
            <a class="secondary" href="javascript:history.back()">Go back</a>
        </div>
        <p class="footnote">The issue has been recorded. Technical details are kept private.</p>
    </main>
</body>
</html>
