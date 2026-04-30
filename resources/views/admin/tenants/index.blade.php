@extends('layouts.app')

@section('title', 'Tenants')
@section('page-title', 'Tenants')
@section('page-actions')
    <a href="{{ route('admin.tenants.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Add Tenant</a>
@endsection

@section('content')
    <form method="GET" class="mb-5 grid gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-4">
        <input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search tenants" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <select name="room_id" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
            <option value="">All rooms</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected((string) ($filters['room_id'] ?? '') === (string) $room->id)>Room {{ $room->room_number }}</option>
            @endforeach
        </select>
        <button class="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filter</button>
    </form>

    <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-4 py-3">Tenant</th>
                    <th class="px-4 py-3">Contact</th>
                    <th class="px-4 py-3">Room</th>
                    <th class="px-4 py-3">Move-in</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-900">{{ $tenant->full_name }}</p>
                            <p class="text-xs text-slate-500">{{ $tenant->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $tenant->contact_number }}</td>
                        <td class="px-4 py-3">{{ $tenant->room ? 'Room '.$tenant->room->room_number : 'Unassigned' }}</td>
                        <td class="px-4 py-3">{{ $tenant->move_in_date?->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 capitalize">{{ $tenant->status }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.tenants.show', $tenant) }}" class="font-medium text-slate-800 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No tenants found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $tenants->links() }}</div>
@endsection
