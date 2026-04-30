@extends('layouts.app')

@section('title', 'Maintenance Request')
@section('page-title', 'Maintenance Request')

@section('content')
    <section class="max-w-4xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-slate-500">Room</dt><dd class="font-medium">{{ $maintenanceRequest->room?->room_number }}</dd></div>
            <div><dt class="text-slate-500">Priority</dt><dd class="font-medium capitalize">{{ $maintenanceRequest->priority }}</dd></div>
            <div><dt class="text-slate-500">Status</dt><dd class="font-medium capitalize">{{ $maintenanceRequest->status }}</dd></div>
            <div><dt class="text-slate-500">Completion Date</dt><dd class="font-medium">{{ $maintenanceRequest->completion_date?->format('Y-m-d') ?? 'Not completed' }}</dd></div>
            <div class="md:col-span-2"><dt class="text-slate-500">Description</dt><dd class="mt-1 font-medium">{{ $maintenanceRequest->description }}</dd></div>
            <div class="md:col-span-2"><dt class="text-slate-500">Resolution Details</dt><dd class="mt-1 font-medium">{{ $maintenanceRequest->resolution_details ?: 'No resolution details yet.' }}</dd></div>
        </dl>
    </section>
@endsection
