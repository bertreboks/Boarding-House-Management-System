<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantRequest;
use App\Http\Requests\UpdateTenantRequest;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tenants = Tenant::with(['room', 'user'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('room_id'), fn ($query) => $query->where('room_id', $request->room_id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tenants.index', [
            'tenants' => $tenants,
            'rooms' => Room::orderBy('room_number')->get(),
            'statuses' => Tenant::STATUSES,
            'filters' => $request->only(['status', 'room_id', 'search']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tenants.create', [
            'tenant' => new Tenant(['status' => 'active', 'move_in_date' => today()]),
            'rooms' => Room::withCount('activeTenants')->orderBy('room_number')->get(),
            'users' => User::where('role', 'tenant')->whereDoesntHave('tenant')->orderBy('name')->get(),
            'statuses' => Tenant::STATUSES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTenantRequest $request)
    {
        $tenant = DB::transaction(function () use ($request) {
            $tenant = Tenant::create($request->validated());
            $tenant->room?->syncOccupancyStatus();

            return $tenant;
        });

        return redirect()->route('admin.tenants.show', $tenant)->with('success', 'Tenant record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant)
    {
        $tenant->load(['user', 'room', 'bills.payments', 'payments.bill', 'maintenanceRequests.room']);

        return view('admin.tenants.show', compact('tenant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', [
            'tenant' => $tenant,
            'rooms' => Room::withCount('activeTenants')->orderBy('room_number')->get(),
            'users' => User::where('role', 'tenant')
                ->where(function ($query) use ($tenant) {
                    $query->whereDoesntHave('tenant')
                        ->when($tenant->user_id, fn ($query) => $query->orWhere('id', $tenant->user_id));
                })
                ->orderBy('name')
                ->get(),
            'statuses' => Tenant::STATUSES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTenantRequest $request, Tenant $tenant)
    {
        DB::transaction(function () use ($request, $tenant) {
            $oldRoom = $tenant->room;

            $tenant->update($request->validated());
            $tenant->refresh();

            $oldRoom?->syncOccupancyStatus();
            $tenant->room?->syncOccupancyStatus();
        });

        return redirect()->route('admin.tenants.show', $tenant)->with('success', 'Tenant record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant)
    {
        $room = $tenant->room;
        $tenant->delete();
        $room?->syncOccupancyStatus();

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant record deleted successfully.');
    }
}
