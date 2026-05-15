<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'type', 'floor']);

        $rooms = Room::withCount('activeTenants')
            ->filter($filters)
            ->orderBy('floor')
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        $floors = Room::select('floor')->distinct()->orderBy('floor')->pluck('floor');

        return view('admin.rooms.index', [
            'rooms' => $rooms,
            'filters' => $filters,
            'floors' => $floors,
            'types' => Room::TYPES,
            'statuses' => Room::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.rooms.create', [
            'room' => new Room(['status' => 'available']),
            'types' => Room::TYPES,
            'statuses' => Room::STATUSES,
        ]);
    }

    public function store(StoreRoomRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room = Room::create($data);
        $room->syncOccupancyStatus();

        return redirect()->route('admin.rooms.show', $room)->with('success', 'Room created successfully.');
    }

    public function show(Room $room)
    {
        $room->load(['tenants' => fn ($query) => $query->latest(), 'bills.payments', 'maintenanceRequests.tenant']);

        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', [
            'room' => $room,
            'types' => Room::TYPES,
            'statuses' => Room::STATUSES,
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }

            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        } else {
            unset($data['photo']);
        }

        $room->update($data);
        $room->syncOccupancyStatus();

        return redirect()->route('admin.rooms.show', $room)->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->tenants()->exists() || $room->bills()->exists() || $room->maintenanceRequests()->exists()) {
            return back()->with('error', 'Room cannot be deleted while it has tenants, bills, or maintenance records.');
        }

        if ($room->photo) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully.');
    }
}
