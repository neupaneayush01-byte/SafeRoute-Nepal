@extends('layouts.app')

@section('title', 'Report a Hazard | SafeRoute Nepal')

@section('content')
<div class="min-h-screen bg-[#F7FAF9] px-4 py-6 sm:px-6 sm:py-10">
    <div class="mx-auto max-w-3xl">

        <a href="{{ route('dashboard') }}"
           class="mb-6 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[#006B5A] transition hover:text-[#005447]">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
                <path d="M9 12h12"/>
            </svg>
            Back to Dashboard
        </a>

        <div class="mb-7 sm:mb-9">
            <span class="text-xs font-bold uppercase tracking-wider text-[#078F83]">
                Community Road Safety
            </span>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#092B46] sm:text-4xl">
                Report a Hazard
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">
                Help keep Nepal's roads safer by reporting hazards in your area. Your report can help other travellers make safer decisions.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 flex gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700" role="alert">
                <p class="mb-2 font-semibold">Please correct the following errors:</p>
                <ul class="list-inside list-disc space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-[#E1EBE7] bg-white shadow-sm">

            <div class="border-b border-[#E1EBE7] px-5 py-5 sm:px-8">
                <h2 class="text-lg font-bold text-[#092B46]">
                    Hazard Information
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Fields marked with <span class="font-semibold text-red-500">*</span> are required.
                </p>
            </div>

            <form action="{{ route('hazards.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-7 p-5 sm:p-8">
                @csrf

                <div>
                    <label for="category" class="mb-2 block text-sm font-semibold text-[#092B46]">
                        Hazard Category <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="category"
                        name="category"
                        required
                        class="sr-control min-h-12 px-4 py-3 text-sm sm:text-base"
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

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-[#092B46]">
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
                        class="sr-control min-h-36 resize-y px-4 py-3 text-sm leading-6 sm:text-base"
                    >{{ old('description') }}</textarea>

                    <div class="mt-2 flex items-center justify-between gap-2">
                        <p class="text-xs leading-5 text-slate-500">
                            Minimum 10 and maximum 2,000 characters.
                        </p>
                        <span id="description-count" class="shrink-0 text-xs text-slate-500" aria-live="polite">
                            {{ strlen(old('description', '')) }}/2000
                        </span>
                    </div>
                </div>

                <div>
                    <div class="mb-3">
                        <h2 class="text-sm font-semibold text-[#092B46]">
                            Hazard Location
                            <span class="font-normal text-slate-500">(Optional)</span>
                        </h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            Enter the location name manually or capture your current GPS location. If location detection fails, you can still provide the location yourself.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label for="location_name" class="mb-2 block text-sm font-medium text-[#092B46]">
                            Location Name
                        </label>

                        <input
                            type="text"
                            id="location_name"
                            name="location_name"
                            maxlength="255"
                            value="{{ old('location_name') }}"
                            placeholder="Example: Near Pashupati, Kathmandu"
                            class="sr-control min-h-12 px-4 py-3 text-sm sm:text-base"
                        >

                        @error('location_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="button"
                            id="get-location"
                            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#006B5A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#005447] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                        >
                            <svg id="location-icon" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <span id="location-button-text">Use My Current Location</span>
                        </button>

                        <button
                            type="button"
                            id="remove-location"
                            class="inline-flex min-h-12 w-full items-center justify-center rounded-xl border border-[#D5E1DC] px-5 py-3 text-sm font-semibold text-[#092B46] transition hover:bg-[#F7FAF9] sm:w-auto"
                        >
                            Remove Location
                        </button>
                    </div>

                    <p
                        id="location-message"
                        class="mt-3 text-sm leading-5"
                        role="status"
                        aria-live="polite"
                    ></p>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="latitude" class="mb-2 block text-sm font-medium text-[#092B46]">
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
                                class="sr-control min-h-12 px-4 py-3 text-sm sm:text-base"
                            >
                            @error('latitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="longitude" class="mb-2 block text-sm font-medium text-[#092B46]">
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
                                class="sr-control min-h-12 px-4 py-3 text-sm sm:text-base"
                            >
                            @error('longitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <div class="mb-4">
                        <h2 class="text-sm font-semibold text-[#092B46]">
                            Hazard Evidence Photos
                            <span class="font-normal text-slate-500">(Optional)</span>
                        </h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            Add photos to help others understand the reported hazard. You can select up to 5 JPEG, PNG or WebP images, with a maximum size of 5 MB each.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label
                            for="camera-input"
                            class="flex min-h-24 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#078F83] bg-[#F0FAF7] px-4 py-4 text-center text-sm font-semibold text-[#006B5A] transition hover:bg-[#E7F5F1]"
                        >
                            <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 4h-4L8 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-4z"/>
                                <circle cx="12" cy="13" r="3.5"/>
                            </svg>
                            Take a Photo
                            <span class="text-xs font-normal text-slate-500">Open your camera</span>
                        </label>

                        <input
                            type="file"
                            id="camera-input"
                            accept="image/jpeg,image/png,image/webp"
                            capture="environment"
                            class="hidden"
                        >

                        <label
                            for="gallery-input"
                            class="flex min-h-24 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#D5E1DC] bg-white px-4 py-4 text-center text-sm font-semibold text-[#092B46] transition hover:border-[#078F83] hover:bg-[#F7FAF9]"
                        >
                            <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                            Choose from Gallery
                            <span class="text-xs font-normal text-slate-500">Select existing images</span>
                        </label>

                        <input
                            type="file"
                            id="gallery-input"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="hidden"
                        >
                    </div>

                    <input
                        type="file"
                        id="media-input"
                        name="media[]"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="hidden"
                    >

                    <div class="mt-4 rounded-xl bg-[#F7FAF9] p-3">
                        <p
                            id="media-message"
                            class="text-sm text-slate-600"
                            role="status"
                            aria-live="polite"
                        >
                            No photos selected.
                        </p>
                    </div>

                    <div
                        id="media-preview"
                        class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3"
                    ></div>
                </div>

                <div class="border-t border-[#E1EBE7] pt-6">
                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-xl border border-[#D5E1DC] px-6 py-3 text-sm font-semibold text-[#092B46] transition hover:bg-[#F7FAF9] sm:w-auto"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="sr-button-primary min-h-12 flex-1 rounded-xl px-6 py-3 text-sm shadow-sm sm:text-base"
                        >
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14"/>
                                <path d="M5 12h14"/>
                            </svg>
                            Submit Hazard Report
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <p class="mt-5 text-center text-xs leading-5 text-slate-500">
            Your report will initially be marked as pending verification.
        </p>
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
    const locationButtonText = document.getElementById('location-button-text');

    const reverseGeocodeUrl = @json(route('hazards.reverse-geocode'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const MAX_ACCURACY_METRES = 50;
    const MAX_WAIT_TIME = 30000;

    let locationWatchId = null;
    let locationTimeout = null;
    let bestPosition = null;

    function setLocationMessage(message, type = 'info') {
        locationMessage.textContent = message;
        locationMessage.className = 'mt-3 text-sm leading-5 ' +
            (type === 'success' ? 'text-green-700' :
             type === 'error' ? 'text-red-600' :
             type === 'warning' ? 'text-amber-600' : 'text-slate-600');
    }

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
        locationButtonText.textContent = 'Update My Location';
    }

    async function findLocationName(lat, lon) {
        setLocationMessage(
            'GPS captured successfully. Finding the readable location name...',
            'info'
        );

        if (!csrfToken) {
            setLocationMessage(
                'GPS coordinates were captured, but the location name lookup is unavailable. Please enter the name manually.',
                'warning'
            );
            return;
        }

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

            if (!response.ok || !data.success || !data.location_name) {
                throw new Error(data.message || 'Location lookup failed.');
            }

            if (!locationName.value.trim()) {
                locationName.value = data.location_name;
            }

            setLocationMessage(
                'GPS accuracy: approximately 50 metres or better. Location name identified. You can edit it manually.',
                'success'
            );
        } catch (error) {
            setLocationMessage(
                'GPS coordinates were captured accurately, but the location name could not be identified. Please enter it manually.',
                'warning'
            );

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

        setLocationMessage(
            'GPS accuracy: ±' + Math.round(accuracy) +
            ' metres. Looking up the location name...',
            'info'
        );

        findLocationName(lat, lon);
    }

    function finishTracking() {
        stopLocationTracking();

        if (bestPosition && bestPosition.coords.accuracy <= MAX_ACCURACY_METRES) {
            acceptPosition(bestPosition);
            return;
        }

        setLocationMessage(
            'Could not achieve GPS accuracy within 50 metres. Try again outdoors or enter the location manually. No new coordinates were saved.',
            'error'
        );
    }

    getLocationButton.addEventListener('click', function () {
        if (!navigator.geolocation) {
            setLocationMessage(
                'Your browser does not support location detection. Please enter the location manually.',
                'error'
            );
            return;
        }

        stopLocationTracking();
        bestPosition = null;

        getLocationButton.disabled = true;
        locationButtonText.textContent = 'Getting your location...';

        setLocationMessage(
            'Improving GPS accuracy. Please wait and keep this page open...',
            'info'
        );

        locationWatchId = navigator.geolocation.watchPosition(
            function (position) {
                if (
                    !bestPosition ||
                    position.coords.accuracy < bestPosition.coords.accuracy
                ) {
                    bestPosition = position;
                }

                const accuracy = position.coords.accuracy;

                setLocationMessage(
                    'Current estimated GPS accuracy: ±' +
                    Math.round(accuracy) + ' metres. Target: 50 metres or better.',
                    'info'
                );

                if (accuracy <= MAX_ACCURACY_METRES) {
                    acceptPosition(position);
                }
            },
            function (error) {
                stopLocationTracking();

                let message = 'Unable to get your location. Please enter it manually.';

                if (error.code === error.PERMISSION_DENIED) {
                    message = 'Location permission was denied. Allow location access or enter your location manually.';
                } else if (error.code === error.POSITION_UNAVAILABLE) {
                    message = 'Your current location is unavailable. Please try again or enter it manually.';
                } else if (error.code === error.TIMEOUT) {
                    message = 'The GPS request timed out. Please try again or enter it manually.';
                }

                setLocationMessage(message, 'error');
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

        setLocationMessage(
            'Location details cleared. You can still submit your hazard report.',
            'info'
        );
    });

    const descriptionInput = document.getElementById('description');
    const descriptionCount = document.getElementById('description-count');

    function updateDescriptionCount() {
        descriptionCount.textContent = descriptionInput.value.length + '/2000';
    }

    descriptionInput.addEventListener('input', updateDescriptionCount);
    updateDescriptionCount();

    const cameraInput = document.getElementById('camera-input');
    const galleryInput = document.getElementById('gallery-input');
    const mediaInput = document.getElementById('media-input');
    const mediaPreview = document.getElementById('media-preview');
    const mediaMessage = document.getElementById('media-message');
    const reportForm = mediaInput.closest('form');

    const maxFiles = 5;
    const maxFileSize = 5 * 1024 * 1024;
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    let selectedFiles = [];
    let previewUrls = [];

    function updateMediaInput() {
        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        mediaInput.files = dataTransfer.files;

        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];
        mediaPreview.innerHTML = '';

        selectedFiles.forEach(function (file, index) {
            const imageUrl = URL.createObjectURL(file);
            previewUrls.push(imageUrl);

            const container = document.createElement('div');
            container.className = 'overflow-hidden rounded-xl border border-[#E1EBE7] bg-white';

            const image = document.createElement('img');
            image.src = imageUrl;
            image.alt = 'Selected hazard evidence photo';
            image.className = 'h-32 w-full object-cover';

            const details = document.createElement('div');
            details.className = 'flex items-center justify-between gap-2 p-2';

            const fileName = document.createElement('span');
            fileName.className = 'min-w-0 truncate text-xs text-slate-600';
            fileName.textContent = file.name;

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Remove';
            removeButton.setAttribute('aria-label', 'Remove ' + file.name);
            removeButton.className = 'shrink-0 text-xs font-semibold text-red-600 hover:text-red-800';

            removeButton.addEventListener('click', function () {
                selectedFiles.splice(index, 1);
                updateMediaInput();
            });

            details.appendChild(fileName);
            details.appendChild(removeButton);

            container.appendChild(image);
            container.appendChild(details);

            mediaPreview.appendChild(container);
        });

        if (selectedFiles.length === 0) {
            mediaMessage.textContent = 'No photos selected.';
            mediaMessage.className = 'text-sm text-slate-600';
        } else {
            mediaMessage.textContent = selectedFiles.length + ' of ' + maxFiles + ' photos selected.';
            mediaMessage.className = 'text-sm font-medium text-green-700';
        }
    }

    function addFiles(files) {
        let rejectedCount = 0;

        Array.from(files).forEach(function (file) {
            if (
                !allowedTypes.includes(file.type) ||
                file.size > maxFileSize ||
                selectedFiles.length >= maxFiles
            ) {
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

            mediaMessage.className = 'text-sm font-medium text-red-600';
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

            mediaMessage.textContent = 'You can upload a maximum of 5 images.';
            mediaMessage.className = 'text-sm font-medium text-red-600';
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
