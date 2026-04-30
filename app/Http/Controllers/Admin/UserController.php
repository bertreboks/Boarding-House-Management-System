<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('tenant')->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create', ['user' => new User(['role' => 'tenant'])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'tenant'])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => Hash::make($data['password']),
                'tenant_approved_at' => $data['role'] === 'tenant' ? now() : null,
            ]);

            if ($user->isTenant()) {
                $this->createOrLinkTenantRecord($user);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'User account created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('tenant.room');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(['admin', 'tenant'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'tenant_approved_at' => $data['role'] === 'tenant' && $user->tenant_approved_at === null ? now() : ($data['role'] === 'tenant' ? $user->tenant_approved_at : null),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        DB::transaction(function () use ($user, $payload, $data) {
            $user->update($payload);

            if ($data['role'] === 'tenant' && $user->tenant_approved_at !== null) {
                $this->createOrLinkTenantRecord($user->refresh());
            }
        });

        return redirect()->route('admin.users.show', $user)->with('success', 'User account updated successfully.');
    }

    public function approveTenant(User $user)
    {
        if (! $user->isTenant()) {
            return back()->with('error', 'Only tenant users can be approved as tenants.');
        }

        DB::transaction(function () use ($user) {
            $this->createOrLinkTenantRecord($user);
            $user->forceFill(['tenant_approved_at' => now()])->save();
        });

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Tenant registration approved and linked to a tenant record.');
    }

    private function createOrLinkTenantRecord(User $user): void
    {
        if ($user->tenant) {
            return;
        }

        $tenant = Tenant::where('email', $user->email)->first();

        if ($tenant && $tenant->user_id && (int) $tenant->user_id !== (int) $user->id) {
            abort(422, 'A tenant record with this email is already linked to another user.');
        }

        if ($tenant) {
            $tenant->update(['user_id' => $user->id]);

            return;
        }

        Tenant::create([
            'user_id' => $user->id,
            'room_id' => null,
            'full_name' => $user->name,
            'contact_number' => 'Pending update',
            'email' => $user->email,
            'emergency_contact' => 'Pending update',
            'valid_id_reference' => null,
            'move_in_date' => today(),
            'status' => 'reserved',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account while logged in.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User account deleted successfully.');
    }
}
