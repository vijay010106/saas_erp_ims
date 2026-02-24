<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use Illuminate\Support\Str;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('slug', 'demo-school')->first();

        if (!$school) {
            return;
        }

        // Set school_id in session for tenancy scope during seeding
        session(['school_id' => $school->id]);

        // Academic Year
        AcademicYear::updateOrCreate(['school_id' => $school->id, 'name' => '2025-2026'], [
            'start_date' => '2025-04-01',
            'end_date' => '2026-03-31',
            'is_active' => true,
        ]);

        // Classes and Sections
        $classes = ['Grade 1', 'Grade 2', 'Grade 3'];
        $sections = ['A', 'B', 'C'];

        foreach ($classes as $cName) {
            $class = SchoolClass::updateOrCreate([
                'school_id' => $school->id,
                'name' => $cName,
            ], [
                'slug' => Str::slug($cName),
            ]);

            foreach ($sections as $sName) {
                Section::updateOrCreate([
                    'school_id' => $school->id,
                    'class_id' => $class->id,
                    'name' => $sName,
                ], [
                    'slug' => Str::slug($sName),
                ]);
            }
        }

        // Clear session after seeding
        session()->forget('school_id');
    }
}
