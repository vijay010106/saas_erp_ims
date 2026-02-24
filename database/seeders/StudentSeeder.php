<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use App\Models\Student;
use App\Modules\Academics\Domain\Models\AcademicYear;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('slug', 'demo-school')->first();

        if (!$school) {
            return;
        }

        // Set school_id in session for tenancy scope during seeding
        session(['school_id' => $school->id]);

        $academicYear = AcademicYear::where('school_id', $school->id)->where('is_active', true)->first();
        $classes = SchoolClass::where('school_id', $school->id)->get();

        if (!$school || !$academicYear || $classes->isEmpty()) {
            return;
        }

        foreach ($classes as $class) {
            $sections = Section::where('class_id', $class->id)->get();
            foreach ($sections as $section) {
                // Create 10 students per section
                for ($i = 1; $i <= 10; $i++) {
                    $firstName = ['Alice', 'Bob', 'Charlie', 'David', 'Eva', 'Frank', 'Grace', 'Hannah', 'Ivan', 'John'][$i-1];
                    $lastName = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'][$i-1];
                    
                    Student::updateOrCreate([
                        'school_id' => $school->id,
                        'email' => strtolower($firstName . '.' . $lastName . '.' . $class->id . $section->id . '@example.com'),
                    ], [
                        'class_id' => $class->id,
                        'section_id' => $section->id,
                        'academic_year_id' => $academicYear->id,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'admission_number' => 'ADM-' . $class->id . '-' . $section->id . '-' . $i,
                        'roll_number' => $i,
                        'gender' => ['male', 'female'][rand(0, 1)],
                        'dob' => now()->subYears(rand(6, 15))->format('Y-m-d'),
                        'admission_date' => now()->subMonths(rand(1, 12))->format('Y-m-d'),
                        'status' => 'active',
                    ]);
                }
            }
        }

        // Clear session after seeding
        session()->forget('school_id');
    }
}
