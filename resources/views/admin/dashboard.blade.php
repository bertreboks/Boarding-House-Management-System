@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'Boarding house occupancy, revenue, billing, and maintenance overview.')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            'Total Rooms' => $stats['total_rooms'],
            'Available' => $stats['available_rooms'],
            'Occupied' => $stats['occupied_rooms'],
            'Maintenance' => $stats['maintenance_rooms'],
            'Total Tenants' => $stats['total_tenants'],
            'Active Tenants' => $stats['active_tenants'],
            'Occupancy Rate' => $stats['occupancy_rate'].'%',
            'Monthly Revenue' => 'PHP '.number_format($stats['monthly_revenue'], 2),
            'Overdue Bills' => $stats['overdue_payments'],
            'Pending Requests' => $stats['pending_maintenance'],
            'Tenant Approvals' => $stats['pending_tenant_approvals'],
        ] as $label => $value)
            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold text-slate-950">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-950">Recent Bills</h2>
                <a href="{{ route('admin.bills.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                            <th class="py-2 pr-4">Tenant</th>
                            <th class="py-2 pr-4">Month</th>
                            <th class="py-2 pr-4">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentBills as $bill)
                            <tr>
                                <td class="py-3 pr-4">{{ $bill->tenant?->full_name }}</td>
                                <td class="py-3 pr-4">{{ $bill->billing_month?->format('M Y') }}</td>
                                <td class="py-3 pr-4">PHP {{ number_format($bill->total_amount, 2) }}</td>
                                <td class="py-3 capitalize">{{ $bill->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-slate-500">No bills yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-950">Recent Maintenance</h2>
                <a href="{{ route('admin.maintenance-requests.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($recentRequests as $request)
                    <a href="{{ route('admin.maintenance-requests.show', $request) }}" class="block rounded-md border border-slate-200 p-3 hover:bg-slate-50">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-medium text-slate-900">Room {{ $request->room?->room_number }}</p>
                            <span class="text-xs capitalize text-slate-500">{{ $request->status }}</span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $request->description }}</p>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No maintenance requests yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
