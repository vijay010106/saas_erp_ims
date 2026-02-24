<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;
use App\Models\Module;
use App\Models\School;
use App\Models\Subscription;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Modules
        $modules = [
            ['name' => 'Academic Management', 'slug' => 'academic'],
            ['name' => 'Student Management', 'slug' => 'student'],
            ['name' => 'Fees Management', 'slug' => 'fees'],
            ['name' => 'Exam Management', 'slug' => 'exam'],
            ['name' => 'Attendance Management', 'slug' => 'attendance'],
        ];

        foreach ($modules as $m) {
            Module::updateOrCreate(['slug' => $m['slug']], $m);
        }

        // Create Plans
        $basic = Plan::updateOrCreate(['slug' => 'basic'], [
            'name' => 'Basic Plan',
            'price' => 49.99,
            'duration_type' => 'monthly',
            'student_limit' => 200,
            'teacher_limit' => 20,
            'status' => 'active',
        ]);

        $premium = Plan::updateOrCreate(['slug' => 'premium'], [
            'name' => 'Premium Plan',
            'price' => 99.99,
            'duration_type' => 'monthly',
            'student_limit' => 500,
            'teacher_limit' => 50,
            'status' => 'active',
        ]);

        // Create a School
        $school = School::updateOrCreate(['slug' => 'demo-school'], [
            'name' => 'Demo International School',
            'status' => 'active',
            'plan_id' => $premium->id,
            'subscription_end_date' => now()->addMonth(),
        ]);

        // Assign Modules to School
        $moduleIds = Module::pluck('id')->toArray();
        $school->modules()->sync($moduleIds);

        // Create a Subscription
        Subscription::create([
            'school_id' => $school->id,
            'plan_id' => $premium->id,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'amount' => 99.99,
            'status' => 'active',
        ]);
    }
}
