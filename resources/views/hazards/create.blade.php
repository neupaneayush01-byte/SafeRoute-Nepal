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

            <form action="{{ route('hazards.store') }}" method="POST">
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
                <div class="mb-6">
                    <h2 class="text-sm font-semibold text-[#092B46] mb-2">
                        Hazard Location <span class="text-red-500">*</span>
                    </h2>

                    <p class="text-sm text-gray-500 mb-4">
                        Use your current location to automatically fill in the coordinates, or enter them manually.
                    </p>

                    {{-- Automatic location button --}}
                    <button
                        type="button"
                        id="get-location"
                        class="mb-4 inline-flex items-center bg-[#006B5A] hover:bg-[#005447] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-2 px-4 rounded-lg transition duration-200"
                    >
                        Use My Current Location
                    </button>

                    {{-- Location status message --}}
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
                                required
                                placeholder="e.g. 27.7172"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#006B5A] focus:ring-[#006B5A]"
                            >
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
                                required
                                placeholder="e.g. 85.3240"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#006B5A] focus:ring-[#006B5A]"
                            >
                        </div>

                    </div>
                </div>

                {{-- Submit and cancel --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button
                        type="submit"
                        class="flex-1 bg-[#006B5A] hover:bg-[#005447] text-white font-semibold py-3 px-6 rounded-lg transition duration-200"
                    >
                        Submit Hazard Report
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 px-6 rounded-lg transition duration-200"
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

{{-- Automatic location capture --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const locationButton = document.getElementById('get-location');
        const locationMessage = document.getElementById('location-message');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        locationButton.addEventListener('click', function () {

            // Check browser geolocation support
            if (!navigator.geolocation) {
                locationMessage.textContent =
                    'Your browser does not support location detection. Please enter coordinates manually.';

                locationMessage.className = 'text-sm mb-4 text-red-600';
                return;
            }

            // Disable button while retrieving location
            locationButton.disabled = true;
            locationButton.textContent = 'Getting your location...';

            locationMessage.textContent =
                'Please allow location access in your browser.';

            locationMessage.className = 'text-sm mb-4 text-gray-600';

            // Request current geographical coordinates
            navigator.geolocation.getCurrentPosition(

                // Successful location retrieval
                function (position) {

                    latitudeInput.value = position.coords.latitude;
                    longitudeInput.value = position.coords.longitude;

                    locationMessage.textContent =
                        'Location captured successfully! You can still edit the coordinates manually.';

                    locationMessage.className =
                        'text-sm mb-4 text-green-600';

                    locationButton.disabled = false;
                    locationButton.textContent = 'Use My Current Location';
                },

                // Location retrieval error
                function (error) {

                    let message =
                        'Unable to retrieve your location. Please enter coordinates manually.';

                    if (error.code === error.PERMISSION_DENIED) {
                        message =
                            'Location permission was denied. Please allow location access or enter coordinates manually.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        message =
                            'Your current location is unavailable. Please try again or enter coordinates manually.';
                    } else if (error.code === error.TIMEOUT) {
                        message =
                            'Location request timed out. Please try again.';
                    }

                    locationMessage.textContent = message;
                    locationMessage.className =
                        'text-sm mb-4 text-red-600';

                    locationButton.disabled = false;
                    locationButton.textContent = 'Use My Current Location';
                },

                // Location settings
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });
    });
</script>
@endpush
