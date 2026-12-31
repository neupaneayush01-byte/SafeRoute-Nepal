@extends('layouts.app')

@section('title', 'Report a Hazard | SafeRoute Nepal')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="mb-4">
                <a href="{{ route('dashboard') }}" class="text-decoration-none">
                    &larr; Back to Dashboard
                </a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h2 class="mb-2" style="color: #092B46;">
                        Report a Hazard
                    </h2>

                    <p class="text-muted mb-4">
                        Help make journeys safer by reporting road hazards
                        and dangerous conditions.
                    </p>

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            Please check the form and correct the highlighted errors.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('hazards.store') }}">
                        @csrf

                        {{-- Hazard Category --}}
                        <div class="mb-4">
                            <label for="category" class="form-label fw-semibold">
                                Hazard Category
                                <span class="text-danger">*</span>
                            </label>

                            <select id="category" name="category" class="form-select" required>
                                <option value="">Select a hazard category</option>

                                @foreach ([
                                    'road_damage' => 'Road Damage',
                                    'landslide' => 'Landslide',
                                    'flooding' => 'Flooding',
                                    'road_blockage' => 'Road Blockage',
                                    'accident' => 'Accident',
                                    'other' => 'Other',
                                ] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('category') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Hazard Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description
                                <span class="text-danger">*</span>
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                rows="5"
                                minlength="10"
                                maxlength="2000"
                                required
                                placeholder="Describe the hazard, its condition and any important details..."
                            >{{ old('description') }}</textarea>

                            <small class="text-muted">
                                Minimum 10 characters and maximum 2000 characters.
                            </small>

                            @error('description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Hazard Location --}}
                        <div class="mb-4">
                            <label for="location_name" class="form-label fw-semibold">
                                Hazard Location
                                <span class="text-muted fw-normal">(Optional)</span>
                            </label>

                            <p class="text-muted small">
                                Enter a location name manually or capture your GPS
                                location. GPS readings must report an estimated
                                accuracy of 50 metres or better.
                            </p>

                            <input
                                type="text"
                                id="location_name"
                                name="location_name"
                                class="form-control"
                                maxlength="255"
                                value="{{ old('location_name') }}"
                                placeholder="Example: Near Pashupati HR, Kathmandu"
                            >

                            @error('location_name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button
                                    type="button"
                                    id="get-location"
                                    class="btn btn-success"
                                    style="background-color: #006B5A; border-color: #006B5A;"
                                >
                                    Use My Current Location
                                </button>

                                <button
                                    type="button"
                                    id="remove-location"
                                    class="btn btn-outline-secondary"
                                >
                                    Remove Location
                                </button>
                            </div>

                            <p
                                id="location-message"
                                class="small mt-2 mb-2"
                                aria-live="polite"
                            ></p>

                            {{-- Latitude --}}
                            <div class="mt-3">
                                <label for="latitude" class="form-label">
                                    Latitude
                                </label>

                                <input
                                    type="number"
                                    id="latitude"
                                    name="latitude"
                                    class="form-control"
                                    step="any"
                                    min="-90"
                                    max="90"
                                    value="{{ old('latitude') }}"
                                    placeholder="GPS latitude"
                                >

                                @error('latitude')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Longitude --}}
                            <div class="mt-3">
                                <label for="longitude" class="form-label">
                                    Longitude
                                </label>

                                <input
                                    type="number"
                                    id="longitude"
                                    name="longitude"
                                    class="form-control"
                                    step="any"
                                    min="-180"
                                    max="180"
                                    value="{{ old('longitude') }}"
                                    placeholder="GPS longitude"
                                >

                                @error('longitude')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="d-flex flex-wrap gap-2">
                            <button
                                type="submit"
                                class="btn btn-success px-4"
                                style="background-color: #006B5A; border-color: #006B5A;"
                            >
                                Submit Hazard Report
                            </button>

                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                SafeRoute Nepal — Safer journeys, brighter tomorrows.
            </p>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const locationName = document.getElementById('location_name');
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const getLocationButton = document.getElementById('get-location');
    const removeLocationButton = document.getElementById('remove-location');
    const locationMessage = document.getElementById('location-message');

    const reverseGeocodeUrl = @json(route('hazards.reverse-geocode'));
    const csrfToken = @json(csrf_token());

    const MAX_ACCURACY_METRES = 50;
    const MAX_WAIT_TIME = 30000;

    let locationWatchId = null;
    let locationTimeout = null;
    let bestPosition = null;

    function stopLocationTracking() {
        if (locationWatchId !== null) {
            navigator.geolocation.clearWatch(locationWatchId);
            locationWatchId = null;
        }

        if (locationTimeout !== null) {
            clearTimeout(locationTimeout);
            locationTimeout = null;
        }

        getLocationButton.disabled = false;
    }

    async function findLocationName(lat, lon) {
        locationMessage.textContent =
            'GPS captured successfully. Finding the readable location name...';

        try {
            const response = await fetch(reverseGeocodeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    latitude: lat,
                    longitude: lon
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Location lookup failed.');
            }

            // Only fill the name automatically if the user has not
            // already entered their own location name.
            if (!locationName.value.trim()) {
                locationName.value = data.location_name;
            }

            locationMessage.textContent =
                'GPS accuracy: within approximately 50 metres. Location name identified. You can edit it manually.';

        } catch (error) {
            locationMessage.textContent =
                'GPS coordinates were captured accurately, but the location name could not be identified. Please enter it manually.';

            console.error('Reverse geocoding error:', error);
        }
    }

    function acceptPosition(position) {
        stopLocationTracking();

        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        const accuracy = position.coords.accuracy;

        latitude.value = lat;
        longitude.value = lon;

        locationMessage.textContent =
            'GPS accuracy: approximately ' + Math.round(accuracy) +
            ' metres. Looking up the location name...';

        findLocationName(lat, lon);
    }

    function finishTracking() {
        stopLocationTracking();

        if (bestPosition && bestPosition.coords.accuracy <= MAX_ACCURACY_METRES) {
            acceptPosition(bestPosition);
            return;
        }

        locationMessage.textContent =
            'Could not achieve GPS accuracy within 50 metres. Try again outdoors or enter the location manually. No new coordinates were saved.';
    }

    getLocationButton.addEventListener('click', function () {
        if (!navigator.geolocation) {
            locationMessage.textContent =
                'Your browser does not support location detection. Please enter the location manually.';
            return;
        }

        stopLocationTracking();
        bestPosition = null;

        getLocationButton.disabled = true;

        locationMessage.textContent =
            'Improving GPS accuracy. Please wait and keep this page open...';

        locationWatchId = navigator.geolocation.watchPosition(
            function (position) {
                if (
                    !bestPosition ||
                    position.coords.accuracy < bestPosition.coords.accuracy
                ) {
                    bestPosition = position;
                }

                const accuracy = position.coords.accuracy;

                locationMessage.textContent =
                    'Current estimated GPS accuracy: ±' +
                    Math.round(accuracy) + ' metres. Target: 50 metres or better.';

                if (accuracy <= MAX_ACCURACY_METRES) {
                    acceptPosition(position);
                }
            },

            function (error) {
                stopLocationTracking();

                let message =
                    'Unable to get your location. Please enter it manually.';

                if (error.code === error.PERMISSION_DENIED) {
                    message =
                        'Location permission was denied. Allow location access or enter your location manually.';
                } else if (error.code === error.POSITION_UNAVAILABLE) {
                    message =
                        'Your current location is unavailable. Please try again or enter it manually.';
                } else if (error.code === error.TIMEOUT) {
                    message =
                        'The GPS request timed out. Please try again or enter it manually.';
                }

                locationMessage.textContent = message;
            },

            {
                enableHighAccuracy: true,
                timeout: MAX_WAIT_TIME,
                maximumAge: 0
            }
        );

        locationTimeout = setTimeout(finishTracking, MAX_WAIT_TIME);
    });

    removeLocationButton.addEventListener('click', function () {
        stopLocationTracking();

        bestPosition = null;

        locationName.value = '';
        latitude.value = '';
        longitude.value = '';

        locationMessage.textContent =
            'Location details cleared. You can still submit your hazard report.';
    });
});
</script>
@endpush
