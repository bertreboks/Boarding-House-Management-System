<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaintenanceRequest;
use App\Http\Requests\UpdateMaintenanceRequest;
use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $maintenanceRequests = MaintenanceRequest::with(['tenant', 'room'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->priority))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.maintenance-requests.index', [
            'maintenanceRequests' => $maintenanceRequests,
            'statuses' => MaintenanceRequest::STATUSES,
            'priorities' => MaintenanceRequest::PRIORITIES,
            'filters' => $request->only(['status', 'priority']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.maintenance-requests.create', [
            'maintenanceRequest' => new MaintenanceRequest(['status' => 'submitted', 'priority' => 'medium']),
            'tenants' => Tenant::with('room')->orderBy('full_name')->get(),
            'rooms' => Room::orderBy('room_number')->get(),
            'statuses' => MaintenanceRequest::STATUSES,
            'priorities' => MaintenanceRequest::PRIORITIES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMaintenanceRequest $request)
    {
        $maintenanceRequest = MaintenanceRequest::create($request->validated());

        return redirect()
            ->route('admin.maintenance-requests.show', $maintenanceRequest)
            ->with('success', 'Maintenance request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->load(['tenant', 'room']);

        return view('admin.maintenance-requests.show', compact('maintenanceRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        return view('admin.maintenance-requests.edit', [
            'maintenanceRequest' => $maintenanceRequest,
            'tenants' => Tenant::with('room')->orderBy('full_name')->get(),
            'rooms' => Room::orderBy('room_number')->get(),
            'statuses' => MaintenanceRequest::STATUSES,
            'priorities' => MaintenanceRequest::PRIORITIES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMaintenanceRequest $request, MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->update($request->validated());

        return redirect()
            ->route('admin.maintenance-requests.show', $maintenanceRequest)
            ->with('success', 'Maintenance request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();

        return redirect()->route('admin.maintenance-requests.index')->with('success', 'Maintenance request deleted successfully.');
    }
}
