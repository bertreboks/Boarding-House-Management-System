<?php

use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaintenanceRequestController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Tenant\TenantBillController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantMaintenanceRequestController;
use App\Http\Controllers\Tenant\TenantPaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('tenant.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('rooms', RoomController::class);
        Route::resource('tenants', TenantController::class);
        Route::post('bills/generate-monthly', [BillController::class, 'generateMonthly'])->name('bills.generate');
        Route::resource('bills', BillController::class);
        Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('maintenance-requests', MaintenanceRequestController::class)
            ->parameters(['maintenance-requests' => 'maintenanceRequest']);
        Route::patch('users/{user}/approve-tenant', [UserController::class, 'approveTenant'])->name('users.approve-tenant');
        Route::resource('users', UserController::class);
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/tenants/export', [ReportController::class, 'exportTenants'])->name('reports.tenants.export');
        Route::get('reports/billing/export', [ReportController::class, 'exportBilling'])->name('reports.billing.export');
    });

Route::middleware(['auth', 'role:tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {
        Route::get('/dashboard', TenantDashboardController::class)->name('dashboard');
        Route::get('bills', [TenantBillController::class, 'index'])->name('bills.index');
        Route::get('bills/{bill}', [TenantBillController::class, 'show'])->name('bills.show');
        Route::get('payments', [TenantPaymentController::class, 'index'])->name('payments.index');
        Route::get('maintenance-requests', [TenantMaintenanceRequestController::class, 'index'])->name('maintenance-requests.index');
        Route::get('maintenance-requests/create', [TenantMaintenanceRequestController::class, 'create'])->name('maintenance-requests.create');
        Route::post('maintenance-requests', [TenantMaintenanceRequestController::class, 'store'])->name('maintenance-requests.store');
        Route::get('maintenance-requests/{maintenanceRequest}', [TenantMaintenanceRequestController::class, 'show'])->name('maintenance-requests.show');
    });
