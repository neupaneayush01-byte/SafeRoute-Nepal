@extends('layouts.app')

@section('title', 'Hazard Report Details | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#092B46]">
                Hazard Report #{{ $hazardReport->id }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Report details and community responses.
            </p>
        </div>

        <a href="{{ route('admin.hazard-reports.edit', $hazardReport) }}"
           class="rounded-lg bg-[#078F83] px-4 py-2 text-sm font-semibold text-white">
            Edit Report
        </a>
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-[#092B46]">
                {{ ucwords(str_replace('_', ' ', $hazardReport->category)) }}
            </h2>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">
                {{ ucfirst($hazardReport->status) }}
            </span>
        </div>

        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700">
            {{ $hazardReport->description }}
        </p>

        <div class="mt-5 grid gap-3 text-sm text-slate-600 sm:grid-cols-2">
            <p><strong>Location:</strong> {{ $hazardReport->location_name ?: 'Not provided' }}</p>
            <p><strong>Reported by:</strong> {{ $hazardReport->user?->name ?? 'Unknown' }}</p>
            <p><strong>Latitude:</strong> {{ $hazardReport->latitude }}</p>
            <p><strong>Longitude:</strong> {{ $hazardReport->longitude }}</p>
            <p><strong>Submitted:</strong> {{ $hazardReport->created_at->format('d M Y, h:i A') }}</p>
        </div>

        @if($hazardReport->media->isNotEmpty())
            <h3 class="mt-7 font-bold text-[#092B46]">Attached media</h3>

            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($hazardReport->media as $media)
                    <a href="{{ Storage::disk('public')->url($media->file_path) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        <img
                            src="{{ Storage::disk('public')->url($media->file_path) }}"
                            alt="{{ $media->original_filename }}"
                            class="h-40 w-full rounded-lg object-cover"
                        >
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6">

        <h2 class="text-lg font-bold text-[#092B46]">
            Community Verification
        </h2>

        <div class="mt-4 grid grid-cols-2 gap-4">
            <div class="rounded-lg bg-emerald-50 p-4">
                <p class="text-sm text-emerald-800">Confirmations</p>
                <p class="mt-1 text-2xl font-bold text-emerald-900">
                    {{ $hazardReport->verifications->where('response', 'confirm')->count() }}
                </p>
            </div>

            <div class="rounded-lg bg-red-50 p-4">
                <p class="text-sm text-red-800">Disputes</p>
                <p class="mt-1 text-2xl font-bold text-red-900">
                    {{ $hazardReport->verifications->where('response', 'dispute')->count() }}
                </p>
            </div>
        </div>

        <div class="mt-5 space-y-4">
            @forelse($hazardReport->verifications as $verification)
                <article class="rounded-lg border border-slate-200 p-4">
                    <div class="flex flex-wrap justify-between gap-2">
                        <strong class="text-sm text-[#092B46]">
                            {{ $verification->user?->name ?? 'Former user' }}
                        </strong>

                        <span class="text-xs font-semibold
                            {{ $verification->response === 'confirm' ? 'text-emerald-700' : 'text-red-700' }}">
                            {{ ucfirst($verification->response) }}
                        </span>
                    </div>

                    @if($verification->reason)
                        <p class="mt-2 text-sm text-slate-600">
                            {{ $verification->reason }}
                        </p>
                    @endif

                    <p class="mt-2 text-xs text-slate-400">
                        {{ $verification->updated_at->format('d M Y, h:i A') }}
                    </p>
                </article>
            @empty
                <p class="text-sm text-slate-500">
                    No community responses have been submitted.
                </p>
            @endforelse
        </div>

    </section>

    <a href="{{ route('admin.hazard-reports.index') }}"
       class="mt-6 inline-block text-sm font-semibold text-[#078F83]">
        ← Back to hazard reports
    </a>

</main>
@endsection
