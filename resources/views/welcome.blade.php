
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#092B46">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('Images/apple-touch-icon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('partials.favicon')

    <title>SafeRoute Nepal | Safer Journeys, Brighter Tomorrows</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="sr-welcome">
    <header class="sr-welcome-header">
        <nav class="sr-welcome-container sr-welcome-nav">
            <a href="{{ route('home') }}" class="sr-welcome-brand" aria-label="SafeRoute Nepal home">
                <img src="{{ asset('Images/SafeRouteNepal_logo.png') }}" alt="SafeRoute Nepal logo">
                <span>SafeRoute Nepal</span>
            </a>

            <div class="sr-welcome-actions">
                <button type="button" id="sr-install-app"
                    class="sr-welcome-icon-link sr-install-app"
                    aria-label="Install SafeRoute Nepal"
                    title="Install SafeRoute Nepal" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M12 3v12m-5-5 5 5 5-5"/>
                        <path d="M5 17v3h14v-3"/>
                    </svg>
                </button>
                <a href="{{ route('login') }}"
                   class="sr-welcome-icon-link"
                   aria-label="Login"
                   title="Login">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <path d="m10 17 5-5-5-5"/>
                        <path d="M15 12H3"/>
                    </svg>
                </a>

                <a href="{{ route('register') }}"
                   class="sr-welcome-icon-link sr-welcome-icon-link--primary"
                   aria-label="Register"
                   title="Register">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M19 8v6"/>
                        <path d="M22 11h-6"/>
                    </svg>
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section id="about" class="sr-welcome-container sr-welcome-hero">
            <span class="sr-welcome-eyebrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                Community-powered road safety
            </span>

            <h1 class="sr-welcome-title">
                Your Community.
                <span>Safer Roads.</span>
            </h1>

            <p class="sr-welcome-description">
                Report road hazards, share real-time information and help
                your community make safer travel decisions across Nepal.
            </p>

            <div class="sr-welcome-hero-actions">
                <a href="{{ route('register') }}" class="sr-welcome-action sr-welcome-action--primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                    Get Started
                </a>

                <a href="#features" class="sr-welcome-action sr-welcome-action--secondary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/>
                        <path d="M9 3v15"/>
                        <path d="M15 6v15"/>
                    </svg>
                    Explore Features
                </a>
            </div>
        </section>

        <section id="map-section" class="sr-welcome-container sr-welcome-map-section">
            <div class="sr-welcome-map-heading">
                <div>
                    <p class="sr-welcome-section-label">Explore Nepal</p>
                    <h2>Explore the Road Safety Map</h2>
                    <p>
                        Explore the map of Nepal and use your current location
                        to understand the surrounding area.
                    </p>
                </div>

                <div class="sr-welcome-map-tag">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    Interactive map
                </div>
            </div>

            <div class="sr-welcome-map-frame">
                <div id="saferoute-map" aria-label="Interactive SafeRoute Nepal map"></div>
            </div>

            <p class="sr-welcome-map-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 11v5"/>
                    <path d="M12 8h.01"/>
                </svg>
                Map data © OpenStreetMap contributors.
            </p>
        </section>

        <section id="features" class="sr-welcome-features">
            <div class="sr-welcome-container">
                <div class="sr-welcome-features-heading">
                    <p class="sr-welcome-section-label">Built around road safety</p>
                    <h2>Supporting Safer Journeys</h2>
                </div>

                <div class="sr-welcome-features-grid">
                    <article class="sr-welcome-feature">
                        <div class="sr-welcome-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                <path d="M12 8v4"/>
                                <path d="M12 16h.01"/>
                            </svg>
                        </div>
                        <h3>Hazard Reporting</h3>
                        <p>Report road hazards with their location, images and details.</p>
                    </article>

                    <article class="sr-welcome-feature">
                        <div class="sr-welcome-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/>
                                <path d="M9 3v15"/>
                                <path d="M15 6v15"/>
                            </svg>
                        </div>
                        <h3>Interactive Map</h3>
                        <p>Explore road safety information and understand nearby locations.</p>
                    </article>

                    <article class="sr-welcome-feature">
                        <div class="sr-welcome-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                <path d="M10 21h4"/>
                            </svg>
                        </div>
                        <h3>Safety Notifications</h3>
                        <p>Stay informed about relevant road safety updates.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer id="contact" class="sr-welcome-footer">
        <div class="sr-welcome-container sr-welcome-footer-inner">
            <span>Safer journeys, brighter tomorrows.</span>
            <a href="{{ route('support.show') }}">Contact support</a>
            <span>© {{ date('Y') }} SafeRoute Nepal. All rights reserved.</span>
            <span class="sr-site-footer-credit">Developed by
                <a href="https://ayushneupane13.com.np/" target="_blank" rel="noopener noreferrer">Ayush Neupane</a>
            </span>
        </div>
    </footer>
</body>
</html>
