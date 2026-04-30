@extends('layouts.app')

@section('title', 'Maintenance Request')
@section('page-title', 'Maintenance Request')
@section('page-actions')
    <a href="{{ route('admin.maintenance-requests.edit', $maintenanceRequest) }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white">Update</a>
    <form method="POST" action="{{ route('admin.maintenance-requests.destroy', $maintenanceRequest) }}" onsubmit="return confirm('Delete this maintenance request?')">
        @csrf
        @method('DELETE')
        <button class="rounded-md border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Delete</button>
    </form>
@endsection

@section('content')
    <section class="max-w-4xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-slate-500">Room</dt><dd class="font-medium">{{ $maintenanceRequest->room?->room_number }}</dd></div>
            <div><dt class="text-slate-500">Tenant</dt><dd class="font-medium">{{ $maintenanceRequest->tenant?->full_name ?? 'Staff' }}</dd></div>
            <div><dt class="text-slate-500">Priority</dt><dd class="font-medium capitalize">{{ $maintenanceRequest->priority }}</dd></div>
            <div><dt class="text-slate-500">Status</dt><dd class="font-medium capitalize">{{ $maintenanceRequest->status }}</dd></div>
            <div><dt class="text-slate-500">Completion Date</dt><dd class="font-medium">{{ $maintenanceRequest->completion_date?->format('Y-m-d') ?? 'Not completed' }}</dd></div>
            <div class="md:col-span-2"><dt class="text-slate-500">Description</dt><dd class="mt-1 font-medium">{{ $maintenanceRequest->description }}</dd></div>
            <div class="md:col-span-2"><dt class="text-slate-500">Resolution Details</dt><dd class="mt-1 font-medium">{{ $maintenanceRequest->resolution_details ?: 'No resolution details yet.' }}</dd></div>
        </dl>
    </section>
@endsection
