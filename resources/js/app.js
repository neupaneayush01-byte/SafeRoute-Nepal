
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

// Public road map and current-location control.
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('saferoute-map');
    if (!mapElement) return;

    const map = L.map(mapElement).setView([27.7172, 85.3240], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const MAX_ACCURACY_METRES = 50;
    const MAX_WAIT_TIME = 30000;

    let currentLocationMarker = null;
    let currentAccuracyCircle = null;
    let locationWatchId = null;
    let locationTimeout = null;
    let bestPosition = null;

    const locationControl = L.control({ position: 'topright' });

    locationControl.onAdd = function () {
        const button = L.DomUtil.create('button', 'current-location-button');

        button.type = 'button';
        button.title = 'Show my current location';
        button.setAttribute('aria-label', 'Show my current location');

        button.innerHTML = `
            <svg viewBox="0 0 24 24" width="22" height="22"
                fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="12" cy="12" r="8"/>
                <circle cx="12" cy="12" r="3"/>
                <path d="M12 2v2M12 20v2M2 12h2M20 12h2"/>
            </svg>`;

        L.DomEvent.disableClickPropagation(button);

        function stopTracking() {
            if (locationWatchId !== null) {
                navigator.geolocation.clearWatch(locationWatchId);
            }

            if (locationTimeout !== null) {
                clearTimeout(locationTimeout);
            }

            locationWatchId = null;
            locationTimeout = null;
            button.disabled = false;
            button.title = 'Show my current location';
        }

        async function getReadableLocation(lat, lon) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) return null;

            try {
                const response = await fetch('/hazards/reverse-geocode', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        latitude: lat,
                        longitude: lon,
                    }),
                });

                const data = await response.json();

                if (
                    !response.ok ||
                    !data.success ||
                    !data.location_name
                ) {
                    return null;
                }

                return data.location_name;
            } catch (error) {
                console.error('Location name lookup failed:', error);
                return null;
            }
        }

        async function displayCurrentLocation(position) {
            stopTracking();

            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            const accuracy = position.coords.accuracy;
            const coordinates = [lat, lon];

            map.setView(coordinates, 17);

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

            const popup = document.createElement('div');
            popup.className = 'sr-map-location-popup';

            const title = document.createElement('strong');
            title.textContent = 'Finding your location name...';

            const detail = document.createElement('small');
            detail.textContent =
                'GPS accuracy: ±' + Math.round(accuracy) + ' metres';

            popup.append(title, detail);

            currentLocationMarker.bindPopup(popup, {
                maxWidth: 250,
                minWidth: 0,
                autoPan: true,
                closeButton: true,
            }).openPopup();

            const locationName = await getReadableLocation(lat, lon);

            title.textContent = locationName || 'Your current location';

            if (!locationName) {
                const note = document.createElement('small');
                note.textContent = 'Location name unavailable.';
                popup.appendChild(note);
            }

            currentLocationMarker.setPopupContent(popup);
        }

        function finishTracking() {
            stopTracking();

            if (
                bestPosition &&
                bestPosition.coords.accuracy <= MAX_ACCURACY_METRES
            ) {
                displayCurrentLocation(bestPosition);
            } else {
                alert(
                    'Could not get a GPS reading within 50 metres. ' +
                    'Please try again outdoors with location access enabled.'
                );
            }
        }

        button.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            stopTracking();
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
                    stopTracking();

                    const messages = {
                        1: 'Location permission was denied. Please allow location access and try again.',
                        2: 'Your current location is unavailable. Please try again.',
                        3: 'The GPS request timed out. Please try again.',
                    };

                    alert(
                        messages[error.code] ||
                        'Unable to get your current location.'
                    );
                },
                {
                    enableHighAccuracy: true,
                    timeout: MAX_WAIT_TIME,
                    maximumAge: 0,
                }
            );

            locationTimeout = setTimeout(
                finishTracking,
                MAX_WAIT_TIME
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

// Live password requirement feedback.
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

// Camera capture and gallery uploads.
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

    function updateMediaInput() {
        const transfer = new DataTransfer();

        selectedFiles.forEach((file) => {
            transfer.items.add(file);
        });

        mediaInput.files = transfer.files;

        previewUrls.forEach((url) => URL.revokeObjectURL(url));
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
            name.className = 'min-w-0 truncate text-xs text-slate-600';
            name.textContent = file.name;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = 'Remove';
            remove.className =
                'shrink-0 text-xs font-semibold text-red-600';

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

    function closeCameraModal() {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => track.stop());
        }

        cameraStream = null;
        document.getElementById('sr-camera-modal')?.remove();
    }

    async function openCamera() {
        if (
            !navigator.mediaDevices?.getUserMedia ||
            !window.isSecureContext
        ) {
            cameraInput.click();
            return;
        }

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    facingMode: { ideal: 'environment' },
                    width: { ideal: 1920 },
                    height: { ideal: 1080 },
                },
            });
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
            <div class="sr-camera-dialog"
                role="dialog"
                aria-modal="true"
                aria-label="Take hazard photo">

                <div class="sr-camera-heading">
                    <strong>Take a Photo</strong>
                    <button type="button"
                        data-camera-close
                        aria-label="Close camera">✕</button>
                </div>

                <video class="sr-camera-video"
                    autoplay playsinline muted></video>

                <p class="sr-camera-status" aria-live="polite">
                    Position the hazard inside the frame.
                </p>

                <div class="sr-camera-actions">
                    <button type="button"
                        class="sr-camera-cancel"
                        data-camera-close>Cancel</button>

                    <button type="button"
                        class="sr-camera-capture">Capture Photo</button>
                </div>
            </div>`;

        document.body.appendChild(overlay);

        const video = overlay.querySelector('video');
        video.srcObject = cameraStream;

        try {
            await video.play();
        } catch (error) {
            console.warn('Camera preview could not start.', error);
        }

        overlay.querySelectorAll('[data-camera-close]').forEach(
            (button) => {
                button.addEventListener('click', closeCameraModal);
            }
        );

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closeCameraModal();
            }
        });

        overlay.querySelector('.sr-camera-capture')
            .addEventListener('click', () => {
                if (!video.videoWidth || !video.videoHeight) {
                    overlay.querySelector('.sr-camera-status').textContent =
                        'Camera is still starting. Please wait a moment.';
                    return;
                }

                if (selectedFiles.length >= maxFiles) {
                    overlay.querySelector('.sr-camera-status').textContent =
                        'You can upload a maximum of 5 photos.';
                    return;
                }

                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');

                if (!context) {
                    overlay.querySelector('.sr-camera-status').textContent =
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
                        overlay.querySelector('.sr-camera-status').textContent =
                            'Could not capture this photo. Please try again.';
                        return;
                    }

                    const file = new File(
                        [blob],
                        `hazard-photo-${Date.now()}.jpg`,
                        { type: 'image/jpeg' }
                    );

                    addFiles([file]);
                    closeCameraModal();
                }, 'image/jpeg', 0.92);
            });
    }

    if (cameraLabel) {
        cameraLabel.addEventListener('click', (event) => {
            event.preventDefault();
            openCamera();
        });
    }

    cameraInput.addEventListener('change', () => {
        addFiles(cameraInput.files);
        cameraInput.value = '';
    });

    galleryInput.addEventListener('change', () => {
        addFiles(galleryInput.files);
        galleryInput.value = '';
    });

    window.addEventListener('beforeunload', () => {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        closeCameraModal();
    });
});
