import './pwa.js';

import '../css/app.css';
import L from 'leaflet';
import { MarkerClusterGroup } from 'leaflet.markercluster';
import 'leaflet.markercluster/dist/MarkerCluster.Default.css';

import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;

L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

// ==========================================
// SAFEROUTE NEPAL MAP
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('saferoute-map');

    if (!mapElement) return;

    const nepalBounds = L.latLngBounds(
        [26.347, 80.058],
        [30.447, 88.201]
    );

    const mapParams = new URLSearchParams(window.location.search);
    const requestedLat = Number(mapParams.get('lat'));
    const requestedLng = Number(mapParams.get('lng'));
    const requestedZoom = Number(mapParams.get('zoom'));

    const hasRequestedLocation =
        mapParams.has('lat') &&
        mapParams.has('lng') &&
        Number.isFinite(requestedLat) &&
        Number.isFinite(requestedLng) &&
        requestedLat >= -90 && requestedLat <= 90 &&
        requestedLng >= -180 && requestedLng <= 180;

    const initialCenter = hasRequestedLocation
        ? [requestedLat, requestedLng]
        : [27.7172, 85.3240];

    const initialZoom = hasRequestedLocation &&
        Number.isFinite(requestedZoom) &&
        requestedZoom >= 6 && requestedZoom <= 19
        ? requestedZoom
        : 12;

    const map = L.map(mapElement, {
        minZoom: 6,
        maxZoom: 19,
        maxBounds: nepalBounds.pad(0.12),
        maxBoundsViscosity: 1.0,
        zoomControl: false,
        scrollWheelZoom: true,
        zoomSnap: 0.5,
    });

    map.setView(initialCenter, initialZoom);

    // Continue using standard OpenStreetMap tiles.
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
        subdomains: ['a', 'b', 'c'],
        crossOrigin: true,
    }).addTo(map);

    L.control.zoom({ position: 'bottomright' }).addTo(map);

    const refreshMapSize = () => map.invalidateSize({ pan: false });

    setTimeout(refreshMapSize, 250);
    setTimeout(refreshMapSize, 800);

    if ('ResizeObserver' in window) {
        const mapResizeObserver = new ResizeObserver(refreshMapSize);
        mapResizeObserver.observe(mapElement);
    }

    // ==========================================
    // LOCATION LOOKUP
    // ==========================================

    async function getReadableLocation(lat, lon) {
        try {
            const params = new URLSearchParams({
                format: 'jsonv2',
                lat: String(lat),
                lon: String(lon),
                zoom: '18',
                addressdetails: '1',
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?${params}`,
                {
                    headers: { Accept: 'application/json' },
                }
            );

            if (!response.ok) throw new Error('Reverse geocoding failed.');

            const data = await response.json();

            return data.name ||
                data.address?.road ||
                data.address?.neighbourhood ||
                data.address?.suburb ||
                data.display_name ||
                null;
        } catch (error) {
            console.error('Location name lookup failed:', error);
            return null;
        }
    }

    function getFullPlaceName(data) {
        if (!data) return 'Selected location';

        return data.display_name ||
            data.name ||
            data.address?.road ||
            data.address?.suburb ||
            'Selected location';
    }

    // ==========================================
    // HAZARD CATEGORIES
    // ==========================================

    const categoryConfig = {
        road_damage: {
            label: 'Road Damage',
            color: '#DC2626',
            icon: `
                <path d="M8 3 5 21"/>
                <path d="M16 3 19 21"/>
                <path d="M12 4v3"/>
                <path d="m12 11-2 2 3 2-2 2"/>
            `,
        },
        landslide: {
            label: 'Landslide',
            color: '#EA580C',
            icon: `
                <path d="m2 20 8-13 4 7 2-3 6 9H2Z"/>
                <path d="m7 14 2 2"/>
                <path d="m14 16 2 1"/>
            `,
        },
        flooding: {
            label: 'Flooding',
            color: '#2563EB',
            icon: `
                <path d="M3 8c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2"/>
                <path d="M3 13c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2"/>
                <path d="M3 18c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2"/>
            `,
        },
        road_blockage: {
            label: 'Road Blockage',
            color: '#C2410C',
            icon: `
                <circle cx="12" cy="12" r="8"/>
                <path d="m7 7 10 10"/>
            `,
        },
        accident: {
            label: 'Accident',
            color: '#9333EA',
            icon: `
                <path d="m5 16 1-5 2-3h8l2 3 1 5"/>
                <path d="M5 16h14"/>
                <path d="M7 16v2M17 16v2"/>
                <path d="M9 8 7 5M15 8l2-3"/>
                <path d="M10 12h4"/>
            `,
        },
        other: {
            label: 'Other Hazard',
            color: '#D97706',
            icon: `
                <path d="M12 3 22 20H2L12 3Z"/>
                <path d="M12 9v5"/>
                <path d="M12 17h.01"/>
            `,
        },
    };

    function createHazardIcon(category) {
        const config = categoryConfig[category] || categoryConfig.other;

        return L.divIcon({
            className: 'sr-hazard-div-icon',
            html: `
                <div class="sr-hazard-marker sr-hazard-marker-pulse" style="
                    width:42px;height:42px;background:${config.color};
                    border:3px solid #fff;border-radius:50% 50% 50% 0;
                    transform:rotate(-45deg);
                    box-shadow:0 3px 8px rgba(0,0,0,.3);
                    display:flex;align-items:center;justify-content:center;
                ">
                    <svg width="23" height="23" viewBox="0 0 24 24"
                        fill="none" stroke="#fff" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        style="transform:rotate(45deg)" aria-hidden="true">
                        ${config.icon}
                    </svg>
                </div>
            `,
            iconSize: [42, 52],
            iconAnchor: [21, 48],
            popupAnchor: [0, -45],
        });
    }

    // ==========================================
    // HAZARD POPUPS
    // ==========================================

    const hazardLocationCache = new Map();

    function createHazardPopup(hazard) {
        const container = document.createElement('div');
        container.className = 'sr-hazard-popup';

        const title = document.createElement('strong');
        title.textContent =
            categoryConfig[hazard.category]?.label || 'Road Hazard';

        const description = document.createElement('p');
        description.textContent =
            hazard.description || 'No description available.';

        const location = document.createElement('small');
        const latitude = Number(hazard.latitude);
        const longitude = Number(hazard.longitude);
        const coordinatesText =
            `Coordinates: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;

        location.textContent =
            hazard.location_name?.trim() || 'Finding location name...';

        const status = document.createElement('span');
        status.className = 'sr-hazard-popup-status';
        status.textContent = 'Verified hazard';

        container.append(title, description, location, status);

        const verificationSummary = document.createElement('div');
        verificationSummary.className = 'sr-verification-summary';
        verificationSummary.textContent =
            `Community responses: ${Number(hazard.confirmations_count || 0)} confirmed · ${Number(hazard.disputes_count || 0)} disputed`;
        container.appendChild(verificationSummary);

        if (hazard.authenticated && !hazard.is_owner && !hazard.my_response) {
            const verificationForm = document.createElement('form');
            verificationForm.className = 'sr-verification-form';
            verificationForm.method = 'POST';
            verificationForm.action = `/hazards/${encodeURIComponent(hazard.id)}/verifications`;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken || '';
            verificationForm.appendChild(csrfInput);

            const responseInput = document.createElement('input');
            responseInput.type = 'hidden';
            responseInput.name = 'response';
            verificationForm.appendChild(responseInput);

            const latitudeInput = document.createElement('input');
            latitudeInput.type = 'hidden';
            latitudeInput.name = 'latitude';
            verificationForm.appendChild(latitudeInput);

            const longitudeInput = document.createElement('input');
            longitudeInput.type = 'hidden';
            longitudeInput.name = 'longitude';
            verificationForm.appendChild(longitudeInput);

            const accuracyInput = document.createElement('input');
            accuracyInput.type = 'hidden';
            accuracyInput.name = 'accuracy';
            verificationForm.appendChild(accuracyInput);

            const reasonLabel = document.createElement('label');
            reasonLabel.className = 'sr-verification-reason-label';
            reasonLabel.textContent = 'Reason for dispute';
            reasonLabel.hidden = true;

            const reasonInput = document.createElement('textarea');
            reasonInput.name = 'reason';
            reasonInput.rows = 2;
            reasonInput.maxLength = 1000;
            reasonInput.minLength = 5;
            reasonInput.placeholder = 'Explain why this hazard report is disputed...';
            reasonInput.hidden = true;
            reasonInput.setAttribute('aria-label', 'Reason for dispute');

            const actions = document.createElement('div');
            actions.className = 'sr-verification-actions';

            const confirmButton = document.createElement('button');
            confirmButton.type = 'button';
            confirmButton.className = 'sr-verification-confirm';
            confirmButton.setAttribute('aria-label', 'Confirm hazard');
            confirmButton.title = 'Confirm hazard';
            confirmButton.innerHTML = `
                <svg viewBox="0 0 24 24" width="21" height="21"
                    fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            `;
            confirmButton.addEventListener('click', () => {
                responseInput.value = 'confirm';
                reasonInput.required = false;
                reasonInput.value = '';
                verificationForm.requestSubmit();
            });

            const disputeButton = document.createElement('button');
            disputeButton.type = 'button';
            disputeButton.className = 'sr-verification-dispute';
            disputeButton.setAttribute('aria-label', 'Dispute hazard');
            disputeButton.title = 'Dispute hazard';
            disputeButton.innerHTML = `
                <svg viewBox="0 0 24 24" width="21" height="21"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m12 3 10 18H2L12 3Z"/>
                    <path d="M12 9v5m0 3h.01"/>
                </svg>
            `;
            disputeButton.addEventListener('click', () => {
                reasonLabel.hidden = false;
                reasonInput.hidden = false;
                reasonInput.required = true;
                reasonInput.focus();
                responseInput.value = 'dispute';
                submitDispute.hidden = false;
                disputeButton.hidden = true;
            });

            const submitDispute = document.createElement('button');
            submitDispute.type = 'submit';
            submitDispute.className = 'sr-verification-submit-dispute';
            submitDispute.setAttribute('aria-label', 'Submit dispute');
            submitDispute.title = 'Submit dispute';
            submitDispute.innerHTML = `
                <svg viewBox="0 0 24 24" width="20" height="20"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                    <path d="M22 2 11 13"/>
                </svg>
            `;
            submitDispute.hidden = true;

            verificationForm.append(reasonLabel, reasonInput, actions);
            actions.append(confirmButton, disputeButton, submitDispute);

            verificationForm.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!responseInput.value) return;

                if (responseInput.value === 'dispute' && reasonInput.value.trim().length < 5) {
                    reasonInput.setCustomValidity('Please enter at least 5 characters.');
                    reasonInput.reportValidity();
                    return;
                }
                reasonInput.setCustomValidity('');

                if (!navigator.geolocation) {
                    window.alert('Location access is required to verify a hazard.');
                    return;
                }

                const submitButtons = verificationForm.querySelectorAll('button');
                submitButtons.forEach((button) => { button.disabled = true; });

                try {
                    const position = await new Promise((resolve, reject) => {
                        navigator.geolocation.getCurrentPosition(
                            resolve,
                            reject,
                            {
                                enableHighAccuracy: true,
                                timeout: 15000,
                                maximumAge: 0,
                            }
                        );
                    });

                    const accuracy = Number(position.coords.accuracy);

                    if (!Number.isFinite(accuracy) || accuracy <= 0 || accuracy > 500) {
                        throw new Error(
                            'Your GPS accuracy is too low. Move to an open area and try again.'
                        );
                    }

                    latitudeInput.value = String(position.coords.latitude);
                    longitudeInput.value = String(position.coords.longitude);
                    accuracyInput.value = String(accuracy);

                    const result = await fetch(verificationForm.action, {
                        method: 'POST',
                        body: new FormData(verificationForm),
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    const payload = await result.json().catch(() => ({}));

                    if (!result.ok || !payload.success) {
                        throw new Error(
                            payload.message ||
                            Object.values(payload.errors || {}).flat()[0] ||
                            'Your response could not be saved.'
                        );
                    }

                    hazard.confirmations_count = Number(payload.confirmations_count || 0);
                    hazard.disputes_count = Number(payload.disputes_count || 0);
                    hazard.my_response = payload.my_response;

                    verificationSummary.textContent =
                        `Community responses: ${hazard.confirmations_count} confirmed · ${hazard.disputes_count} disputed`;

                    const lockedNote = document.createElement('div');
                    lockedNote.className = 'sr-verification-note sr-verification-locked';
                    lockedNote.textContent = payload.my_response === 'confirm'
                        ? 'You confirmed this hazard. Your response is final.'
                        : 'You disputed this hazard. Your response is final.';

                    verificationForm.replaceWith(lockedNote);

                    // Refresh the marker data shortly after the immediate popup update.
                    window.setTimeout(() => {
                        if (!map._popup) {
                            loadApprovedHazards();
                        }
                    }, 800);

                } catch (error) {
                    let message = error.message || 'Unable to submit your response. Please try again.';

                    if (error.code === 1) {
                        message = 'Location permission was denied. Enable location access to verify this hazard.';
                    } else if (error.code === 2) {
                        message = 'Your current location could not be determined. Please try again outdoors.';
                    } else if (error.code === 3) {
                        message = 'Location request timed out. Please try again.';
                    }

                    window.alert(message);
                    submitButtons.forEach((button) => { button.disabled = false; });
                }
            });

            container.appendChild(verificationForm);
        } else if (hazard.authenticated && hazard.my_response) {
            const submittedNote = document.createElement('div');
            submittedNote.className = 'sr-verification-note sr-verification-locked';
            submittedNote.textContent = hazard.my_response === 'confirm'
                ? '✓ You have confirmed this hazard. Your response is final.'
                : '⚠ You have disputed this hazard. Your response is final.';
            container.appendChild(submittedNote);
        } else if (hazard.authenticated && hazard.is_owner) {
            const ownReportNote = document.createElement('small');
            ownReportNote.className = 'sr-verification-note';
            ownReportNote.textContent = 'You cannot verify your own report.';
            container.appendChild(ownReportNote);
        } else {
            const signInLink = document.createElement('a');
            signInLink.className = 'sr-verification-login';
            signInLink.href = '/login';
            signInLink.textContent = 'Sign in to verify this hazard';
            container.appendChild(signInLink);
        }

        if (!hazard.location_name?.trim()) {
            const key = `${latitude},${longitude}`;

            if (!hazardLocationCache.has(key)) {
                hazardLocationCache.set(
                    key,
                    getReadableLocation(latitude, longitude)
                );
            }

            hazardLocationCache.get(key).then((name) => {
                if (container.isConnected) {
                    location.textContent = name || coordinatesText;
                }
            });
        }

        return container;
    }

    // ==========================================
    // HAZARD CLUSTERS AND APPROVED HAZARDS
    // ==========================================

    const hazardMarkers = new MarkerClusterGroup({
        maxClusterRadius: 60,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true,
        removeOutsideVisibleBounds: true,
        animate: true,
        animateAddingMarkers: true,
        iconCreateFunction(cluster) {
            const count = cluster.getChildCount();
            const size = count >= 10 ? 'large' : count >= 5 ? 'medium' : 'small';

            return L.divIcon({
                html: `<div class="sr-hazard-cluster sr-cluster-${size}"><span>${count}</span></div>`,
                className: 'sr-hazard-cluster-wrapper',
                iconSize: L.point(48, 48),
            });
        },
    });

    map.addLayer(hazardMarkers);

    async function loadApprovedHazards() {
        try {
            const response = await fetch('/hazards/map-data', {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error(`Hazard map request failed: ${response.status}`);
            }

            const data = await response.json();

            if (!data.success || !Array.isArray(data.hazards)) {
                throw new Error('Invalid hazard map response.');
            }

            hazardMarkers.clearLayers();

            const markers = [];

            data.hazards.forEach((hazard) => {
                const lat = Number(hazard.latitude);
                const lon = Number(hazard.longitude);

                if (
                    !Number.isFinite(lat) ||
                    !Number.isFinite(lon) ||
                    !nepalBounds.contains([lat, lon])
                ) return;

                const marker = L.marker([lat, lon], {
                    icon: createHazardIcon(hazard.category),
                    title: categoryConfig[hazard.category]?.label || 'Road Hazard',
                });

                marker.bindPopup(() => createHazardPopup(hazard), {
                    maxWidth: 280,
                    minWidth: 180,
                });

                markers.push(marker);
            });

            hazardMarkers.addLayers(markers);

            if (hasRequestedLocation) {
                const matchingMarker = markers.find((marker) => {
                    const position = marker.getLatLng();

                    return (
                        Math.abs(position.lat - requestedLat) < 0.00001 &&
                        Math.abs(position.lng - requestedLng) < 0.00001
                    );
                });

                if (matchingMarker) {
                    map.setView(matchingMarker.getLatLng(), Math.max(initialZoom, 16));
                    matchingMarker.openPopup();
                }
            }
        } catch (error) {
            console.error('Could not load approved hazards:', error);
        }
    }

    loadApprovedHazards();

    // Keep community totals fresh for other visitors without interrupting an open popup.
    window.setInterval(() => {
        const popupIsOpen = map._popup && map.hasLayer(map._popup);

        if (document.visibilityState === 'visible' && !popupIsOpen) {
            loadApprovedHazards();
        }
    }, 30000);

    // ==========================================
    // MY LOCATION - BLUE GPS DOT
    // ==========================================

    let currentLocation = null;
    let currentLocationMarker = null;
    let currentAccuracyCircle = null;
    let destinationMarker = null;
    let routeLine = null;
    let routeRequestController = null;

    const currentLocationIcon = L.divIcon({
        className: 'sr-current-location-icon',
        html: `
            <div class="sr-current-location-dot">
                <span></span>
            </div>
        `,
        iconSize: [28, 28],
        iconAnchor: [14, 14],
    });

    const destinationIcon = L.divIcon({
        className: 'sr-destination-icon',
        html: `
            <div class="sr-destination-pin">
                <svg viewBox="0 0 24 24" width="23" height="23"
                    fill="none" stroke="#fff" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
            </div>
        `,
        iconSize: [38, 48],
        iconAnchor: [19, 46],
        popupAnchor: [0, -42],
    });

    function clearRoute() {
        if (routeRequestController) {
            routeRequestController.abort();
            routeRequestController = null;
        }

        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        updateRouteActionControl();
    }

    let destinationName = '';
    let routeActionButton = null;

    function updateRouteActionControl() {
        if (!routeActionButton) return;

        const hasDestination = Boolean(destinationMarker);
        routeActionButton.hidden = !hasDestination;

        if (routeLine) {
            routeActionButton.classList.add('is-remove-route');
            routeActionButton.title = 'Remove driving route';
            routeActionButton.setAttribute('aria-label', 'Remove driving route');
            routeActionButton.innerHTML = `
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                </svg>
            `;
        } else {
            routeActionButton.classList.remove('is-remove-route');
            routeActionButton.title = 'Get directions';
            routeActionButton.setAttribute('aria-label', 'Get directions');
            routeActionButton.innerHTML = `
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 3 12l9 9 9-9-9-9Z"/>
                    <path d="M8 14l3-3 2 2 3-3M13 10h3v3"/>
                </svg>
            `;
        }
    }

    function setDestination(lat, lon, name) {
        const point = [lat, lon];
        if (!nepalBounds.contains(point)) return;

        clearRoute();

        if (destinationMarker) {
            map.removeLayer(destinationMarker);
            destinationMarker = null;
        }

        destinationName = name || 'Selected destination';

        destinationMarker = L.marker(point, {
            icon: destinationIcon,
            title: destinationName,
            riseOnHover: true,
        }).addTo(map);

        // Informational popup is deliberately not opened automatically.
        const popupContent = document.createElement('div');
        popupContent.className = 'sr-map-location-popup';

        const heading = document.createElement('strong');
        heading.textContent = destinationName;
        popupContent.append(heading);

        destinationMarker.bindPopup(popupContent, {
            maxWidth: 280,
            closeButton: true,
            autoPan: true,
        });

        updateRouteActionControl();
    }

    // ==========================================
    // DRIVING ROUTE - OSRM
    // ==========================================

    async function getDrivingRoute(origin, destination, statusElement) {
        clearRoute();

        routeRequestController = new AbortController();

        if (statusElement) {
            statusElement.textContent = 'Finding the driving route...';
        }

        try {
            const coordinates =
                `${origin[1]},${origin[0]};${destination[1]},${destination[0]}`;

            const url =
                `https://router.project-osrm.org/route/v1/driving/${coordinates}` +
                '?overview=full&geometries=geojson&steps=true';

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: routeRequestController.signal,
            });

            if (!response.ok) throw new Error('Route service unavailable.');

            const data = await response.json();

            if (data.code !== 'Ok' || !data.routes?.length) {
                throw new Error('No driving route found for these locations.');
            }

            const route = data.routes[0];

            const routeCoordinates = route.geometry.coordinates.map(
                ([lon, lat]) => [lat, lon]
            );

            routeLine = L.polyline(routeCoordinates, {
                color: '#087FCE',
                weight: 6,
                opacity: 0.88,
                lineCap: 'round',
                lineJoin: 'round',
            }).addTo(map);

            updateRouteActionControl();

            const bounds = L.latLngBounds([
                origin,
                destination,
            ]);

            routeLine.getLatLngs().forEach((point) => bounds.extend(point));

            map.fitBounds(bounds, {
                paddingTopLeft: [35, 120],
                paddingBottomRight: [35, 100],
                maxZoom: 16,
                animate: true,
            });

            const distanceKm = (route.distance / 1000).toFixed(1);
            const durationMin = Math.max(1, Math.round(route.duration / 60));

            if (statusElement) {
                statusElement.textContent =
                    `Driving route: ${distanceKm} km · approximately ${durationMin} min`;
            }

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Driving route failed:', error);

            if (statusElement) {
                statusElement.textContent =
                    'Could not calculate a driving route. Please try again.';
            }
        }
    }

    // ==========================================
    // FLOATING DESTINATION / ROUTE ACTION
    // ==========================================

    const routeActionControl = L.control({ position: 'bottomleft' });

    routeActionControl.onAdd = function () {
        const wrapper = L.DomUtil.create('div', 'sr-route-action-control');
        const button = L.DomUtil.create(
            'button',
            'sr-route-action-button',
            wrapper
        );

        button.type = 'button';
        button.hidden = true;
        button.title = 'Get directions';
        button.setAttribute('aria-label', 'Get directions');

        L.DomEvent.disableClickPropagation(wrapper);
        L.DomEvent.disableScrollPropagation(wrapper);

        button.addEventListener('click', async () => {
            if (!destinationMarker) return;

            if (routeLine) {
                clearRoute();
                updateRouteActionControl();
                return;
            }

            if (!currentLocation) {
                button.disabled = true;
                button.title = 'Getting your current location...';

                if (!navigator.geolocation) {
                    button.disabled = false;
                    button.title = 'Location is unavailable';
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        currentLocation = [
                            position.coords.latitude,
                            position.coords.longitude,
                        ];

                        if (!nepalBounds.contains(currentLocation)) {
                            currentLocation = null;
                            button.disabled = false;
                            button.title = 'Current location is outside Nepal';
                            return;
                        }

                        if (currentLocationMarker) {
                            map.removeLayer(currentLocationMarker);
                        }

                        currentLocationMarker = L.marker(currentLocation, {
                            icon: currentLocationIcon,
                            zIndexOffset: 10000,
                            title: 'My current location',
                        }).addTo(map);

                        button.disabled = false;
                        getDrivingRoute(currentLocation, destinationMarker.getLatLng().toArray());
                    },
                    () => {
                        button.disabled = false;
                        button.title = 'Allow location access, then try directions again';
                    },
                    { enableHighAccuracy: true, timeout: 12000, maximumAge: 30000 }
                );

                return;
            }

            button.disabled = true;
            await getDrivingRoute(
                currentLocation,
                destinationMarker.getLatLng().toArray()
            );
            button.disabled = false;
            updateRouteActionControl();
        });

        routeActionButton = button;
        return wrapper;
    };

    routeActionControl.addTo(map);

    // ==========================================
    // GPS CONTROL
    // ==========================================

    const locationControl = L.control({ position: 'bottomright' });

    locationControl.onAdd = function () {
        const button = L.DomUtil.create(
            'button',
            'current-location-button'
        );

        button.type = 'button';
        button.title = 'Show my current location';
        button.setAttribute('aria-label', 'Show my current location');

        button.innerHTML = `
            <svg viewBox="0 0 24 24" width="24" height="24"
                fill="none" aria-hidden="true">
                <path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3M21 16v3a2 2 0 0 1-2 2h-3"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round"/>
                <circle cx="12" cy="12" r="5"
                    fill="#DBEAFE" stroke="#2563EB" stroke-width="1.5"/>
                <circle cx="12" cy="12" r="2.5" fill="#2563EB"/>
            </svg>
        `;

        L.DomEvent.disableClickPropagation(button);

        button.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            button.disabled = true;
            button.title = 'Finding your location...';

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    button.disabled = false;
                    button.title = 'Show my current location';

                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    const point = [lat, lon];

                    if (!nepalBounds.contains(point)) {
                        alert('Your current location is outside Nepal.');
                        return;
                    }

                    currentLocation = point;

                    if (currentLocationMarker) {
                        map.removeLayer(currentLocationMarker);
                    }

                    if (currentAccuracyCircle) {
                        map.removeLayer(currentAccuracyCircle);
                    }

                    currentLocationMarker = L.marker(point, {
                        icon: currentLocationIcon,
                        zIndexOffset: 10000,
                        title: 'My current location',
                    }).addTo(map);

                    currentAccuracyCircle = L.circle(point, {
                        radius: accuracy,
                        color: '#2563EB',
                        weight: 1.5,
                        fillColor: '#60A5FA',
                        fillOpacity: 0.12,
                    }).addTo(map);

                    map.flyTo(point, 17, {
                        animate: true,
                        duration: 1.2,
                    });

                    // Current location is shown as a blue dot only; never open a popup.
                    // Do not automatically calculate a route when GPS updates.

                },

                (error) => {
                    button.disabled = false;
                    button.title = 'Show my current location';

                    const messages = {
                        1: 'Location permission denied. Please allow location access.',
                        2: 'Your location is unavailable. Please try again.',
                        3: 'Location request timed out. Please try again.',
                    };

                    alert(
                        messages[error.code] ||
                        'Unable to get your current location.'
                    );
                },

                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0,
                }
            );
        });

        return button;
    };

    locationControl.addTo(map);

    // Map taps intentionally do nothing.
    // Destinations are created only when the user chooses a search result.

    // ==========================================
    // PLACE SEARCH - PHOTON / OPENSTREETMAP
    // ==========================================

    const searchInput = document.getElementById('map-search');

    if (searchInput) {
        const searchWrapper =
            searchInput.closest('.sr-map-search') ||
            searchInput.parentElement;

        const searchResults = document.createElement('div');
        searchResults.className = 'sr-map-search-results';
        searchResults.hidden = true;

        searchWrapper.appendChild(searchResults);

        let searchTimer = null;
        let searchController = null;
        let activeSearchIndex = -1;

        function closeSearchResults() {
            searchResults.hidden = true;
            activeSearchIndex = -1;
        }

        function displaySearchMessage(message) {
            searchResults.innerHTML = '';

            const item = document.createElement('div');
            item.className = 'sr-map-search-message';
            item.textContent = message;

            searchResults.appendChild(item);
            searchResults.hidden = false;
        }

        function selectSearchPlace(place) {
            const [lon, lat] = place.geometry.coordinates;

            if (!nepalBounds.contains([lat, lon])) return;

            const properties = place.properties || {};
            const name = properties.name || properties.street ||
                properties.city || properties.state || 'Selected destination';

            const address = [
                properties.street,
                properties.district,
                properties.city,
                properties.state,
            ].filter((part, index, array) =>
                part && array.indexOf(part) === index
            ).join(', ');

            const displayName = address || name;

            searchInput.value = displayName;
            closeSearchResults();

            map.flyTo([lat, lon], 16, {
                animate: true,
                duration: 1.1,
            });

            setDestination(lat, lon, displayName);
        }

        function renderSearchResults(features) {
            searchResults.innerHTML = '';
            activeSearchIndex = -1;

            if (!features.length) {
                displaySearchMessage('No matching places found in Nepal.');
                return;
            }

            features.forEach((place) => {
                const properties = place.properties || {};
                const countryCode = String(
                    properties.countrycode || properties.country_code || ''
                ).toLowerCase();

                const [lon, lat] = place.geometry.coordinates;

                if (
                    !nepalBounds.contains([lat, lon]) ||
                    (countryCode && countryCode !== 'np')
                ) return;

                const name = properties.name ||
                    properties.street ||
                    properties.city ||
                    'Unnamed place';

                const detail = [
                    properties.street,
                    properties.district,
                    properties.city,
                    properties.state,
                ].filter((part, index, array) =>
                    part && array.indexOf(part) === index
                ).join(', ');

                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'sr-map-search-result';

                const title = document.createElement('strong');
                title.textContent = name;

                const subtitle = document.createElement('small');
                subtitle.textContent = detail || 'Nepal';

                item.append(title, subtitle);

                item.addEventListener('click', () => {
                    selectSearchPlace(place);
                });

                searchResults.appendChild(item);
            });

            if (!searchResults.children.length) {
                displaySearchMessage('No matching places found in Nepal.');
                return;
            }

            searchResults.hidden = false;
        }

        async function performPlaceSearch(query) {
            if (searchController) searchController.abort();

            searchController = new AbortController();

            displaySearchMessage('Searching places in Nepal...');

            try {
                const params = new URLSearchParams({
                    q: `${query}, Nepal`,
                    lat: '27.7172',
                    lon: '85.3240',
                    limit: '8',
                    lang: 'en',
                });

                const response = await fetch(
                    `https://photon.komoot.io/api/?${params}`,
                    {
                        headers: { Accept: 'application/json' },
                        signal: searchController.signal,
                    }
                );

                if (!response.ok) throw new Error('Search service unavailable.');

                const data = await response.json();

                renderSearchResults(
                    (data.features || []).filter((feature) => {
                        const [lon, lat] = feature.geometry.coordinates;
                        const countryCode = String(
                            feature.properties?.countrycode || ''
                        ).toLowerCase();

                        return nepalBounds.contains([lat, lon]) &&
                            (!countryCode || countryCode === 'np');
                    })
                );
            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Place search failed:', error);

                displaySearchMessage(
                    'Search is temporarily unavailable. Please try again.'
                );
            }
        }

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim();

            if (!query) {
                closeSearchResults();
                clearRoute();
                if (destinationMarker) {
                    map.removeLayer(destinationMarker);
                    destinationMarker = null;
                }
                destinationName = '';
                updateRouteActionControl();
                return;
            }

            clearTimeout(searchTimer);

            if (query.length < 3) {
                closeSearchResults();
                return;
            }

            searchTimer = setTimeout(() => {
                performPlaceSearch(query);
            }, 450);
        });

        searchInput.addEventListener('keydown', (event) => {
            const items = Array.from(
                searchResults.querySelectorAll('.sr-map-search-result')
            );

            if (event.key === 'ArrowDown' && items.length) {
                event.preventDefault();
                activeSearchIndex =
                    (activeSearchIndex + 1) % items.length;
                items[activeSearchIndex].focus();
            }

            if (event.key === 'ArrowUp' && items.length) {
                event.preventDefault();
                activeSearchIndex =
                    (activeSearchIndex - 1 + items.length) % items.length;
                items[activeSearchIndex].focus();
            }

            if (event.key === 'Enter' && items.length) {
                event.preventDefault();

                if (activeSearchIndex >= 0) {
                    items[activeSearchIndex].click();
                } else {
                    items[0].click();
                }
            }

            if (event.key === 'Escape') {
                closeSearchResults();
                searchInput.blur();
            }
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim().length >= 3 &&
                searchResults.children.length) {
                searchResults.hidden = false;
            }
        });

        document.addEventListener('click', (event) => {
            if (!searchWrapper.contains(event.target)) {
                closeSearchResults();
            }
        });
    }

    window.safeRouteMap = map;
});

