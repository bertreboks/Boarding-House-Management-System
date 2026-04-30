@extends('layouts.app')

@section('title', 'Tenant Dashboard')
@section('page-title', 'Tenant Dashboard')

@section('content')
    @if (! $tenant)
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @if ($approvalPending ?? false)
                <h2 class="font-semibold text-slate-950">Waiting for admin approval</h2>
                <p class="mt-2 text-sm text-slate-600">Your registration was received. The owner/admin must approve it before your tenant record and portal access are activated.</p>
            @else
                <h2 class="font-semibold text-slate-950">Account not linked yet</h2>
                <p class="mt-2 text-sm text-slate-600">Your login account is approved but is not linked to a tenant record. Ask the owner/admin to check Tenant Management.</p>
            @endif
        </div>
    @else
        <div class="mb-6 rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Assigned room</p>
            <p class="mt-1 text-xl font-bold text-slate-950">{{ $tenant->room ? 'Room '.$tenant->room->room_number : 'Unassigned' }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200"><p class="text-xs uppercase text-slate-500">Pending Bills</p><p class="mt-2 text-2xl font-bold">{{ $stats['pending_bills'] }}</p></div>
            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200"><p class="text-xs uppercase text-slate-500">Total Balance</p><p class="mt-2 text-2xl font-bold">PHP {{ number_format($stats['total_balance'], 2) }}</p></div>
            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200"><p class="text-xs uppercase text-slate-500">Total Paid</p><p class="mt-2 text-2xl font-bold">PHP {{ number_format($stats['total_paid'], 2) }}</p></div>
            <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200"><p class="text-xs uppercase text-slate-500">Open Requests</p><p class="mt-2 text-2xl font-bold">{{ $stats['open_requests'] }}</p></div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-950">My Recent Bills</h2>
                    <a href="{{ route('tenant.bills.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
                </div>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($recentBills as $bill)
                        <a href="{{ route('tenant.bills.show', $bill) }}" class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span>{{ $bill->billing_month?->format('F Y') }}</span>
                            <span>PHP {{ number_format($bill->balance, 2) }} balance</span>
                        </a>
                    @empty
                        <p class="py-3 text-sm text-slate-500">No bills yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-950">My Maintenance Requests</h2>
                    <a href="{{ route('tenant.maintenance-requests.create') }}" class="text-sm font-medium text-slate-700 hover:underline">File request</a>
                </div>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($recentRequests as $request)
                        <a href="{{ route('tenant.maintenance-requests.show', $request) }}" class="block py-3 text-sm">
                            <span class="font-medium capitalize">{{ $request->status }}</span>
                            <p class="text-slate-500">{{ $request->description }}</p>
                        </a>
                    @empty
                        <p class="py-3 text-sm text-slate-500">No maintenance requests yet.</p>
                    @endforelse
                </div>
            </section>
        </div>
    @endif
@endsection
