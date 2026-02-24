<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Create Default Subscription Plans
        $plan = \App\Models\Plan::create([
            'name' => 'Free Trial',
            'slug' => 'free-trial',
            'price' => 0,
            'duration_type' => 'monthly',
            'student_limit' => 50,
            'teacher_limit' => 5,
            'storage_limit' => 100,
            'sms_credits' => 0,
            'features' => json_encode(['Basic Dashboard', 'Max 5 Teachers']),
            'status' => 'active',
        ]);

        \App\Models\Plan::create([
            'name' => 'Basic Plan',
            'slug' => 'basic-plan',
            'price' => 50000, // ₹500
            'duration_type' => 'monthly',
            'student_limit' => 500,
            'teacher_limit' => 20,
            'storage_limit' => 1024, // 1GB
            'sms_credits' => 100,
            'features' => json_encode(['Basic Dashboard', 'Standard Support']),
            'status' => 'active',
        ]);

        \App\Models\Plan::create([
            'name' => 'Premium Plan',
            'slug' => 'premium-plan',
            'price' => 150000, // ₹1500
            'duration_type' => 'monthly',
            'student_limit' => 2000,
            'teacher_limit' => 100,
            'storage_limit' => 5120, // 5GB
            'sms_credits' => 500,
            'features' => json_encode(['Advanced Reports', 'Priority Support', 'Custom Domain']),
            'status' => 'active',
        ]);

        \App\Models\Plan::create([
            'name' => 'Enterprise Plan',
            'slug' => 'enterprise-plan',
            'price' => 5000000, // ₹50000
            'duration_type' => 'yearly',
            'student_limit' => 10000,
            'teacher_limit' => 500,
            'storage_limit' => 51200, // 50GB
            'sms_credits' => 5000,
            'features' => json_encode(['Unlimited Everything', 'Dedicated Manager', 'API Access']),
            'status' => 'active',
        ]);

        // 1. Create Default School
        $school = School::create([
            'name' => 'Demo School',
            'slug' => 'demo-school',
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        // 1.5 Create All System Modules (Add-ons)
        $defaultModules = [
            'Academics' => 'Core academic management including classes, sections, and subjects.',
            'Attendance' => 'Track student and staff daily attendance.',
            'Fees' => 'Comprehensive fee collection and receipt generation.',
            'Exams' => 'Manage examinations, grading, and report cards.',
            'HR' => 'Staff payroll, leave management, and employee records.',
            'Library' => 'Book inventory, issuing, and returning system.',
            'Transport' => 'Manage vehicles, routes, and transportation fees.',
            'Hostel' => 'Dormitory room allocation and hostel fee management.',
            'Inventory' => 'Manage school assets, stock, and suppliers.',
            'Communication' => 'Send SMS, Email, and Push Notifications.',
            'Online Classes' => 'Live virtual classrooms integration.',
            'Homework' => 'Assign and track daily student homework.',
            'Events' => 'School calendar, events, and holidays schedule.',
            'Alumni' => 'Manage alumni network and events.',
            'Analytics' => 'Advanced data analytics and graphical reports.',
            'AI Features' => 'AI driven insights, automated grading, and smart assistants.',
            'Multi Language' => 'Support for multiple regional and international languages.'
        ];

        $moduleIds = [];
        foreach ($defaultModules as $modName => $modDesc) {
            $m = \App\Models\Module::create([
                'name' => $modName,
                'slug' => \Illuminate\Support\Str::slug($modName),
                'description' => $modDesc,
                'status' => 'active',
                'is_beta' => in_array($modName, ['AI Features', 'Online Classes', 'Analytics']),
                'version' => '1.0.0',
            ]);
            $moduleIds[] = $m->id;
        }

        // Assign all modules to the demo school by default
        $school->modules()->sync($moduleIds);

        // Clear session after seeding tenant part
        session()->forget('school_id');

        // 2. Call Global Role Seeder (which handles Roles & Permissions generation)
        $this->call(GlobalRoleSeeder::class);

        $schoolAdminRole = Role::firstOrCreate(['name' => 'school-admin']);
        Permission::firstOrCreate(['name' => 'manage-students']);
        Permission::firstOrCreate(['name' => 'manage-teachers']);
        $schoolAdminRole->givePermissionTo(['manage-students', 'manage-teachers']);

        // 3. Create Super Admin User
        $superAdmin = User::create([
            'school_id' => null,
            'name' => 'Super Admin',
            'email' => 'vijay8005297446@gmail.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');

        // 4. Create School Admin User
        $admin = User::create([
            'school_id' => $school->id,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $admin->assignRole($schoolAdminRole);

        // Clear session after seeding
        session()->forget('school_id');
    }
}
