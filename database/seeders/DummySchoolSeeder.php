<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\SuperAdmin\Application\Services\SchoolCreatorService;
use App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData;
use App\Models\Plan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DummySchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SchoolCreatorService $creatorService): void
    {
        $this->command->info('Creating UP Indian Dummy Schools Data...');

        // Verify we have active plans to attach to
        $plans = Plan::where('status', 'active')->get();
        if ($plans->isEmpty()) {
            $this->command->error('No active subscription plans found. Run DatabaseSeeder first.');
            return;
        }

        $freePlan = $plans->where('price', 0)->first() ?? $plans->first();
        $basicPlan = $plans->where('slug', 'basic-plan')->first() ?? $plans->first();
        $premiumPlan = $plans->where('slug', 'premium-plan')->first() ?? $plans->first();
        $enterprisePlan = $plans->where('slug', 'enterprise-plan')->first() ?? $plans->first();

        $schoolsData = [
            [
                'name' => 'Delhi Public School, Lucknow',
                'subdomain' => 'dps-lucknow',
                'udise_code' => '09270000001',
                'admin_email' => 'admin@dpslucknow.edu.in',
                'admin_password' => 'password123',
                'plan_id' => $enterprisePlan->id,
                'board' => 'CBSE',
                'address' => [
                    'address_line_1' => 'Sector 19, Indira Nagar',
                    'city' => 'Lucknow',
                    'state' => 'Uttar Pradesh',
                    'zip_code' => '226016',
                    'country' => 'India'
                ],
                'contact_info' => [
                    'phone' => '+91-522-2345678',
                    'website' => 'www.dpslucknow.com'
                ]
            ],
            [
                'name' => 'Saraswati Vidya Mandir, Kanpur',
                'subdomain' => 'svm-kanpur',
                'udise_code' => '09340000002',
                'admin_email' => 'principal@svmkanpur.in',
                'admin_password' => 'password123',
                'plan_id' => $premiumPlan->id,
                'board' => 'UP Board',
                'address' => [
                    'address_line_1' => 'Kidwai Nagar, Near South Ex',
                    'city' => 'Kanpur',
                    'state' => 'Uttar Pradesh',
                    'zip_code' => '208011',
                    'country' => 'India'
                ],
                'contact_info' => [
                    'phone' => '+91-512-4567890',
                    'website' => 'www.svmkanpur.in'
                ]
            ],
            [
                'name' => 'St. Mary\'s Convent, Prayagraj',
                'subdomain' => 'smc-prayagraj',
                'udise_code' => '09450000003',
                'admin_email' => 'admin@smcprayagraj.org',
                'admin_password' => 'password123',
                'plan_id' => $basicPlan->id,
                'board' => 'ICSE',
                'address' => [
                    'address_line_1' => '32 Thornhill Road, Civil Lines',
                    'city' => 'Prayagraj',
                    'state' => 'Uttar Pradesh',
                    'zip_code' => '211002',
                    'country' => 'India'
                ],
                'contact_info' => [
                    'phone' => '+91-532-2266880',
                    'website' => 'www.smcprayagraj.org'
                ]
            ],
            [
                'name' => 'Government Inter College, Varanasi',
                'subdomain' => 'gic-varanasi',
                'udise_code' => '09670000004',
                'admin_email' => 'headmaster@gicvaranasi.gov.in',
                'admin_password' => 'password123',
                'plan_id' => $freePlan->id,
                'board' => 'UP Board',
                'address' => [
                    'address_line_1' => 'Chaukaghat, Near Cantt',
                    'city' => 'Varanasi',
                    'state' => 'Uttar Pradesh',
                    'zip_code' => '221002',
                    'country' => 'India'
                ],
                'contact_info' => [
                    'phone' => '+91-542-2500001',
                    'website' => 'www.gicvaranasi.gov.in'
                ]
            ]
        ];

        foreach ($schoolsData as $data) {
            $this->command->info("Deploying School: {$data['name']}...");

            try {
                $dto = new StoreSchoolData(
                    name: $data['name'],
                    subdomain: $data['subdomain'],
                    udise_code: $data['udise_code'],
                    admin_email: $data['admin_email'],
                    admin_password: $data['admin_password'],
                    plan_id: $data['plan_id'],
                    address: $data['address'],
                    contact_info: $data['contact_info']
                );

                // This triggers SchoolCreatorService -> creates Tenant, DB, Admin User inside tenant & landlord
                $school = $creatorService->execute($dto);
                
                $school->update(['board' => $data['board']]);

                // Inject full feature data directly into this specific school
                $academicYearId = (string) Str::uuid();
                DB::table('academic_years')->insert([
                    'id' => $academicYearId,
                    'school_id' => $school->id,
                    'name' => '2025-2026',
                    'start_date' => '2025-04-01',
                    'end_date' => '2026-03-31',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $classes = ['Class IX', 'Class X', 'Class XI', 'Class XII'];
                foreach($classes as $cName) {
                    $classId = (string) Str::uuid();
                    DB::table('classes')->insert([
                        'id' => $classId,
                        'school_id' => $school->id,
                        'name' => $cName,
                        'slug' => Str::slug($cName),
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $sectionId = (string) Str::uuid();
                    DB::table('sections')->insert([
                        'id' => $sectionId,
                        'school_id' => $school->id,
                        'class_id' => $classId,
                        'name' => 'Section A',
                        'slug' => Str::slug('Section A'),
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    for($i=1; $i<=5; $i++) {
                        // First, create a Parent
                        $parentId = (string) Str::uuid();
                        DB::table('parents')->insert([
                            'id' => $parentId,
                            'school_id' => $school->id,
                            'first_name' => 'Parent of',
                            'last_name' => 'Student ' . $i,
                            'phone' => '9' . rand(100000000, 999999999),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        // Then, create the Student
                        DB::table('students')->insert([
                            'id' => (string) Str::uuid(),
                            'school_id' => $school->id,
                            'parent_id' => $parentId,
                            'class_id' => $classId,
                            'section_id' => $sectionId,
                            'academic_year_id' => $academicYearId,
                            'first_name' => 'Student ' . $i,
                            'last_name' => str_replace(' ', '', $cName),
                            'admission_number' => 'ADM-' . rand(1000, 9999),
                            'roll_number' => $i,
                            'gender' => $i % 2 == 0 ? 'female' : 'male',
                            'dob' => '2010-01-01',
                            'admission_date' => now()->format('Y-m-d'),
                            'status' => 'active',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                $this->command->info("Successfully provisioned: {$data['name']} with Board: {$data['board']}");
                
            } catch (\Exception $e) {
                $this->command->error("Failed to deploy {$data['name']}: " . $e->getMessage());
            }
        }

        $this->command->info('Finished seeding all Indian UP UP Board / CBSE / ICSE schools! Full Feature Data injected successfully.');
    }
}
