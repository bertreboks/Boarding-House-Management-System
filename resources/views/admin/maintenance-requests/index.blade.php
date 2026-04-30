@extends('layouts.app')

@section('title', 'Maintenance Requests')
@section('page-title', 'Maintenance Requests')
@section('page-actions')
    <a href="{{ route('admin.maintenance-requests.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Create Request</a>
@endsection

@section('content')
    <form method="GET" class="mb-5 grid gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-3">
        <select name="status" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">All priorities</option>
            @foreach ($priorities as $priority)
                <option value="{{ $priority }}" @selected(($filters['priority'] ?? '') === $priority)>{{ ucfirst($priority) }}</option>
            @endforeach
        </select>
        <button class="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filter</button>
    </form>

    <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-4 py-3">Room</th>
                    <th class="px-4 py-3">Tenant</th>
                    <th class="px-4 py-3">Priority</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($maintenanceRequests as $request)
                    <tr>
                        <td class="px-4 py-3">{{ $request->room?->room_number }}</td>
                        <td class="px-4 py-3">{{ $request->tenant?->full_name ?? 'Staff' }}</td>
                        <td class="px-4 py-3 capitalize">{{ $request->priority }}</td>
                        <td class="px-4 py-3 capitalize">{{ $request->status }}</td>
                        <td class="px-4 py-3 max-w-md truncate">{{ $request->description }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.maintenance-requests.show', $request) }}" class="font-medium text-slate-800 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $maintenanceRequests->links() }}</div>
@endsection
