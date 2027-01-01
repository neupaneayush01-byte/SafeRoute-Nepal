@extends('layouts.app')

@section('title', 'Edit Hazard Report | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8">

    <h1 class="text-2xl font-bold text-[#092B46]">
        Edit Hazard Report #{{ $hazardReport->id }}
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Update the report information and moderation status.
    </p>

    <form method="POST"
          action="{{ route('admin.hazard-reports.update', $hazardReport) }}"
          class="mt-6 rounded-xl border border-slate-200 bg-white p-6">

        @method('PUT')

        @include('admin.hazard-reports._form', [
            'submitLabel' => 'Save Changes',
            'hazardReport' => $hazardReport,
        ])

    </form>

</main>
@endsection
