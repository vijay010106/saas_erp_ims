<?php

namespace App\Modules\SuperAdmin\Application\Services;

use App\Models\School;
use App\Models\Tenant;
use App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData;
use App\Modules\SuperAdmin\Application\Jobs\ProvisionTenantDatabaseJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SchoolCreatorService
{
    /**
     * Executes the orchestration required to spawn a new School Tenant Database, 
     * configure its domain, and map it to the Central Application Landlord schema.
     */
    public function execute(StoreSchoolData $dto): School
    {
        return DB::transaction(function () use ($dto) {
            
            // 1. Create the School Record in Landlord DB
            $school = School::create([
                'name' => $dto->name,
                'slug' => Str::slug($dto->name) . '-' . strtolower(Str::random(4)), // ensure unique
                'udise_code' => $dto->udise_code,
                'plan_id' => $dto->plan_id,
                'status' => 'trial',
                'address' => json_encode($dto->address),
                'contact_info' => json_encode($dto->contact_info),
            ]);

            // 2. Create the Central (Landlord) User Record for Global Login
            $centralAdmin = \App\Models\User::create([
                'school_id' => $school->id,
                'name' => trim($dto->admin_first_name . ' ' . $dto->admin_last_name),
                'email' => $dto->admin_email,
                'password' => \Illuminate\Support\Facades\Hash::make($dto->admin_password),
                'email_verified_at' => now(),
            ]);

            // Assign the landlord role
            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'school-admin', 'guard_name' => 'web']);
            $centralAdmin->assignRole($role);

            return $school;
        });
    }
}
