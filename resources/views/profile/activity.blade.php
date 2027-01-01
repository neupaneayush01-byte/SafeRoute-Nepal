@extends('layouts.app')

@section('title', 'My Activity | SafeRoute Nepal')

@section('content')
<main class="mx-auto w-full max-w-6xl px-4 py-8">

    <div class="mb-7 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#092B46]">
                My Activity
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Track your hazard reports and community contributions.
            </p>
        </div>

        <a href="{{ route('profile.show') }}"
           aria-label="My profile"
           title="My profile"
           class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#092B46] hover:bg-slate-50">

            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21a8 8 0 0 1 16 0"/>
            </svg>
        </a>
    </div>

    {{-- Activity summary --}}
    <section class="mb-7 grid grid-cols-3 gap-3">

        <div class="rounded-xl border border-slate-200 bg-white p-3 sm:p-5">
            <div class="mb-2 flex items-center gap-2 text-[#078F83]">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                    <path d="M14 2v6h6M8 13h8M8 17h8"/>
                </svg>
            </div>
            <p class="text-xl font-bold text-[#092B46]">
                {{ $totalReports }}
            </p>
            <p class="text-xs text-slate-500">My reports</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-3 sm:p-5">
            <div class="mb-2 flex items-center gap-2 text-emerald-700">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>
                </svg>
            </div>
            <p class="text-xl font-bold text-[#092B46]">
                {{ $totalConfirmations }}
            </p>
            <p class="text-xs text-slate-500">Confirmed</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-3 sm:p-5">
            <div class="mb-2 flex items-center gap-2 text-red-600">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="m12 3 10 18H2L12 3Z"/>
                    <path d="M12 9v5M12 17h.01"/>
                </svg>
            </div>
            <p class="text-xl font-bold text-[#092B46]">
                {{ $totalDisputes }}
            </p>
            <p class="text-xs text-slate-500">Disputed</p>
        </div>

    </section>

    {{-- My reports --}}
    <section class="mb-8">

        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#092B46]">
                    My Hazard Reports
                </h2>
                <p class="text-xs text-slate-500">
                    Reports submitted through your account.
                </p>
            </div>

            <a href="{{ route('hazards.create') }}"
               title="Submit a hazard report"
               aria-label="Submit a hazard report"
               class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#078F83] text-white">

                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </a>
        </div>

        <div class="space-y-3">

            @forelse($reports as $report)

                <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">

                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">
                            <h3 class="font-bold text-[#092B46]">
                                {{ ucwords(str_replace('_', ' ', $report->category)) }}
                                #{{ $report->id }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-600">
                                {{ \Illuminate\Support\Str::limit($report->description, 180) }}
                            </p>

                            <p class="mt-2 text-xs text-slate-500">
                                {{ $report->location_name ?: 'Location not specified' }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold
                            {{ $report->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : '' }}
                            {{ $report->status === 'pending' ? 'bg-amber-50 text-amber-700' : '' }}
                            {{ $report->status === 'rejected' ? 'bg-red-50 text-red-700' : '' }}">
                            {{ ucfirst($report->status) }}
                        </span>

                    </div>

                    <div class="mt-4 flex flex-wrap gap-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <span>
                            <strong>{{ $report->confirmations_count }}</strong>
                            confirmations
                        </span>

                        <span>
                            <strong>{{ $report->disputes_count }}</strong>
                            disputes
                        </span>

                        <span>
                            <strong>{{ $report->media->count() }}</strong>
                            images
                        </span>

                        <span>
                            {{ $report->created_at?->format('d M Y') }}
                        </span>
                    </div>

                </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">
                    <svg viewBox="0 0 24 24" class="mx-auto mb-3 h-9 w-9 text-slate-400"
                         fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                        <path d="M14 2v6h6"/>
                    </svg>

                    <p class="font-semibold text-[#092B46]">
                        No hazard reports yet
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Your submitted reports will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $reports->links() }}
        </div>

    </section>

    {{-- My community responses --}}
    <section>

        <div class="mb-4">
            <h2 class="text-lg font-bold text-[#092B46]">
                My Community Responses
            </h2>

            <p class="text-xs text-slate-500">
                Hazards you have confirmed or disputed.
            </p>
        </div>

        <div class="space-y-3">

            @forelse($responses as $response)

                <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">

                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">

                            <h3 class="font-bold text-[#092B46]">
                                {{ $response->hazardReport
                                    ? ucwords(str_replace('_', ' ', $response->hazardReport->category))
                                    : 'Hazard Report' }}

                                @if($response->hazard_report_id)
                                    #{{ $response->hazard_report_id }}
                                @endif
                            </h3>

                            @if($response->hazardReport)
                                <p class="mt-2 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Str::limit($response->hazardReport->description, 160) }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $response->hazardReport->location_name ?: 'Location not specified' }}
                                </p>
                            @else
                                <p class="mt-2 text-sm text-slate-500">
                                    This hazard report is no longer available.
                                </p>
                            @endif

                        </div>

                        @if($response->response === 'confirm')
                            <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Confirmed
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                Disputed
                            </span>
                        @endif

                    </div>

                    @if($response->response === 'dispute' && $response->reason)
                        <div class="mt-3 rounded-lg bg-red-50 p-3">
                            <p class="text-xs font-semibold text-red-800">
                                Your dispute reason
                            </p>

                            <p class="mt-1 whitespace-pre-line text-sm text-red-900">
                                {{ $response->reason }}
                            </p>
                        </div>
                    @endif

                    <p class="mt-3 text-xs text-slate-500">
                        Last updated:
                        {{ $response->updated_at?->format('d M Y, h:i A') }}
                    </p>

                </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">

                    <svg viewBox="0 0 24 24" class="mx-auto mb-3 h-9 w-9 text-slate-400"
                         fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M8 12h8M8 16h5"/>
                        <path d="M4 4h16v16H4z"/>
                    </svg>

                    <p class="font-semibold text-[#092B46]">
                        No community responses yet
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Hazards you confirm or dispute will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $responses->links() }}
        </div>

    </section>

</main>
@endsection