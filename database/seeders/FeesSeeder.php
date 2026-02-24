<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\FeeGroup;
use App\Models\FeeType;
use App\Models\FeeMaster;
use App\Modules\Academics\Domain\Models\AcademicYear;
use Illuminate\Support\Str;

class FeesSeeder extends Seeder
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

        // Fee Groups
        $groups = ['Monthly Fees', 'Annual Fees', 'Library Fees'];
        foreach ($groups as $gName) {
            $group = FeeGroup::updateOrCreate([
                'school_id' => $school->id,
                'name' => $gName,
            ], [
                'slug' => Str::slug($gName),
            ]);
        }

        // Fee Types
        $types = ['Tuition Fee', 'Admission Fee', 'Transportation Fee'];
        foreach ($types as $tName) {
            $type = FeeType::updateOrCreate([
                'school_id' => $school->id,
                'name' => $tName,
            ], [
                'slug' => Str::slug($tName),
            ]);
        }

        // Fee Master
        $monthlyGroup = FeeGroup::where('name', 'Monthly Fees')->first();
        $tuitionType = FeeType::where('name', 'Tuition Fee')->first();

        FeeMaster::updateOrCreate([
            'school_id' => $school->id,
            'fee_group_id' => $monthlyGroup->id,
            'fee_type_id' => $tuitionType->id,
            'academic_year_id' => $academicYear->id,
        ], [
            'amount' => 1500.00,
            'due_date' => now()->addDays(15),
        ]);

        // Clear session after seeding
        session()->forget('school_id');
    }
}
