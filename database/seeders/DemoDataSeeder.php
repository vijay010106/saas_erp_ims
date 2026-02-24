<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\SchoolParent;
use App\Models\FeeGroup;
use App\Models\FeeType;
use App\Models\FeeMaster;
use App\Models\FeeAllocation;
use App\Models\Attendance;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use App\Modules\Academics\Domain\Models\Subject;
use App\Modules\Academics\Domain\Models\ClassSubject;
use App\Modules\Academics\Domain\Models\Period;
use App\Modules\Academics\Domain\Models\Timetable;
use App\Modules\Exam\Domain\Models\Exam;
use App\Modules\Exam\Domain\Models\ExamType;
use App\Modules\Exam\Domain\Models\ExamSchedule;
use App\Modules\Exam\Domain\Models\ExamMark;
use App\Modules\Exam\Domain\Models\GradingScale;
use App\Modules\HR\Domain\Models\Staff;
use App\Modules\HR\Domain\Models\StaffSalary;
use App\Modules\HR\Domain\Models\StaffAttendance;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    protected $schoolId = '019c866b-554e-7141-81e8-22f16e41e62b'; // DPS Lucknow

    public function run(): void
    {
        $school = School::find($this->schoolId);
        if (!$school) {
            $this->command->error("School 'Delhi Public School, Lucknow' not found!");
            return;
        }

        $this->command->info("Starting data seeding for: {$school->name}");

        // Set tenancy context
        session(['school_id' => $this->schoolId]);

        $this->seedAcademicStructure();
        $this->seedStaff();
        $this->seedStudentsAndParents();
        $this->seedFees();
        $this->seedAttendance();
        $this->seedExams();

        session()->forget('school_id');
        $this->command->info("Seeding completed successfully for {$school->name}.");
    }

    protected function seedAcademicStructure()
    {
        $this->command->info("Seeding Academic Structure...");

        // Academic Year
        $academicYear = AcademicYear::updateOrCreate(
            ['school_id' => $this->schoolId, 'name' => '2025-2026'],
            [
                'start_date' => '2025-04-01',
                'end_date' => '2026-03-31',
                'is_active' => true,
                'status' => 'active'
            ]
        );

        // Classes & Sections
        $classNames = [
            'Nursery', 'LKG', 'UKG',
            'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5',
            'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10',
            'Grade 11', 'Grade 12'
        ];

        foreach ($classNames as $className) {
            $class = SchoolClass::updateOrCreate(
                ['school_id' => $this->schoolId, 'name' => $className],
                ['slug' => Str::slug($className), 'status' => 'active']
            );

            foreach (['A', 'B'] as $secName) {
                Section::updateOrCreate(
                    ['school_id' => $this->schoolId, 'class_id' => $class->id, 'name' => "Section $secName"],
                    ['slug' => Str::slug("$className Section $secName"), 'status' => 'active']
                );
            }
        }

        // Subjects (Assign to Grade 10 as an example)
        $grade10 = SchoolClass::where('school_id', $this->schoolId)->where('name', 'Grade 10')->first();
        if ($grade10) {
            $subjects = [
                ['name' => 'Mathematics', 'code' => 'MATH10', 'type' => 'theory'],
                ['name' => 'Science', 'code' => 'SCI10', 'type' => 'both'],
                ['name' => 'English', 'code' => 'ENG10', 'type' => 'theory'],
                ['name' => 'Social Science', 'code' => 'SS10', 'type' => 'theory'],
                ['name' => 'Information Technology', 'code' => 'IT10', 'type' => 'practical'],
            ];

            foreach ($subjects as $sub) {
                $subject = Subject::updateOrCreate(
                    ['school_id' => $this->schoolId, 'name' => $sub['name']],
                    ['code' => $sub['code'], 'type' => $sub['type'], 'status' => 'active']
                );

                // Assign subject to class if missing
                ClassSubject::updateOrCreate(
                    [
                        'school_id' => $this->schoolId,
                        'class_id' => $grade10->id,
                        'subject_id' => $subject->id
                    ],
                    ['updated_at' => now()]
                );
            }
        }
    }

    protected function seedStaff()
    {
        $this->command->info("Seeding Staff and HR Data...");

        $staffData = [
            ['name' => 'Amit Sharma', 'email' => 'amit.sharma@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'Senior Teacher', 'dept' => 'Academics', 'salary' => 45000],
            ['name' => 'Priya Verma', 'email' => 'priya.verma@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'Teacher', 'dept' => 'Academics', 'salary' => 35000],
            ['name' => 'Rajesh Gupta', 'email' => 'rajesh.gupta@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'Teacher', 'dept' => 'Academics', 'salary' => 35000],
            ['name' => 'Suman Lata', 'email' => 'suman.lata@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'Teacher', 'dept' => 'Academics', 'salary' => 35000],
            ['name' => 'Vikram Singh', 'email' => 'vikram.singh@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'P.E. Teacher', 'dept' => 'Academics', 'salary' => 30000],
            ['name' => 'Nisha Yadav', 'email' => 'nisha.yadav@dpslucknow.edu.in', 'role' => 'teacher', 'designation' => 'Teacher', 'dept' => 'Academics', 'salary' => 35000],
            ['name' => 'Karan Mehra', 'email' => 'karan.mehra@dpslucknow.edu.in', 'role' => 'accountant', 'designation' => 'Head Accountant', 'dept' => 'Finance', 'salary' => 40000],
            ['name' => 'Sneha Kapoor', 'email' => 'sneha.kapoor@dpslucknow.edu.in', 'role' => 'clerk', 'designation' => 'Front Office Clerk', 'dept' => 'Admin', 'salary' => 25000],
        ];

        foreach ($staffData as $index => $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'school_id' => $this->schoolId,
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                ]
            );

            // Assign role
            if (!$user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }

            // Create Staff record
            $names = explode(' ', $data['name']);
            $staff = Staff::updateOrCreate(
                ['school_id' => $this->schoolId, 'user_id' => $user->id],
                [
                    'employee_id' => 'EMP' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'first_name' => $names[0],
                    'last_name' => $names[1] ?? '',
                    'email' => $data['email'],
                    'phone' => '9' . rand(100000000, 999999999),
                    'designation' => $data['designation'],
                    'department' => $data['dept'],
                    'gender' => ($index % 2 == 0) ? 'male' : 'female',
                    'joining_date' => '2024-04-01',
                    'basic_salary' => $data['salary'],
                    'employment_type' => 'full_time',
                    'status' => 'active',
                ]
            );

            // Seed Last 5 days Attendance
            for ($d = 0; $d < 5; $d++) {
                $date = Carbon::now()->subDays($d)->format('Y-m-d');
                StaffAttendance::updateOrCreate(
                    ['school_id' => $this->schoolId, 'staff_id' => $staff->id, 'date' => $date],
                    [
                        'status' => 'present',
                        'check_in' => '08:30:00',
                        'check_out' => '15:30:00',
                    ]
                );
            }

            // Seed Last 2 months Salary
            $months = [
                ['m' => 1, 'y' => 2026],
                ['m' => 12, 'y' => 2025],
            ];

            foreach ($months as $m) {
                StaffSalary::updateOrCreate(
                    [
                        'school_id' => $this->schoolId,
                        'staff_id' => $staff->id,
                        'month' => $m['m'],
                        'year' => $m['y']
                    ],
                    [
                        'basic_salary' => $data['salary'],
                        'total_earnings' => $data['salary'],
                        'total_deductions' => 0,
                        'net_salary' => $data['salary'],
                        'status' => 'paid',
                        'payment_date' => Carbon::create($m['y'], $m['m'], 5)->format('Y-m-d'),
                        'payment_mode' => 'bank_transfer',
                    ]
                );
            }
        }
    }

    protected function seedStudentsAndParents()
    {
        $this->command->info("Seeding Students and Parents...");

        $academicYear = AcademicYear::where('school_id', $this->schoolId)->where('is_active', true)->first();
        $sections = Section::where('school_id', $this->schoolId)->with('schoolClass')->get();

        foreach ($sections as $section) {
            if (!$section->schoolClass) {
                continue;
            }
            
            // Seed 3 students per section
            for ($i = 1; $i <= 3; $i++) {
                $admNo = "DPS-" . str_replace(' ', '', $section->schoolClass->name) . "-" . $section->name[-1] . "-" . str_pad($i, 3, '0', STR_PAD_LEFT);
                $fName = "Student_" . $i . "_" . $section->name[-1];
                $lName = "Surname_" . str_replace(' ', '', $section->schoolClass->name);
                
                $parent = SchoolParent::updateOrCreate(
                    [
                        'school_id' => $this->schoolId,
                        'father_name' => "Father of $fName",
                        'mother_name' => "Mother of $fName",
                    ],
                    [
                        'first_name' => "Mr. Father",
                        'last_name' => $lName,
                        'father_phone' => '9' . rand(100000000, 999999999),
                        'address' => 'Sample Address, Lucknow',
                    ]
                );

                Student::updateOrCreate(
                    [
                        'school_id' => $this->schoolId,
                        'admission_number' => $admNo,
                    ],
                    [
                        'parent_id' => $parent->id,
                        'academic_year_id' => $academicYear->id,
                        'class_id' => $section->class_id,
                        'section_id' => $section->id,
                        'roll_number' => $i,
                        'first_name' => $fName,
                        'last_name' => $lName,
                        'gender' => $i % 2 == 0 ? 'female' : 'male',
                        'dob' => '2015-05-15',
                        'admission_date' => now()->format('Y-m-d'),
                        'status' => 'active',
                    ]
                );
            }
        }
    }

    protected function seedFees()
    {
        $this->command->info("Seeding Fees...");

        $academicYear = AcademicYear::where('school_id', $this->schoolId)->where('is_active', true)->first();

        // Fee Group
        $groupName = 'Full Session 2025-26';
        $group = FeeGroup::updateOrCreate(
            ['school_id' => $this->schoolId, 'name' => $groupName],
            ['slug' => Str::slug($groupName), 'status' => 'active']
        );

        // Fee Types
        $types = [
            ['name' => 'Tuition Fee', 'is_gst_applicable' => false],
            ['name' => 'Transport Fee', 'is_gst_applicable' => true, 'gst_percentage' => 5],
            ['name' => 'Admission Fee', 'is_gst_applicable' => false],
            ['name' => 'Exam Fee', 'is_gst_applicable' => false],
        ];

        foreach ($types as $t) {
            FeeType::updateOrCreate(
                ['school_id' => $this->schoolId, 'name' => $t['name']],
                [
                    'slug' => Str::slug($t['name']),
                    'is_gst_applicable' => $t['is_gst_applicable'],
                    'gst_percentage' => $t['gst_percentage'] ?? 0,
                    'status' => 'active'
                ]
            );
        }

        // Fee Masters - one per type for the whole school (simplified)
        $tuitionType = FeeType::where('school_id', $this->schoolId)->where('name', 'Tuition Fee')->first();
        
        $master = FeeMaster::updateOrCreate([
            'school_id' => $this->schoolId,
            'fee_group_id' => $group->id,
            'fee_type_id' => $tuitionType->id,
            'academic_year_id' => $academicYear->id,
        ], [
            'amount' => 5000,
            'due_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
            'fine_type' => 'fixed',
            'fine_amount' => 100,
            'fine_grace_period' => 5,
        ]);

        // Allocate to all students
        $students = Student::where('school_id', $this->schoolId)->get();
        foreach ($students as $student) {
            FeeAllocation::updateOrCreate([
                'school_id' => $this->schoolId,
                'student_id' => $student->id,
                'fee_master_id' => $master->id,
            ], [
                'amount' => $master->amount,
                'class_id' => $student->class_id,
                'section_id' => $student->section_id,
                'status' => 'unpaid',
            ]);
        }
    }

    protected function seedAttendance()
    {
        $this->command->info("Seeding Attendance...");

        // Clear existing for this school to avoid conflicts
        Attendance::withoutGlobalScopes()->where('school_id', $this->schoolId)->delete();

        $academicYear = AcademicYear::where('school_id', $this->schoolId)->where('is_active', true)->first();
        // Seed Grade 10A attendance for last 5 days
        $grade10 = SchoolClass::where('school_id', $this->schoolId)->where('name', 'Grade 10')->first();
        if (!$grade10) return;
        
        $sectionA = Section::where('class_id', $grade10->id)->where('name', 'Section A')->first();
        if (!$sectionA) return;

        $students = Student::where('section_id', $sectionA->id)->get();
        $markedBy = User::where('school_id', $this->schoolId)->first();

        for ($d = 0; $d < 5; $d++) {
            $date = Carbon::now()->subDays($d)->format('Y-m-d');
            foreach ($students as $student) {
                Attendance::create([
                    'school_id' => $this->schoolId,
                    'student_id' => $student->id,
                    'date' => $date,
                    'academic_year_id' => $academicYear->id,
                    'class_id' => $grade10->id,
                    'section_id' => $sectionA->id,
                    'status' => rand(1, 10) > 2 ? 'present' : 'absent',
                    'source' => 'manual',
                    'marked_by' => $markedBy ? $markedBy->id : null,
                ]);
            }
        }
    }

    protected function seedExams()
    {
        $this->command->info("Seeding Exams...");

        $examType = ExamType::updateOrCreate(
            ['school_id' => $this->schoolId, 'name' => 'Term 1'],
            ['slug' => 'term-1', 'status' => 'active']
        );

        $grade10 = SchoolClass::where('school_id', $this->schoolId)->where('name', 'Grade 10')->first();
        $math = Subject::where('school_id', $this->schoolId)->where('name', 'Mathematics')->first();

        $academicYear = AcademicYear::where('school_id', $this->schoolId)->where('is_active', true)->first();

        $exam = Exam::updateOrCreate([
            'school_id' => $this->schoolId,
            'exam_type_id' => $examType->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'First Term Exams 2025',
        ], [
            'status' => 'published',
            'start_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(40)->format('Y-m-d'),
        ]);

        // Schedule
        $schedule = ExamSchedule::updateOrCreate([
            'exam_id' => $exam->id,
            'class_id' => $grade10->id,
            'subject_id' => $math->id,
        ], [
            'school_id' => $this->schoolId,
            'exam_date' => Carbon::now()->addDays(32)->format('Y-m-d'),
            'start_time' => '10:00:00',
            'end_time' => '13:00:00',
            'room_no' => '101',
            'max_marks' => 100,
            'min_marks' => 33,
        ]);

        // Sample marks for Grade 10A
        $sectionA = Section::where('class_id', $grade10->id)->where('name', 'Section A')->first();
        $students = Student::where('section_id', $sectionA->id)->get();

        foreach ($students as $student) {
            ExamMark::updateOrCreate([
                'exam_schedule_id' => $schedule->id,
                'student_id' => $student->id,
            ], [
                'school_id' => $this->schoolId,
                'marks_obtained' => rand(40, 95),
                'is_absent' => false,
            ]);
        }
    }
}
