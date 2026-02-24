<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class GlobalRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define Permissions
        $permissions = [
            // Schools
            'view-schools', 'create-schools', 'update-schools', 'delete-schools', 'export-schools',
            // Plans
            'view-plans', 'create-plans', 'update-plans', 'delete-plans',
            // Subscriptions
            'view-subscriptions', 'update-subscriptions', 'delete-subscriptions', 'export-subscriptions',
            // Invoices
            'view-invoices', 'update-invoices', 'export-invoices',
            // Coupons
            'view-coupons', 'create-coupons', 'update-coupons', 'delete-coupons',
            // Modules
            'view-modules', 'update-modules',
            // Staff
            'view-staff', 'create-staff', 'update-staff', 'delete-staff',
            // Settings
            'manage-settings'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Create Global Roles (or fetch existing)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $supportStaff = Role::firstOrCreate(['name' => 'support-staff']);
        $salesTeam = Role::firstOrCreate(['name' => 'sales-team']);
        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $developer = Role::firstOrCreate(['name' => 'developer']);

        // 3. Assign Permissions to Roles
        
        // Super Admin gets EVERYTHING
        $superAdmin->syncPermissions(Permission::all());

        // Support Staff: View & light updates
        $supportStaff->syncPermissions([
            'view-schools', 'view-plans', 'view-subscriptions', 'view-invoices', 'view-coupons', 'view-modules',
            'update-schools'
        ]);

        // Sales Team: Manage schools, subscriptions, coupons
        $salesTeam->syncPermissions([
            'view-schools', 'create-schools', 'update-schools', 'export-schools',
            'view-plans',
            'view-subscriptions', 'update-subscriptions', 'export-subscriptions',
            'view-coupons', 'create-coupons', 'update-coupons'
        ]);

        // Accountant: Invoices and Billing
        $accountant->syncPermissions([
            'view-schools',
            'view-subscriptions', 'export-subscriptions',
            'view-invoices', 'update-invoices', 'export-invoices',
            'view-plans', 'view-coupons'
        ]);

        // Developer: Full access but restricted from staff/settings maybe (Or just full)
        $developer->syncPermissions(Permission::all());
    }
}
