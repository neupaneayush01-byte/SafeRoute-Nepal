@extends('layouts.app')

@section('title', 'Hazard Review | SafeRoute Nepal')

@section('content')
<main class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 sm:py-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.hazard-reports.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#078F83] hover:underline">
                <span aria-hidden="true">←</span> Back to hazard reports
            </a>
            <h1 class="mt-3 text-2xl font-bold text-[#092B46] sm:text-3xl">
                Hazard report #{{ $hazardReport->id }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Review the submitted details and make a location-verified decision.
            </p>
        </div>

        <span class="rounded-full px-3 py-1.5 text-sm font-semibold
            {{ $hazardReport->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
            {{ $hazardReport->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
            {{ $hazardReport->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
            {{ ucfirst($hazardReport->status) }}
        </span>
    </div>

    @if(session('success'))
        <div role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-semibold">We couldn't complete that action.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#078F83]">Reported hazard</p>
                <h2 class="mt-1 text-xl font-bold text-[#092B46]">
                    {{ ucwords(str_replace('_', ' ', $hazardReport->category)) }}
                </h2>
            </div>
            <a href="{{ route('dashboard', [
                    'lat' => $hazardReport->latitude,
                    'lng' => $hazardReport->longitude,
                    'zoom' => 16,
                ]) }}"
               class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-[#078F83] hover:bg-slate-50">
                View in Map
            </a>
        </div>

        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
            {{ $hazardReport->description }}
        </p>

        <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Reported location</p>
                <p class="mt-1 text-sm font-medium text-[#092B46]">{{ $hazardReport->location_name ?: 'Location name not provided' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $hazardReport->latitude }}, {{ $hazardReport->longitude }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Submitted by</p>
                <p class="mt-1 text-sm font-medium text-[#092B46]">{{ $hazardReport->user?->name ?? 'Unknown user' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $hazardReport->user?->email ?? 'Account unavailable' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Submitted on</p>
                <p class="mt-1 text-sm text-slate-700">{{ $hazardReport->created_at?->format('d M Y, h:i A') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Community responses</p>
                <p class="mt-1 text-sm text-slate-700">
                    {{ $hazardReport->verifications->where('response', 'confirm')->count() }} confirmations ·
                    {{ $hazardReport->verifications->where('response', 'dispute')->count() }} disputes
                </p>
            </div>
        </div>

        @if($hazardReport->media->isNotEmpty())
            <div class="mt-6 border-t border-slate-100 pt-5">
                <h3 class="font-bold text-[#092B46]">Submitted photos</h3>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach($hazardReport->media as $media)
                        <a href="{{ Storage::disk('public')->url($media->file_path) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="overflow-hidden rounded-xl border border-slate-200">
                            <img src="{{ Storage::disk('public')->url($media->file_path) }}"
                                 alt="{{ $media->original_filename ?: 'Hazard report photo' }}"
                                 loading="lazy"
                                 class="h-36 w-full object-cover transition hover:scale-[1.02] sm:h-44">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    @if($hazardReport->status === 'pending')
        @if((int) $hazardReport->user_id === (int) auth()->id())
            <section class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <h2 class="font-bold text-amber-900">You submitted this report</h2>
                <p class="mt-1 text-sm text-amber-800">You cannot review, approve or reject your own hazard report. Another eligible moderator must make the decision.</p>
            </section>
        @else
            <section class="mt-6 rounded-2xl border border-[#078F83]/25 bg-white p-5 shadow-sm sm:p-7">
                <p class="text-xs font-bold uppercase tracking-wider text-[#078F83]">Moderator decision</p>
                <h2 class="mt-1 text-xl font-bold text-[#092B46]">Approve or reject this hazard</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Only moderators whose current device location is within 80 km of the reported hazard can submit a decision. Allow location access when prompted. GPS accuracy must be 500 metres or better.
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <form method="POST"
                          action="{{ route('admin.hazard-reports.decision', $hazardReport) }}"
                          data-moderation-form
                          class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                        @csrf
                        <input type="hidden" name="decision" value="approved">
                        <input type="hidden" name="latitude">
                        <input type="hidden" name="longitude">
                        <input type="hidden" name="accuracy">
                        <h3 class="font-bold text-emerald-900">Approve report</h3>
                        <p class="mt-1 text-sm text-emerald-800">Confirm the report is valid and allow it to appear on the public hazard map.</p>
                        <label class="mt-4 block text-sm font-medium text-slate-700" for="approval-reason">Review note (optional)</label>
                        <textarea id="approval-reason" name="reason" rows="2" maxlength="1000"
                                  placeholder="Add a short review note..."
                                  class="mt-1 w-full rounded-lg border border-emerald-200 bg-white px-3 py-2 text-sm"></textarea>
                        <button type="submit"
                                class="mt-4 w-full rounded-lg bg-[#078F83] px-4 py-3 text-sm font-bold text-white hover:bg-[#06786f] disabled:cursor-wait disabled:opacity-60">
                            Approve hazard
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.hazard-reports.decision', $hazardReport) }}"
                          data-moderation-form
                          class="rounded-xl border border-red-200 bg-red-50/60 p-4">
                        @csrf
                        <input type="hidden" name="decision" value="rejected">
                        <input type="hidden" name="latitude">
                        <input type="hidden" name="longitude">
                        <input type="hidden" name="accuracy">
                        <h3 class="font-bold text-red-900">Reject report</h3>
                        <p class="mt-1 text-sm text-red-800">Reject inaccurate, duplicate, misleading or unsupported reports. A reason is required.</p>
                        <label class="mt-4 block text-sm font-medium text-slate-700" for="rejection-reason">Reason for rejection <span class="text-red-600">*</span></label>
                        <textarea id="rejection-reason" name="reason" rows="2" minlength="5" maxlength="1000" required
                                  placeholder="Explain why this report is being rejected..."
                                  class="mt-1 w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm"></textarea>
                        <button type="submit"
                                class="mt-4 w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-bold text-white hover:bg-red-700 disabled:cursor-wait disabled:opacity-60">
                            Reject hazard
                        </button>
                    </form>
                </div>
                <p data-location-message role="status" aria-live="polite" class="mt-4 text-sm text-slate-600"></p>
            </section>
        @endif
    @else
        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-bold text-[#092B46]">Moderation record</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Decision made by</p>
                    <p class="mt-1 text-sm font-semibold text-[#092B46]">{{ $hazardReport->reviewer?->name ?? 'Reviewer account unavailable' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Decision date</p>
                    <p class="mt-1 text-sm text-slate-700">{{ $hazardReport->reviewed_at?->format('d M Y, h:i A') ?? 'Not recorded' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Reviewer distance from hazard</p>
                    <p class="mt-1 text-sm text-slate-700">
                        {{ $hazardReport->reviewer_distance_km !== null ? number_format($hazardReport->reviewer_distance_km, 2) . ' km' : 'Not recorded' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Review reason / note</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $hazardReport->review_reason ?: 'No note provided.' }}</p>
                </div>
            </div>
        </section>
    @endif

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-lg font-bold text-[#092B46]">Community verification</h2>
        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-emerald-50 p-4">
                <p class="text-sm text-emerald-800">Confirmations</p>
                <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $hazardReport->verifications->where('response', 'confirm')->count() }}</p>
            </div>
            <div class="rounded-xl bg-red-50 p-4">
                <p class="text-sm text-red-800">Disputes</p>
                <p class="mt-1 text-2xl font-bold text-red-900">{{ $hazardReport->verifications->where('response', 'dispute')->count() }}</p>
            </div>
        </div>

        <div class="mt-5 space-y-3">
            @forelse($hazardReport->verifications as $verification)
                <article class="rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-wrap justify-between gap-2">
                        <strong class="text-sm text-[#092B46]">{{ $verification->user?->name ?? 'Former user' }}</strong>
                        <span class="text-xs font-bold {{ $verification->response === 'confirm' ? 'text-emerald-700' : 'text-red-700' }}">{{ ucfirst($verification->response) }}</span>
                    </div>
                    @if($verification->reason)
                        <p class="mt-2 text-sm text-slate-600">{{ $verification->reason }}</p>
                    @endif
                    <p class="mt-2 text-xs text-slate-400">{{ $verification->created_at?->format('d M Y, h:i A') }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-500">No community responses have been submitted yet.</p>
            @endforelse
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('[data-moderation-form]');
    const message = document.querySelector('[data-location-message]');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            if (!navigator.geolocation) {
                message.textContent = 'This browser does not support location access. Open SafeRoute using a browser with GPS support.';
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            const originalLabel = button.textContent;
            button.disabled = true;
            button.textContent = 'Checking your location…';
            message.textContent = 'Please allow location access. Your current location is checked against the 80 km moderation boundary.';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    form.querySelector('[name="latitude"]').value = position.coords.latitude;
                    form.querySelector('[name="longitude"]').value = position.coords.longitude;
                    form.querySelector('[name="accuracy"]').value = position.coords.accuracy;

                    // Submit only after the browser returns a location fix.
                    HTMLFormElement.prototype.submit.call(form);
                },
                (error) => {
                    button.disabled = false;
                    button.textContent = originalLabel;

                    const messages = {
                        1: 'Location permission was denied. Allow location access in your browser settings and try again.',
                        2: 'Your location could not be determined. Move to an area with a clearer GPS signal and try again.',
                        3: 'Location lookup timed out. Please try again.'
                    };

                    message.textContent = messages[error.code] || 'Unable to retrieve your location. Please try again.';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });
    });
});
</script>
@endsection