// ==========================================
// PASSWORD VISIBILITY
// ==========================================


document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-password-toggle]');

    if (!toggle) return;

    const passwordField = document.getElementById(
        toggle.dataset.passwordToggle
    );

    if (!passwordField) return;

    const isVisible = passwordField.type === 'text';

    passwordField.type = isVisible ? 'password' : 'text';

    toggle.setAttribute('aria-pressed', String(!isVisible));

    toggle.setAttribute(
        'aria-label',
        isVisible ? 'Show password' : 'Hide password'
    );
});

// ==========================================
// LIVE PASSWORD REQUIREMENT FEEDBACK
// ==========================================

document.addEventListener('input', (event) => {
    const passwordField = event.target;

    if (passwordField.id !== 'password') return;

    const feedback =
        document.getElementById('password-feedback') ||
        document.getElementById('password-requirements');

    if (!feedback) return;

    const password = passwordField.value;

    const checks = {
        length: password.length >= 8,

        uppercase:
            /[A-Z]/.test(password) &&
            /[a-z]/.test(password),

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

    feedback.hidden =
        password.length === 0 ||
        Object.values(checks).every(Boolean);
});

// ==========================================
// CAMERA AND GALLERY UPLOADS
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    const cameraInput = document.getElementById('camera-input');
    const galleryInput = document.getElementById('gallery-input');
    const mediaInput = document.getElementById('media-input');
    const mediaPreview = document.getElementById('media-preview');
    const mediaMessage = document.getElementById('media-message');

    if (
        !cameraInput ||
        !galleryInput ||
        !mediaInput ||
        !mediaPreview ||
        !mediaMessage
    ) {
        return;
    }

    const cameraLabel = document.querySelector(
        'label[for="camera-input"]'
    );

    const maxFiles = 5;
    const maxFileSize = 5 * 1024 * 1024;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    let selectedFiles = [];
    let previewUrls = [];
    let cameraStream = null;
    let currentFacingMode = 'environment';

    // Update media input and preview cards.
    function updateMediaInput() {
        const transfer = new DataTransfer();

        selectedFiles.forEach((file) => {
            transfer.items.add(file);
        });

        mediaInput.files = transfer.files;

        previewUrls.forEach((url) => {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];

        mediaPreview.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const url = URL.createObjectURL(file);

            previewUrls.push(url);

            const card = document.createElement('div');

            card.className =
                'overflow-hidden rounded-xl border border-[#E1EBE7] bg-white';

            const image = document.createElement('img');

            image.src = url;
            image.alt = 'Selected hazard evidence photo';

            image.className = 'h-32 w-full object-cover';

            const footer = document.createElement('div');

            footer.className =
                'flex items-center justify-between gap-2 p-2';

            const name = document.createElement('span');

            name.className =
                'min-w-0 truncate text-xs text-slate-600';

            name.textContent = file.name;

            // Icon-only photo removal button.
            const remove = document.createElement('button');

            remove.type = 'button';

            remove.className =
                'sr-media-remove shrink-0 rounded-lg p-2 text-red-600 hover:bg-red-50';

            remove.title = 'Remove photo';

            remove.setAttribute(
                'aria-label',
                `Remove ${file.name}`
            );

            remove.innerHTML = `
                <svg
                    viewBox="0 0 24 24"
                    width="19"
                    height="19"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M3 6h18"/>
                    <path d="M8 6V4h8v2"/>
                    <path d="m19 6-1 14H6L5 6"/>
                    <path d="M10 11v5M14 11v5"/>
                </svg>
            `;

            remove.addEventListener('click', () => {
                selectedFiles.splice(index, 1);
                updateMediaInput();
            });

            footer.append(name, remove);

            card.append(image, footer);

            mediaPreview.appendChild(card);
        });

        mediaMessage.textContent = selectedFiles.length
            ? `${selectedFiles.length} of ${maxFiles} photos selected.`
            : 'No photos selected.';

        mediaMessage.className = selectedFiles.length
            ? 'text-sm font-medium text-green-700'
            : 'text-sm text-slate-600';
    }

    // Add selected images.
    function addFiles(files) {
        let rejected = 0;

        Array.from(files).forEach((file) => {
            if (
                !allowedTypes.includes(file.type) ||
                file.size > maxFileSize ||
                selectedFiles.length >= maxFiles
            ) {
                rejected++;
                return;
            }

            selectedFiles.push(file);
        });

        updateMediaInput();

        if (rejected) {
            mediaMessage.textContent =
                `${rejected} file(s) were not added. Use JPEG, PNG or WebP images up to 5 MB each, with a maximum of 5 images.`;

            mediaMessage.className =
                'text-sm font-medium text-red-600';
        }
    }

    // Close camera and release its resources.
    function closeCameraModal() {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => {
                track.stop();
            });
        }

        cameraStream = null;

        document.getElementById('sr-camera-modal')?.remove();
    }

    // Start requested camera.
    async function startCameraStream(facingMode) {
        const videoConstraints = {
            width: { ideal: 1920 },
            height: { ideal: 1080 },
        };

        try {
            return await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    ...videoConstraints,
                    facingMode: { exact: facingMode },
                },
            });
        } catch (error) {
            if (
                error.name !== 'OverconstrainedError' &&
                error.name !== 'ConstraintNotSatisfiedError'
            ) {
                throw error;
            }

            return navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    ...videoConstraints,
                    facingMode: { ideal: facingMode },
                },
            });
        }
    }

    // Switch front/rear camera.
    async function switchCamera(overlay, video, switchButton) {
        const status = overlay.querySelector('.sr-camera-status');

        const previousFacingMode = currentFacingMode;

        const nextFacingMode =
            currentFacingMode === 'environment'
                ? 'user'
                : 'environment';

        switchButton.disabled = true;

        status.textContent = 'Switching camera...';

        const previousStream = cameraStream;

        if (previousStream) {
            previousStream.getTracks().forEach((track) => {
                track.stop();
            });
        }

        cameraStream = null;

        video.srcObject = null;

        try {
            const nextStream = await startCameraStream(nextFacingMode);

            cameraStream = nextStream;

            currentFacingMode = nextFacingMode;

            video.srcObject = nextStream;

            await video.play();

            status.textContent =
                currentFacingMode === 'environment'
                    ? 'Rear camera is active.'
                    : 'Front camera is active.';

        } catch (error) {
            console.warn('Could not switch camera:', error);

            try {
                const restoredStream =
                    await startCameraStream(previousFacingMode);

                cameraStream = restoredStream;

                currentFacingMode = previousFacingMode;

                video.srcObject = restoredStream;

                await video.play();

                status.textContent =
                    'Could not switch camera. Previous camera restored.';

            } catch (restoreError) {
                console.error(
                    'Could not restore camera:',
                    restoreError
                );

                status.textContent =
                    'Camera unavailable. Close and try opening it again.';
            }

        } finally {
            switchButton.disabled = false;
        }
    }

    // Open camera modal.
    async function openCamera() {
        if (
            !navigator.mediaDevices?.getUserMedia ||
            !window.isSecureContext
        ) {
            cameraInput.click();
            return;
        }

        currentFacingMode = 'environment';

        try {
            cameraStream = await startCameraStream(
                currentFacingMode
            );

        } catch (error) {
            console.warn(
                'Camera access unavailable; opening device camera picker.',
                error
            );

            cameraInput.click();

            return;
        }

        const overlay = document.createElement('div');

        overlay.id = 'sr-camera-modal';

        overlay.className = 'sr-camera-overlay';

        overlay.innerHTML = `
            <div
                class="sr-camera-dialog"
                role="dialog"
                aria-modal="true"
                aria-label="Take hazard photo"
            >

                <div class="sr-camera-heading">
                    <strong>Take a Photo</strong>

                    <button
                        type="button"
                        data-camera-close
                        aria-label="Close camera"
                        title="Close camera"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            width="22"
                            height="22"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        >
                            <path d="m18 6-12 12M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <video
                    class="sr-camera-video"
                    autoplay
                    playsinline
                    muted
                ></video>

                <p
                    class="sr-camera-status"
                    aria-live="polite"
                >
                    Rear camera is active.
                    Position the hazard inside the frame.
                </p>

                <div class="sr-camera-actions">

                    <button
                        type="button"
                        class="sr-camera-switch"
                        data-camera-switch
                        aria-label="Switch camera"
                        title="Switch front/rear camera"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            width="23"
                            height="23"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 7h-3l-2-3H9L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/>
                            <circle cx="12" cy="13" r="3"/>
                            <path d="M17 3h3v3M7 21H4v-3"/>
                        </svg>
                    </button>

                    <button
                        type="button"
                        class="sr-camera-capture"
                        aria-label="Capture photo"
                        title="Capture photo"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            width="26"
                            height="26"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M4 7h3l2-3h6l2 3h3a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/>
                            <circle cx="12" cy="13" r="4"/>
                        </svg>
                    </button>

                </div>
            </div>
        `;

        document.body.appendChild(overlay);

        const video = overlay.querySelector('video');

        const switchButton = overlay.querySelector(
            '[data-camera-switch]'
        );

        video.srcObject = cameraStream;

        try {
            await video.play();
        } catch (error) {
            console.warn(
                'Camera preview could not start.',
                error
            );
        }

        overlay.querySelectorAll('[data-camera-close]')
            .forEach((button) => {
                button.addEventListener(
                    'click',
                    closeCameraModal
                );
            });

        switchButton.addEventListener('click', () => {
            switchCamera(
                overlay,
                video,
                switchButton
            );
        });

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closeCameraModal();
            }
        });

        overlay.querySelector('.sr-camera-capture')
            .addEventListener('click', () => {
                if (!video.videoWidth || !video.videoHeight) {
                    overlay.querySelector(
                        '.sr-camera-status'
                    ).textContent =
                        'Camera is still starting. Please wait a moment.';

                    return;
                }

                if (selectedFiles.length >= maxFiles) {
                    overlay.querySelector(
                        '.sr-camera-status'
                    ).textContent =
                        'You can upload a maximum of 5 photos.';

                    return;
                }

                const canvas = document.createElement('canvas');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');

                if (!context) {
                    overlay.querySelector(
                        '.sr-camera-status'
                    ).textContent =
                        'Unable to capture the photo. Please try again.';

                    return;
                }

                context.drawImage(
                    video,
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );

                canvas.toBlob((blob) => {
                    if (!blob) {
                        overlay.querySelector(
                            '.sr-camera-status'
                        ).textContent =
                            'Could not capture this photo. Please try again.';

                        return;
                    }

                    const file = new File(
                        [blob],
                        `hazard-photo-${Date.now()}.jpg`,
                        {
                            type: 'image/jpeg',
                        }
                    );

                    addFiles([file]);

                    closeCameraModal();

                }, 'image/jpeg', 0.92);
            });
    }

    // Camera button.
    if (cameraLabel) {
        cameraLabel.addEventListener('click', (event) => {
            event.preventDefault();

            openCamera();
        });
    }

    // Native camera fallback.
    cameraInput.addEventListener('change', () => {
        addFiles(cameraInput.files);

        cameraInput.value = '';
    });

    // Gallery input.
    galleryInput.addEventListener('change', () => {
        addFiles(galleryInput.files);

        galleryInput.value = '';
    });

    // Cleanup.
    window.addEventListener('beforeunload', () => {
        previewUrls.forEach((url) => {
            URL.revokeObjectURL(url);
        });

        closeCameraModal();
    });
});