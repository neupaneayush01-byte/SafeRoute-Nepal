@extends('layouts.app')

@section('title', 'Create Hazard Report | SafeRoute Nepal')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8">

    <h1 class="text-2xl font-bold text-[#092B46]">
        Create Hazard Report
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Add a hazard report to the SafeRoute Nepal platform.
    </p>

    <form method="POST"
          action="{{ route('admin.hazard-reports.store') }}"
          class="mt-6 rounded-xl border border-slate-200 bg-white p-6">

        @include('admin.hazard-reports._form', [
            'submitLabel' => 'Create Report',
            'hazardReport' => null,
        ])

    </form>

</main>
@endsection
