@extends('layouts.app')

@section('title', $user->name)
@section('page-title', $user->name)
@section('page-actions')
    @if ($user->isTenant() && ! $user->isApprovedTenant())
        <form method="POST" action="{{ route('admin.users.approve-tenant', $user) }}">
            @csrf
            @method('PATCH')
            <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Approve Tenant</button>
        </form>
    @endif
    <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white">Edit</a>
    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user account?')">
        @csrf
        @method('DELETE')
        <button class="rounded-md border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Delete</button>
    </form>
@endsection

@section('content')
    <section class="max-w-3xl rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $user->email }}</dd></div>
            <div><dt class="text-slate-500">Role</dt><dd class="font-medium capitalize">{{ $user->role }}</dd></div>
            <div><dt class="text-slate-500">Tenant Approval</dt><dd class="font-medium">{{ $user->isTenant() ? ($user->isApprovedTenant() ? 'Approved' : 'Pending approval') : 'Not required' }}</dd></div>
            <div><dt class="text-slate-500">Tenant Record</dt><dd class="font-medium">{{ $user->tenant?->full_name ?? 'Not linked' }}</dd></div>
            <div><dt class="text-slate-500">Room</dt><dd class="font-medium">{{ $user->tenant?->room?->room_number ?? 'Not assigned' }}</dd></div>
        </dl>
    </section>
@endsection
