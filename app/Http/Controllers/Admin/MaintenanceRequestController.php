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

    public function store(StoreMaintenanceRequest $request)
    {
        $maintenanceRequest = MaintenanceRequest::create($request->validated());

        return redirect()
            ->route('admin.maintenance-requests.show', $maintenanceRequest)
            ->with('success', 'Maintenance request created successfully.');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->load(['tenant', 'room']);

        return view('admin.maintenance-requests.show', compact('maintenanceRequest'));
    }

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

    public function update(UpdateMaintenanceRequest $request, MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->update($request->validated());

        return redirect()
            ->route('admin.maintenance-requests.show', $maintenanceRequest)
            ->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();

        return redirect()->route('admin.maintenance-requests.index')->with('success', 'Maintenance request deleted successfully.');
    }
}
