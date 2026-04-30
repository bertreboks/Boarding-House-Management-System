<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class TenantDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if (! $request->user()->isApprovedTenant()) {
            return view('tenant.dashboard', ['tenant' => null, 'approvalPending' => true]);
        }

        $tenant = $request->user()->tenant()->with('room')->first();

        if (! $tenant) {
            return view('tenant.dashboard', ['tenant' => null, 'approvalPending' => false]);
        }

        Bill::where('tenant_id', $tenant->id)
            ->where('due_date', '<', today())
            ->where('status', '!=', 'paid')
            ->get()
            ->each
            ->updatePaymentStatus();

        $stats = [
            'pending_bills' => $tenant->bills()->whereIn('status', ['pending', 'overdue'])->count(),
            'total_balance' => $tenant->bills()->with('payments')->get()->sum('balance'),
            'total_paid' => $tenant->payments()->sum('amount'),
            'open_requests' => $tenant->maintenanceRequests()->whereIn('status', ['submitted', 'in-progress'])->count(),
        ];

        $recentBills = $tenant->bills()->with('payments')->latest('billing_month')->limit(5)->get();
        $recentRequests = MaintenanceRequest::with('room')
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('tenant.dashboard', compact('tenant', 'stats', 'recentBills', 'recentRequests'));
    }
}
