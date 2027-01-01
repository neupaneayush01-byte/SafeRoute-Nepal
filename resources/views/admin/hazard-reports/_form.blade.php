@csrf

<div class="grid gap-5">

    <div>
        <label for="category" class="mb-1 block text-sm font-semibold text-[#092B46]">
            Hazard category
        </label>

        <select id="category" name="category" required
                class="w-full rounded-lg border border-slate-300 px-3 py-3">
            @foreach([
                'road_damage' => 'Road Damage',
                'landslide' => 'Landslide',
                'flooding' => 'Flooding',
                'road_blockage' => 'Road Blockage',
                'accident' => 'Accident',
                'other' => 'Other',
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('category', $hazardReport->category ?? '') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        @error('category')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-semibold text-[#092B46]">
            Description
        </label>

        <textarea id="description" name="description" rows="5" required
                  minlength="10" maxlength="2000"
                  class="w-full rounded-lg border border-slate-300 px-3 py-3">{{ old('description', $hazardReport->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="location_name" class="mb-1 block text-sm font-semibold text-[#092B46]">
            Location name
        </label>

        <input id="location_name" name="location_name" type="text"
               value="{{ old('location_name', $hazardReport->location_name ?? '') }}"
               maxlength="255"
               class="w-full rounded-lg border border-slate-300 px-3 py-3">

        @error('location_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="latitude" class="mb-1 block text-sm font-semibold text-[#092B46]">
                Latitude
            </label>

            <input id="latitude" name="latitude" type="number" step="any"
                   min="-90" max="90" required
                   value="{{ old('latitude', $hazardReport->latitude ?? '') }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-3">

            @error('latitude')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="longitude" class="mb-1 block text-sm font-semibold text-[#092B46]">
                Longitude
            </label>

            <input id="longitude" name="longitude" type="number" step="any"
                   min="-180" max="180" required
                   value="{{ old('longitude', $hazardReport->longitude ?? '') }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-3">

            @error('longitude')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-semibold text-[#092B46]">
            Report status
        </label>

        <select id="status" name="status" required
                class="w-full rounded-lg border border-slate-300 px-3 py-3">
            @foreach(['pending', 'approved', 'rejected'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $hazardReport->status ?? 'pending') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="rounded-lg bg-[#078F83] px-5 py-3 text-sm font-semibold text-white">
            {{ $submitLabel }}
        </button>

        <a href="{{ route('admin.hazard-reports.index') }}"
           class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">
            Cancel
        </a>
    </div>

</div>
