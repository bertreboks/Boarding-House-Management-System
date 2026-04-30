<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardingHouseAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_tenant_module_pages_render(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $tenant = User::where('email', 'tenant@example.com')->firstOrFail();

        foreach ([
            route('admin.dashboard'),
            route('admin.rooms.index'),
            route('admin.tenants.index'),
            route('admin.bills.index'),
            route('admin.payments.index'),
            route('admin.maintenance-requests.index'),
            route('admin.reports.index'),
            route('admin.users.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        foreach ([
            route('tenant.dashboard'),
            route('tenant.bills.index'),
            route('tenant.payments.index'),
            route('tenant.maintenance-requests.index'),
        ] as $url) {
            $this->actingAs($tenant)->get($url)->assertOk();
        }
    }

    public function test_admin_can_approve_pending_tenant_registration(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $pendingUser = User::create([
            'name' => 'Pending Tenant',
            'email' => 'pending@example.com',
            'password' => 'password',
            'role' => 'tenant',
            'tenant_approved_at' => null,
        ]);

        $this->actingAs($pendingUser)
            ->get(route('tenant.dashboard'))
            ->assertOk()
            ->assertSee('Waiting for admin approval');

        $this->actingAs($admin)
            ->patch(route('admin.users.approve-tenant', $pendingUser))
            ->assertRedirect(route('admin.users.show', $pendingUser));

        $pendingUser->refresh();

        $this->assertNotNull($pendingUser->tenant_approved_at);
        $this->assertDatabaseHas('tenants', [
            'user_id' => $pendingUser->id,
            'email' => 'pending@example.com',
            'status' => 'reserved',
        ]);
    }

    public function test_admin_can_view_and_edit_tenants_and_users(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $tenantUser = User::where('email', 'tenant@example.com')->firstOrFail();
        $tenant = $tenantUser->tenant()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.tenants.show', $tenant))->assertOk();
        $this->actingAs($admin)->get(route('admin.tenants.edit', $tenant))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.show', $tenantUser))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $tenantUser))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $tenantUser), [
                'name' => $tenantUser->name,
                'email' => $tenantUser->email,
                'role' => 'tenant',
                'password' => null,
                'password_confirmation' => null,
            ])
            ->assertRedirect(route('admin.users.show', $tenantUser));
    }
}
