<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\Student;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Mark;
use Illuminate\Support\Str;

class ReportsSeeder extends Seeder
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
        $students = Student::where('school_id', $school->id)->get();

        if (!$school || !$academicYear || $students->isEmpty()) {
            return;
        }

        // Subjects for marking
        $subjects = ['Mathematics', 'Science', 'English', 'History', 'Geography'];

        // Attendance Data (Last 30 days)
        foreach ($students as $student) {
            for ($d = 0; $d < 30; $d++) {
                Attendance::updateOrCreate([
                    'school_id' => $school->id,
                    'student_id' => $student->id,
                    'date' => now()->subDays($d)->format('Y-m-d'),
                ], [
                    'academic_year_id' => $academicYear->id,
                    'status' => ['present', 'present', 'present', 'present', 'absent', 'late'][rand(0, 5)],
                ]);
            }
        }

        // Exam Data
        $exam = Exam::updateOrCreate([
            'school_id' => $school->id,
            'name' => 'Annual Examination',
        ], [
            'academic_year_id' => $academicYear->id,
            'start_date' => now()->subMonths(2),
            'end_date' => now()->subMonths(2)->addDays(14),
            'status' => 'completed',
        ]);

        // Marks Data for multiple subjects
        foreach ($students as $student) {
            foreach ($subjects as $subject) {
                Mark::updateOrCreate([
                    'school_id' => $school->id,
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'subject_name' => $subject,
                ], [
                    'marks_obtained' => rand(25, 100),
                    'total_marks' => 100,
                ]);
            }
        }

        // Clear session after seeding
        session()->forget('school_id');
    }
}
