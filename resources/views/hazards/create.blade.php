
@extends('layouts.app')

@section('title', 'Report a Hazard | SafeRoute Nepal')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">

        {{-- Page heading --}}
        <div class="mb-8">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center text-sm font-medium text-[#006B5A] hover:underline mb-4">
                &larr; Back to Dashboard
            </a>

            <h1 class="text-3xl font-bold text-[#092B46]">
                Report a Hazard
            </h1>

            <p class="mt-2 text-gray-600">
                Help keep Nepal's roads safer by reporting hazards in your area.
            </p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-700">
                <p class="font-semibold mb-2">Please correct the following errors:</p>

                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Hazard report form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

            <form action="{{ route('hazards.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- Hazard category --}}
                <div class="mb-6">
                    <label for="category" class="block text-sm font-semibold text-[#092B46] mb-2">
                        Hazard Category <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-700 focus:border-[#006B5A] focus:ring-[#006B5A]"
                    >
                        <option value="">Select a hazard category</option>
                        <option value="road_damage" @selected(old('category') === 'road_damage')>Road Damage</option>
                        <option value="landslide" @selected(old('category') === 'landslide')>Landslide</option>
                        <option value="flooding" @selected(old('category') === 'flooding')>Flooding</option>
                        <option value="road_blockage" @selected(old('category') === 'road_blockage')>Road Blockage</option>
                        <option value="accident" @selected(old('category') === 'accident')>Accident</option>
                        <option value="other" @selected(old('category') === 'other')>Other</option>
                    </select>
                </div>

                {{-- Hazard description --}}
                <div class="mb-6">
                    <label for="description" class="block text-sm font-semibold text-[#092B46] mb-2">
                        Hazard Description <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                        minlength="10"
                        maxlength="2000"
                        placeholder="Describe the hazard, its severity, and any details that may help other road users..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-700 focus:border-[#006B5A] focus:ring-[#006B5A]"
                    >{{ old('description') }}</textarea>

                    <p class="mt-2 text-xs text-gray-500">
                        Provide at least 10 characters and no more than 2000 characters.
                    </p>
                </div>

                {{-- Hazard location --}}
                <div class="mb-8">
                    <h2 class="text-sm font-semibold text-[#092B46] mb-2">
                        Hazard Location
                        <span class="text-gray-500 font-normal">(Optional)</span>
                    </h2>

                    <p class="text-sm text-gray-500 mb-4">
                        Enter a location name manually or capture your current GPS location.
                        GPS readings must achieve an estimated accuracy of 50 metres or better.
                    </p>

                    {{-- Manual location name --}}
                    <div class="mb-4">
                        <label for="location_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Location Name
                        </label>

                        <input
                            type="text"
                            id="location_name"
                            name="location_name"
                            maxlength="255"
                            value="{{ old('location_name') }}"
                            placeholder="Example: Near Pashupati HR, Kathmandu"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#006B5A] focus:ring-[#006B5A]"
                        >

                        @error('location_name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Location buttons --}}
                    <div class="flex flex-wrap gap-3 mb-3">
                        <button
                            type="button"
                            id="get-location"
                            class="inline-flex items-center bg-[#006B5A] hover:bg-[#005447] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-2 px-4 rounded-lg transition"
                        >
                            Use My Current Location
                        </button>

                        <button
                            type="button"
                            id="remove-location"
                            class="inline-flex items-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-2 px-4 rounded-lg transition"
                        >
                            Remove Location
                        </button>
                    </div>

                    <p
                        id="location-message"
                        class="text-sm mb-4"
                        role="status"
                        aria-live="polite"
                    ></p>

                    {{-- Latitude and longitude --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">
                                Latitude
                            </label>

                            <input
                                type="number"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude') }}"
                                step="any"
                                min="-90"
                                max="90"
                                placeholder="e.g. 27.7172"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#006B5A] focus:ring-[#006B5A]"
                            >

                            @error('latitude')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">
                                Longitude
                            </label>

                            <input
                                type="number"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude') }}"
                                step="any"
                                min="-180"
                                max="180"
                                placeholder="e.g. 85.3240"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#006B5A] focus:ring-[#006B5A]"
                            >

                            @error('longitude')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Hazard evidence images --}}
                <div class="mb-8">
                    <h2 class="text-sm font-semibold text-[#092B46] mb-2">
                        Hazard Evidence Photos
                        <span class="text-gray-500 font-normal">(Optional)</span>
                    </h2>

                    <p class="text-sm text-gray-500 mb-4">
                        Take photos of the hazard using your camera or select existing images
                        from your device. You can upload up to 5 images, with a maximum size
                        of 5 MB each.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        {{-- Camera capture --}}
                        <label
                            for="camera-input"
                            class="cursor-pointer flex items-center justify-center gap-2 border-2 border-dashed border-[#006B5A] rounded-lg p-4 text-[#006B5A] font-semibold hover:bg-green-50 transition"
                        >
                            <span>📷</span>
                            <span>Take a Photo</span>
                        </label>

                        <input
                            type="file"
                            id="camera-input"
                            accept="image/jpeg,image/png,image/webp"
                            capture="environment"
                            class="hidden"
                        >

                        {{-- Gallery selection --}}
                        <label
                            for="gallery-input"
                            class="cursor-pointer flex items-center justify-center gap-2 border-2 border-dashed border-gray-300 rounded-lg p-4 text-gray-700 font-semibold hover:bg-gray-50 transition"
                        >
                            <span>🖼️</span>
                            <span>Choose from Gallery</span>
                        </label>

                        <input
                            type="file"
                            id="gallery-input"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="hidden"
                        >

                    </div>

                    {{-- Actual upload input --}}
                    <input
                        type="file"
                        id="media-input"
                        name="media[]"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="hidden"
                    >

                    <p
                        id="media-message"
                        class="text-sm mt-3"
                        role="status"
                        aria-live="polite"
                    >
                        No photos selected.
                    </p>

                    {{-- Image previews --}}
                    <div
                        id="media-preview"
                        class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-4"
                    ></div>
                </div>

                {{-- Submit and cancel --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button
                        type="submit"
                        class="flex-1 bg-[#006B5A] hover:bg-[#005447] text-white font-semibold py-3 px-6 rounded-lg transition"
                    >
                        Submit Hazard Report
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 px-6 rounded-lg transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Your report will initially be marked as pending verification.
        </p>

    </div>
</div>
@endsection

{{-- Location capture and media upload --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ------------------------------------
    // Location capture and reverse geocoding
    // ------------------------------------

    const locationName = document.getElementById('location_name');
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const getLocationButton = document.getElementById('get-location');
    const removeLocationButton = document.getElementById('remove-location');
    const locationMessage = document.getElementById('location-message');

    const reverseGeocodeUrl = @json(route('hazards.reverse-geocode'));

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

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

            if (!locationName.value.trim()) {
                locationName.value = data.location_name;
            }

            locationMessage.textContent =
                'GPS accuracy: approximately 50 metres or better. Location name identified. You can edit it manually.';

            locationMessage.className = 'text-sm mb-4 text-green-600';

        } catch (error) {

            locationMessage.textContent =
                'GPS coordinates were captured accurately, but the location name could not be identified. Please enter it manually.';

            locationMessage.className = 'text-sm mb-4 text-amber-600';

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
            'GPS accuracy: ±' + Math.round(accuracy) +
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

        locationMessage.className = 'text-sm mb-4 text-red-600';
    }

    getLocationButton.addEventListener('click', function () {

        if (!navigator.geolocation) {

            locationMessage.textContent =
                'Your browser does not support location detection. Please enter the location manually.';

            locationMessage.className = 'text-sm mb-4 text-red-600';

            return;
        }

        stopLocationTracking();

        bestPosition = null;

        getLocationButton.disabled = true;

        locationMessage.textContent =
            'Improving GPS accuracy. Please wait and keep this page open...';

        locationMessage.className = 'text-sm mb-4 text-gray-600';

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
                locationMessage.className = 'text-sm mb-4 text-red-600';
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

        locationMessage.className = 'text-sm mb-4 text-gray-600';
    });


    // ------------------------------------
    // Hazard evidence image uploads
    // ------------------------------------

    const cameraInput = document.getElementById('camera-input');
    const galleryInput = document.getElementById('gallery-input');
    const mediaInput = document.getElementById('media-input');
    const mediaPreview = document.getElementById('media-preview');
    const mediaMessage = document.getElementById('media-message');
    const reportForm = mediaInput.closest('form');

    const maxFiles = 5;
    const maxFileSize = 5 * 1024 * 1024;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    let selectedFiles = [];
    let previewUrls = [];

    function updateMediaInput() {

        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        mediaInput.files = dataTransfer.files;

        mediaPreview.innerHTML = '';

        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];

        selectedFiles.forEach(function (file, index) {

            const imageUrl = URL.createObjectURL(file);

            previewUrls.push(imageUrl);

            const previewContainer = document.createElement('div');

            previewContainer.className =
                'relative rounded-lg overflow-hidden border border-gray-200';

            const image = document.createElement('img');

            image.src = imageUrl;
            image.alt = 'Selected hazard evidence photo';
            image.className = 'w-full h-32 object-cover';

            const removeButton = document.createElement('button');

            removeButton.type = 'button';
            removeButton.textContent = 'Remove';

            removeButton.className =
                'w-full text-sm text-red-600 font-semibold py-2 bg-white hover:bg-red-50';

            removeButton.addEventListener('click', function () {

                selectedFiles.splice(index, 1);

                updateMediaInput();
            });

            previewContainer.appendChild(image);
            previewContainer.appendChild(removeButton);

            mediaPreview.appendChild(previewContainer);
        });

        if (selectedFiles.length === 0) {

            mediaMessage.textContent = 'No photos selected.';

            mediaMessage.className = 'text-sm mt-3 text-gray-500';

        } else {

            mediaMessage.textContent =
                selectedFiles.length + ' of ' + maxFiles + ' photos selected.';

            mediaMessage.className = 'text-sm mt-3 text-green-700';
        }
    }

    function addFiles(files) {

        let rejectedCount = 0;

        Array.from(files).forEach(function (file) {

            if (!allowedTypes.includes(file.type)) {
                rejectedCount++;
                return;
            }

            if (file.size > maxFileSize) {
                rejectedCount++;
                return;
            }

            if (selectedFiles.length >= maxFiles) {
                rejectedCount++;
                return;
            }

            selectedFiles.push(file);
        });

        updateMediaInput();

        if (rejectedCount > 0) {

            mediaMessage.textContent =
                rejectedCount +
                ' file(s) were not added. Check the image format, 5 MB size limit and maximum of 5 images.';

            mediaMessage.className = 'text-sm mt-3 text-red-600';
        }
    }

    cameraInput.addEventListener('change', function () {

        addFiles(cameraInput.files);

        cameraInput.value = '';
    });

    galleryInput.addEventListener('change', function () {

        addFiles(galleryInput.files);

        galleryInput.value = '';
    });

    reportForm.addEventListener('submit', function (event) {

        if (selectedFiles.length > maxFiles) {

            event.preventDefault();

            mediaMessage.textContent =
                'You can upload a maximum of 5 images.';

            mediaMessage.className = 'text-sm mt-3 text-red-600';
        }
    });

    window.addEventListener('beforeunload', function () {

        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });
    });

});
</script>
@endpush
