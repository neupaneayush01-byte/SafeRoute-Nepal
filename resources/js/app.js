import '../css/app.css';
import L from 'leaflet';

import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;

L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

// Initialize the SafeRoute Nepal map.
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('saferoute-map');

    if (!mapElement) {
        return;
    }

    const map = L.map(mapElement).setView([27.7172, 85.3240], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const locationControl = L.control({ position: 'topright' });

    locationControl.onAdd = function () {
        const button = L.DomUtil.create('button', 'current-location-button');

        button.type = 'button';
        button.title = 'Show my current location';
        button.setAttribute('aria-label', 'Show my current location');

        button.innerHTML = `
            <svg
                viewBox="0 0 24 24"
                width="22"
                height="22"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="8"/>
                <circle cx="12" cy="12" r="3"/>
                <path d="M12 2v2"/>
                <path d="M12 20v2"/>
                <path d="M2 12h2"/>
                <path d="M20 12h2"/>
            </svg>
        `;

        L.DomEvent.disableClickPropagation(button);

        button.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    map.setView([latitude, longitude], 15);

                    L.marker([latitude, longitude])
                        .addTo(map)
                        .bindPopup('Your current location')
                        .openPopup();
                },
                () => {
                    alert('Unable to get your location. Please allow location access and try again.');
                }
            );
        });

        return button;
    };

    locationControl.addTo(map);

    window.safeRouteMap = map;
});

// Password visibility toggle.
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-password-toggle]');

    if (!toggle) {
        return;
    }

    const fieldId = toggle.dataset.passwordToggle;
    const passwordField = document.getElementById(fieldId);

    if (!passwordField) {
        return;
    }

    const isVisible = passwordField.type === 'text';

    passwordField.type = isVisible ? 'password' : 'text';

    toggle.setAttribute('aria-pressed', String(!isVisible));
    toggle.setAttribute(
        'aria-label',
        isVisible ? 'Show password' : 'Hide password'
    );
});

// Live password requirement feedback on registration.
document.addEventListener('input', (event) => {
    const passwordField = event.target;

    if (
        passwordField.id !== 'password' ||
        !passwordField.closest('.sr-auth-page')
    ) {
        return;
    }

    const feedback = document.getElementById('password-requirements');

    if (!feedback) {
        return;
    }

    const password = passwordField.value;

    const checks = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password) && /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        symbol: /[^A-Za-z0-9]/.test(password),
    };

    Object.entries(checks).forEach(([rule, valid]) => {
        const item = feedback.querySelector(
            `[data-password-rule="${rule}"]`
        );

        if (item) {
            item.classList.toggle('is-valid', valid);
        }
    });

    const allValid = Object.values(checks).every(Boolean);

    feedback.hidden = password.length === 0 || allValid;
});
