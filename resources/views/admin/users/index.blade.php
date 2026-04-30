@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users')
@section('page-actions')
    <a href="{{ route('admin.users.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Add User</a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Approval</th>
                    <th class="px-4 py-3">Tenant Record</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3 capitalize">{{ $user->role }}</td>
                        <td class="px-4 py-3">
                            @if ($user->isTenant())
                                @if ($user->isApprovedTenant())
                                    <span class="rounded-md border border-slate-300 px-2 py-1 text-xs font-semibold">Approved</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.approve-tenant', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="rounded-md bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">Approve Tenant</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs text-slate-500">Admin</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $user->tenant?->full_name ?? 'Not linked' }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.users.show', $user) }}" class="font-medium text-slate-800 hover:underline">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
