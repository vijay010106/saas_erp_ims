<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StaffController extends Controller
{
    /**
     * Display a listing of the super admin staff.
     */
    public function index()
    {
        // Get users that do NOT belong to any tenant school and have a global role
        $staff = User::whereNull('school_id')
            ->whereHas('roles', function($q) {
                // Fetching all internal staff roles
                $q->whereIn('name', ['super-admin', 'support-staff', 'sales-team', 'accountant', 'developer']);
            })
            ->with('roles')
            ->paginate(15);

        return view('superadmin.roles.staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $roles = Role::whereIn('name', ['super-admin', 'support-staff', 'sales-team', 'accountant', 'developer'])->get();
        return view('superadmin.roles.staff.create', compact('roles'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|exists:roles,name'
        ]);

        $user = User::create([
            'school_id' => null, // Strictly an internal system user
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member account created and role assigned successfully.');
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(User $staff)
    {
        // Prevent editing Tenant users through this panel
        if ($staff->school_id !== null) {
            return redirect()->route('superadmin.staff.index')->with('error', 'Cannot edit tenant users in the global Staff manager.');
        }

        $roles = Role::whereIn('name', ['super-admin', 'support-staff', 'sales-team', 'accountant', 'developer'])->get();
        return view('superadmin.roles.staff.edit', compact('staff', 'roles'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, User $staff)
    {
        if ($staff->school_id !== null) {
            return redirect()->route('superadmin.staff.index')->with('error', 'Cannot edit tenant users in the global Staff manager.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$staff->id,
            'role' => 'required|exists:roles,name',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $staff->name = $validated['name'];
        $staff->email = $validated['email'];

        if (!empty($validated['password'])) {
            $staff->password = Hash::make($validated['password']);
        }

        $staff->save();
        $staff->syncRoles([$validated['role']]);

        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(User $staff)
    {
        // Prevent super admin suicide
        if (auth()->id() === $staff->id) {
            return redirect()->route('superadmin.staff.index')->with('error', 'You cannot delete yourself.');
        }

        if ($staff->school_id !== null) {
            return redirect()->route('superadmin.staff.index')->with('error', 'Cannot delete tenant users from the global Staff manager.');
        }

        $staff->delete();
        return redirect()->route('superadmin.staff.index')->with('success', 'Staff member account successfully deleted.');
    }
}
