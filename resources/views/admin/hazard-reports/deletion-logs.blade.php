@extends('layouts.app')

@section('title', 'Hazard Deletion Audit | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8">

    <h1 class="text-2xl font-bold text-[#092B46]">
        Hazard Report Deletion Audit
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Historical record of hazard reports deleted by moderators and administrators.
    </p>

    @if(session('success'))
        <div class="mt-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 space-y-5">

        @forelse($deletionLogs as $log)

            <article class="rounded-xl border border-slate-200 bg-white p-5">

                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-[#092B46]">
                            {{ ucwords(str_replace('_', ' ', $log->report_snapshot['category'] ?? 'Hazard Report')) }}
                            @if($log->hazard_report_id)
                                #{{ $log->hazard_report_id }}
                            @endif
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Deleted
                            {{ $log->deleted_at
                                ? $log->deleted_at->copy()->timezone('Asia/Kathmandu')->format('d M Y, h:i A')
                                : 'Unknown date' }}
                            (Nepal Time)
                        </p>
                    </div>

                    @if(in_array($log->hazard_report_id, $deletedReportIds))
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                            Currently deleted
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Restored or unavailable
                        </span>
                    @endif
                </div>

                <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">

                    <p>
                        <strong>Deleted by:</strong>
                        {{ $log->deleted_by_name }}
                    </p>

                    <p>
                        <strong>Account:</strong>
                        {{ $log->deletedBy?->email ?? 'Account unavailable' }}
                    </p>

                    <p>
                        <strong>Original reporter:</strong>
                        {{ $log->report_snapshot['reported_by'] ?? 'Unknown' }}
                    </p>

                    <p>
                        <strong>Original status:</strong>
                        {{ ucfirst($log->report_snapshot['status'] ?? 'Unknown') }}
                    </p>

                </div>

                <div class="mt-4 rounded-lg bg-red-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-red-800">
                        Deletion reason
                    </p>

                    <p class="mt-2 whitespace-pre-line text-sm text-red-900">
                        {{ $log->reason }}
                    </p>
                </div>

                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-semibold text-[#078F83]">
                        View original report details and images
                    </summary>

                    <div class="mt-3 rounded-lg bg-slate-50 p-4 text-sm text-slate-700">

                        <p class="font-semibold">Description</p>

                        <p class="mt-1 whitespace-pre-line">
                            {{ $log->report_snapshot['description'] ?? 'Not available' }}
                        </p>

                        <p class="mt-3">
                            <strong>Location:</strong>
                            {{ $log->report_snapshot['location_name'] ?? 'Not provided' }}
                        </p>

                        <p class="mt-2">
                            <strong>Coordinates:</strong>
                            {{ $log->report_snapshot['latitude'] ?? 'N/A' }},
                            {{ $log->report_snapshot['longitude'] ?? 'N/A' }}
                        </p>

                        <p class="mt-2">
                            <strong>Original reporter email:</strong>
                            {{ $log->report_snapshot['reported_by_email'] ?? 'Not available' }}
                        </p>

                        <p class="mt-4 font-semibold">
                            Original report images
                        </p>

                        @php
                            $mediaFiles = $log->report_snapshot['media'] ?? [];
                        @endphp

                        @if(count($mediaFiles))
                            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach($mediaFiles as $media)
                                    @if(!empty($media['file_path']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($media['file_path']))

                                        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">

                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media['file_path']) }}"
                                               target="_blank"
                                               rel="noopener noreferrer">

                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media['file_path']) }}"
                                                    alt="{{ $media['original_filename'] ?? 'Hazard report image' }}"
                                                    class="h-48 w-full object-cover"
                                                    loading="lazy"
                                                >

                                            </a>

                                            <p class="break-all p-2 text-xs text-slate-500">
                                                {{ $media['original_filename'] ?? 'Report image' }}
                                            </p>

                                        </div>

                                    @else
                                        <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                                            Image file unavailable:
                                            {{ $media['original_filename'] ?? 'Unknown image' }}
                                        </p>
                                    @endif
                                @endforeach

                            </div>
                        @else
                            <p class="mt-2 text-sm text-slate-500">
                                No images were attached to this report.
                            </p>
                        @endif

                    </div>
                </details>

                @if(in_array($log->hazard_report_id, $deletedReportIds))

                    <form method="POST"
                          action="{{ route('admin.hazard-reports.restore', $log->hazard_report_id) }}"
                          class="mt-4"
                          onsubmit="return confirm('Restore this hazard report?');">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="rounded-lg border border-emerald-600 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
                            Restore Report
                        </button>

                    </form>

                @endif

            </article>

        @empty

            <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                No deletion records found.
            </div>

        @endforelse

    </div>

    <div class="mt-6">
        {{ $deletionLogs->links() }}
    </div>

</main>
@endsection