import '../css/app.css';
import L from 'leaflet';

import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Configure Leaflet's default marker images
delete L.Icon.Default.prototype._getIconUrl;

L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

// Initialize the SafeRoute Nepal map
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

    // Current location settings
    const MAX_ACCURACY_METRES = 50;
    const MAX_WAIT_TIME = 30000;

    let currentLocationMarker = null;
    let currentAccuracyCircle = null;
    let locationWatchId = null;
    let locationTimeout = null;
    let bestPosition = null;

    const locationControl = L.control({ position: 'topright' });

    locationControl.onAdd = function () {
        const button = L.DomUtil.create(
            'button',
            'current-location-button'
        );

        button.type = 'button';
        button.title = 'Show my current location';
        button.setAttribute('aria-label', 'Show my current location');
        button.innerHTML = '◎';

        L.DomEvent.disableClickPropagation(button);

        function stopLocationTracking() {
            if (locationWatchId !== null) {
                navigator.geolocation.clearWatch(locationWatchId);
                locationWatchId = null;
            }

            if (locationTimeout !== null) {
                clearTimeout(locationTimeout);
                locationTimeout = null;
            }

            button.disabled = false;
        }

        async function getReadableLocation(latitude, longitude) {
            try {
                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                )?.getAttribute('content');

                if (!csrfToken) {
                    throw new Error('CSRF token is unavailable.');
                }

                const response = await fetch('/hazards/reverse-geocode', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        latitude: latitude,
                        longitude: longitude,
                    }),
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(
                        data.message || 'Unable to identify this location.'
                    );
                }

                return data.location_name;

            } catch (error) {
                console.error('Location name lookup failed:', error);
                return null;
            }
        }

        async function displayCurrentLocation(position) {
            stopLocationTracking();

            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            const accuracy = position.coords.accuracy;

            const coordinates = [latitude, longitude];

            map.setView(coordinates, 17);

            // Remove previous current-location marker and accuracy circle.
            if (currentLocationMarker) {
                map.removeLayer(currentLocationMarker);
            }

            if (currentAccuracyCircle) {
                map.removeLayer(currentAccuracyCircle);
            }

            currentLocationMarker = L.marker(coordinates).addTo(map);

            currentAccuracyCircle = L.circle(coordinates, {
                radius: accuracy,
                color: '#078F83',
                fillColor: '#078F83',
                fillOpacity: 0.12,
                weight: 2,
            }).addTo(map);

            currentLocationMarker
                .bindPopup('Finding your location name...')
                .openPopup();

            const locationName = await getReadableLocation(
                latitude,
                longitude
            );

            const popupContent = locationName
                ? `<strong>${escapeHtml(locationName)}</strong>
                   <br><small>GPS accuracy: ±${Math.round(accuracy)} metres</small>`
                : `<strong>Your current location</strong>
                   <br><small>GPS accuracy: ±${Math.round(accuracy)} metres</small>
                   <br><small>Location name unavailable. Please try again.</small>`;

            currentLocationMarker
                .setPopupContent(popupContent)
                .openPopup();
        }

        function finishLocationTracking() {
            stopLocationTracking();

            if (
                bestPosition &&
                bestPosition.coords.accuracy <= MAX_ACCURACY_METRES
            ) {
                displayCurrentLocation(bestPosition);
                return;
            }

            alert(
                'Could not get a GPS reading within 50 metres. ' +
                'Please try again outdoors with location access enabled.'
            );
        }

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value;
            return element.innerHTML;
        }

        button.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            stopLocationTracking();
            bestPosition = null;

            button.disabled = true;

            button.title = 'Finding your location...';

            locationWatchId = navigator.geolocation.watchPosition(
                (position) => {
                    if (
                        !bestPosition ||
                        position.coords.accuracy <
                            bestPosition.coords.accuracy
                    ) {
                        bestPosition = position;
                    }

                    if (
                        position.coords.accuracy <= MAX_ACCURACY_METRES
                    ) {
                        displayCurrentLocation(position);
                    }
                },

                (error) => {
                    stopLocationTracking();
                    button.title = 'Show my current location';

                    if (error.code === error.PERMISSION_DENIED) {
                        alert(
                            'Location permission was denied. ' +
                            'Please allow location access and try again.'
                        );
                    } else if (
                        error.code === error.POSITION_UNAVAILABLE
                    ) {
                        alert(
                            'Your current location is unavailable. Please try again.'
                        );
                    } else if (error.code === error.TIMEOUT) {
                        alert(
                            'The GPS request timed out. Please try again.'
                        );
                    } else {
                        alert('Unable to get your current location.');
                    }
                },

                {
                    enableHighAccuracy: true,
                    timeout: MAX_WAIT_TIME,
                    maximumAge: 0,
                }
            );

            locationTimeout = setTimeout(
                finishLocationTracking,
                MAX_WAIT_TIME
            );
        });

        return button;
    };

    locationControl.addTo(map);

    window.safeRouteMap = map;
});
