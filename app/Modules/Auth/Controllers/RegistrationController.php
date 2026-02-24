<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RegistrationController extends Controller
{
    protected $schoolCreator;

    public function __construct(\App\Modules\SuperAdmin\Application\Services\SchoolCreatorService $schoolCreator)
    {
        $this->schoolCreator = $schoolCreator;
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('modules.auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Prepare Data for SchoolCreatorService
            $nameParts = explode(' ', trim($request->name), 2);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1] ?? 'Admin';

            // Find a default plan
            $plan = \App\Models\Plan::where('status', 'active')->first();
            if (!$plan) {
                $plan = \App\Models\Plan::create([
                    'name' => 'Trial Plan',
                    'slug' => 'trial-plan',
                    'price' => 0,
                    'duration_type' => 'monthly',
                    'status' => 'active',
                    'features' => ['all']
                ]);
            }

            $dto = new \App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData(
                name: $request->school_name,
                subdomain: \Illuminate\Support\Str::slug($request->school_name) . '-' . strtolower(\Illuminate\Support\Str::random(4)),
                udise_code: 'REG-' . strtoupper(\Illuminate\Support\Str::random(8)),
                admin_first_name: $firstName,
                admin_last_name: $lastName,
                admin_email: $request->email,
                admin_password: $request->password,
                plan_id: $plan->id,
                address: [],
                contact_info: []
            );

            // 2. Orchestrate Tenant Spawning
            $school = $this->schoolCreator->execute($dto);

            // 3. Login the newly created user (Central Account)
            $user = \App\Models\User::where('email', $request->email)->first();
            auth()->login($user);

            // 4. Set school context
            session(['school_id' => $school->id]);

            $dashboardUrl = url('/dashboard');
            return redirect()->to($dashboardUrl);
        });
    }
}
