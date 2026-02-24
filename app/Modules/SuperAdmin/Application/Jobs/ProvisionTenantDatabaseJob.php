<?php

namespace App\Modules\SuperAdmin\Application\Jobs;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProvisionTenantDatabaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly Tenant $tenant,
        public readonly string $adminEmail,
        public readonly string $adminPassword
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Execute the entire closure within the isolated Tenant's database connection
        $this->tenant->run(function () {
            
            // 1. Seed Core Roles
            $adminRole = Role::firstOrCreate(['name' => 'School Admin', 'guard_name' => 'web']);
            Role::firstOrCreate(['name' => 'Teacher', 'guard_name' => 'web']);
            Role::firstOrCreate(['name' => 'Student', 'guard_name' => 'web']);
            Role::firstOrCreate(['name' => 'Parent', 'guard_name' => 'web']);

            // 2. Assign Core Modules Permissions (Examples)
            $permissions = [
                'manage academics',
                'manage fees',
                'manage students',
                'view reports'
            ];

            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            }

            // Sync all to Admin
            $adminRole->syncPermissions(Permission::all());

            // 3. Create the Default School Administrator User
            $adminUser = User::create([
                'name' => 'School Administrator',
                'email' => $this->adminEmail,
                'password' => Hash::make($this->adminPassword),
                // Since this is the initial admin, we assign them to this specific tenant's school record context if needed,
                // but since they exist INSIDE the tenant DB, they are already isolated.
            ]);

            // 4. Assign Role
            $adminUser->assignRole($adminRole);
        });
    }
}
