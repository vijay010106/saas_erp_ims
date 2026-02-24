<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Start impersonating a School Admin.
     */
    public function impersonate(School $school)
    {
        // Require the user to have super-admin privileges
        if (!Auth::user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized action.');
        }

        // Find the primary school admin for the requested school (bypass any active scopes)
        $schoolAdmin = User::withoutGlobalScopes()
            ->where('school_id', $school->id)
            ->whereHas('roles', function($q) {
                $q->where('name', 'school-admin');
            })
            ->first();

        if (!$schoolAdmin) {
            return redirect()->back()->with('error', 'No School Admin account found for this school.');
        }

        // Store the original Super Admin ID in the session
        session(['impersonator_id' => Auth::id()]);

        // Log out the Super Admin and log in as the School Admin
        Auth::logout();
        Auth::login($schoolAdmin);

        // Set school_id in session to activate tenant scopes
        session(['school_id' => $schoolAdmin->school_id]);
        session(['impersonating' => true]); // Helpful for UI banners

        // Redirect to the tenant dashboard
        return redirect()->route('dashboard.admin');
    }

    /**
     * Stop impersonating and return to the Super Admin session.
     */
    public function stopImpersonating()
    {
        // Ensure there is an impersonator session
        if (!session()->has('impersonator_id')) {
            abort(403, 'No active impersonation session found.');
        }

        // Find the original Super Admin user (bypass any active tenant scope)
        $superAdmin = User::withoutGlobalScopes()->find(session('impersonator_id'));

        if (!$superAdmin) {
            Auth::logout();
            session()->flush();
            return redirect()->route('login')->with('error', 'Original session invalid. Please log in again.');
        }

        // Log out the School Admin and log back in as the Super Admin
        Auth::logout();
        Auth::login($superAdmin);

        // Clear the impersonator session tracking and tenant context
        session()->forget('impersonator_id');
        session()->forget('school_id');
        session()->forget('impersonating');

        // Redirect back to the School Management list
        return redirect()->route('superadmin.schools.index')->with('success', 'Impersonation ended. Welcome back, Super Admin.');
    }
}
