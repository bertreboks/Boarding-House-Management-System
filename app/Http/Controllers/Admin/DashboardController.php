<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        Bill::where('due_date', '<', today())
            ->where('status', '!=', 'paid')
            ->get()
            ->each
            ->updatePaymentStatus();

        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();

        $stats = [
            'total_rooms' => $totalRooms,
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms' => $occupiedRooms,
            'maintenance_rooms' => Room::where('status', 'under maintenance')->count(),
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'occupancy_rate' => $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0,
            'monthly_revenue' => Payment::whereBetween('payment_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->sum('amount'),
            'overdue_payments' => Bill::where('status', 'overdue')->count(),
            'pending_maintenance' => MaintenanceRequest::whereIn('status', ['submitted', 'in-progress'])->count(),
            'pending_tenant_approvals' => User::where('role', 'tenant')->whereNull('tenant_approved_at')->count(),
        ];

        $recentBills = Bill::with(['tenant', 'room', 'payments'])
            ->latest()
            ->limit(5)
            ->get();

        $recentRequests = MaintenanceRequest::with(['tenant', 'room'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBills', 'recentRequests'));
    }
}
