@extends('layouts.app')

@section('title', 'Hazard Report Management | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#092B46]">
                Hazard Report Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Review and manage community hazard reports.
            </p>
        </div>

        <a href="{{ route('admin.hazard-reports.create') }}"
           class="rounded-lg bg-[#078F83] px-4 py-2 text-sm font-semibold text-white">
            + Create Hazard Report
        </a>
    </div>

    @if(session('success'))
        <div class="mt-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET"
          class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3">

        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search category, description or location"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm"
        >

        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="rounded-lg bg-[#092B46] px-4 py-2 text-sm font-semibold text-white">
                Filter
            </button>

            <a href="{{ route('admin.hazard-reports.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm">
                Clear
            </a>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">

        @forelse($reports as $report)

            <article class="border-b border-slate-100 p-5 last:border-0">

                <div class="flex flex-wrap items-start justify-between gap-4">

                    <div class="min-w-0">
                        <h2 class="font-bold text-[#092B46]">
                            {{ ucwords(str_replace('_', ' ', $report->category)) }}
                            <span class="text-slate-400">#{{ $report->id }}</span>
                        </h2>

                        <p class="mt-2 text-sm text-slate-600">
                            {{ \Illuminate\Support\Str::limit($report->description, 180) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            {{ $report->location_name ?: 'Location not specified' }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Reported by {{ $report->user?->name ?? 'Unknown user' }}
                            · {{ $report->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $report->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                        {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $report->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($report->status) }}
                    </span>

                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                    <div class="flex flex-wrap gap-4 text-xs text-slate-600">
                        <span>Confirmations: {{ $report->confirmations_count }}</span>
                        <span>Disputes: {{ $report->disputes_count }}</span>
                        <span>Images: {{ $report->media->count() }}</span>
                    </div>

                    <div class="flex flex-wrap gap-3 text-sm font-semibold">

                        <a href="{{ route('admin.hazard-reports.show', $report) }}"
                           class="text-[#078F83]">
                            View
                        </a>

                        <a href="{{ route('admin.hazard-reports.edit', $report) }}"
                           class="text-[#092B46]">
                            Edit
                        </a>

                        <button
                            type="button"
                            onclick="document.getElementById('delete-panel-{{ $report->id }}').classList.toggle('hidden')"
                            class="text-red-600">
                            Delete
                        </button>

                    </div>
                </div>

                <div id="delete-panel-{{ $report->id }}"
                     class="hidden mt-5 rounded-xl border border-red-200 bg-red-50 p-4">

                    <h3 class="font-semibold text-red-800">
                        Confirm hazard report deletion
                    </h3>

                    <p class="mt-1 text-sm text-red-700">
                        Please provide a reason. This action will be recorded in the deletion audit log.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.hazard-reports.destroy', $report) }}"
                          class="mt-4">

                        @csrf
                        @method('DELETE')

                        <label for="deletion-reason-{{ $report->id }}"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Reason for deletion
                        </label>

                        <textarea
                            id="deletion-reason-{{ $report->id }}"
                            name="reason"
                            rows="3"
                            minlength="5"
                            maxlength="1000"
                            required
                            placeholder="Explain why this hazard report is being deleted..."
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100"
                        ></textarea>

                        <div class="mt-3 flex flex-wrap justify-end gap-3">

                            <button
                                type="button"
                                onclick="document.getElementById('delete-panel-{{ $report->id }}').classList.add('hidden')"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                Confirm deletion
                            </button>

                        </div>

                    </form>
                </div>

            </article>

        @empty

            <div class="p-10 text-center text-sm text-slate-500">
                No hazard reports found.
            </div>

        @endforelse

    </div>

    <div class="mt-6">
        {{ $reports->links() }}
    </div>

</main>
@endsection
