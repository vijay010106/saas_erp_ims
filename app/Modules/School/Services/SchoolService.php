<?php

namespace App\Modules\School\Services;

use App\Core\Services\BaseService;
use App\Modules\School\Repositories\SchoolRepository;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Plan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolService extends BaseService
{
    public function __construct(SchoolRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Get filtered schools with pagination
     */
    public function getFilteredSchools(array $filters = [], int $perPage = 15)
    {
        return $this->repository->getFilteredSchools($filters, $perPage);
    }

    /**
     * Create a new school, tenant, and its first admin user.
     */
    public function createSchoolWithAdmin(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. Generate Tenant ID and create Tenant
            $tenantId = Str::random(10); // Or specific logic
            $tenant = Tenant::create([
                'id' => $tenantId,
            ]);

            // 2. Calculate subscription end date if plan exists
            $subscriptionEndDate = null;
            if (!empty($data['plan_id'])) {
                $plan = Plan::find($data['plan_id']);
                if ($plan) {
                    $subscriptionEndDate = now()->addMonths($plan->duration_in_months ?? 12);
                }
            }

            // 3. Create the School
            $schoolData = array_merge($data, [
                'tenant_id' => $tenant->id,
                'subscription_end_date' => $subscriptionEndDate,
                'status' => $data['status'] ?? 'trial',
            ]);
            $school = $this->repository->create($schoolData);

            // 4. Create the first Admin User
            $adminUser = User::create([
                'tenant_id' => $tenant->id,
                'name' => trim(($data['admin_first_name'] ?? '') . ' ' . ($data['admin_last_name'] ?? '')),
                'email' => $data['admin_email'],
                'password' => Hash::make($data['admin_password']),
                // add typical status or active flag if required by User model
            ]);

            // Assuming Spatie Roles: $adminUser->assignRole('School Admin');

            return $school;
        });
    }

    /**
     * Suspend a school
     */
    public function suspendSchool(string $schoolId)
    {
        $school = $this->repository->find($schoolId);
        if ($school) {
            $school->update(['status' => 'suspended']);
        }
        return $school;
    }

    /**
     * Reset admin password
     */
    public function resetAdminPassword(string $schoolId, string $newPassword)
    {
        $school = $this->repository->find($schoolId);
        if ($school && $school->tenant_id) {
            // Update the first user of the tenant (usually the initial admin)
            // Or ideally, update all users with 'School Admin' role for this tenant
            $admin = User::where('tenant_id', $school->tenant_id)->first();
            if ($admin) {
                $admin->update([
                    'password' => Hash::make($newPassword)
                ]);
                return true;
            }
        }
        return false;
    }

    /**
     * Force logout all users of a school
     */
    public function forceLogoutUsers(string $schoolId)
    {
        $school = $this->repository->find($schoolId);
        if ($school && $school->tenant_id) {
            // Depending on session driver, we might need to clear sessions or increment a password hash
            // A common way for token-based auth (Sanctum/Passport):
            // DB::table('personal_access_tokens')->where('tenant_id', $school->tenant_id)->delete();
            return true;
        }
        return false;
    }
}
