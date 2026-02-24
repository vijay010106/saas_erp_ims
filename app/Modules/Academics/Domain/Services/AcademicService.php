<?php

namespace App\Modules\Academics\Domain\Services;

use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use App\Modules\Academics\Domain\Models\Subject;
use App\Modules\Academics\Domain\Models\Period;
use App\Modules\Academics\Domain\Models\Timetable;
use App\Modules\Academics\Domain\Models\ClassSubject;

class AcademicService
{
    public function getActiveAcademicYear()
    {
        return AcademicYear::where('is_active', true)->first();
    }

    public function getAllAcademicYears()
    {
        return AcademicYear::orderBy('start_date', 'desc')->get();
    }

    public function storeAcademicYear(array $data)
    {
        if ($data['is_active']) {
            AcademicYear::where('school_id', session('school_id'))->update(['is_active' => false]);
        }

        return AcademicYear::create([
            'school_id' => session('school_id'),
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'is_active' => $data['is_active'],
            'status' => 'active'
        ]);
    }

    public function updateAcademicYear(string $id, array $data)
    {
        if ($data['is_active']) {
            AcademicYear::where('school_id', session('school_id'))->where('id', '!=', $id)->update(['is_active' => false]);
        }
        $year = AcademicYear::findOrFail($id);
        $year->update($data);
        return $year;
    }

    public function getAllClasses()
    {
        return SchoolClass::with('sections')->get();
    }

    public function storeClass(array $data)
    {
        return SchoolClass::create([
            'school_id' => session('school_id'),
            'name' => $data['name'],
            'slug' => \Illuminate\Support\Str::slug($data['name']),
            'status' => $data['status'] ?? 'active'
        ]);
    }

    public function updateClass(string $id, array $data)
    {
        $class = SchoolClass::findOrFail($id);
        $class->update($data);
        return $class;
    }

    public function deleteClass(string $id)
    {
        return SchoolClass::findOrFail($id)->delete();
    }

    public function getAllSections()
    {
        return Section::with(['schoolClass', 'teacher'])->get();
    }

    public function storeSection(array $data)
    {
        return Section::create([
            'school_id' => session('school_id'),
            'class_id' => $data['class_id'],
            'teacher_id' => $data['teacher_id'] ?? null,
            'name' => $data['name'],
            'slug' => \Illuminate\Support\Str::slug($data['name']),
            'capacity' => $data['capacity'] ?? 40,
            'status' => $data['status'] ?? 'active'
        ]);
    }

    public function updateSection(string $id, array $data)
    {
        $section = Section::findOrFail($id);
        $section->update($data);
        return $section;
    }

    public function deleteSection(string $id)
    {
        return Section::findOrFail($id)->delete();
    }

    public function getAllSubjects()
    {
        return Subject::all();
    }

    public function storeSubject(array $data)
    {
        return Subject::create([
            'school_id' => session('school_id'),
            'name' => $data['name'],
            'code' => $data['code'],
            'type' => $data['type'],
            'status' => $data['status'] ?? 'active'
        ]);
    }

    public function promoteStudents(array $data)
    {
        foreach ($data['students'] as $studentId) {
            $student = \App\Models\Student::findOrFail($studentId);
            $student->update([
                'academic_year_id' => $data['to_year_id'],
                'class_id' => $data['to_class_id'] ?? $student->class_id,
                'section_id' => $data['to_section_id'] ?? $student->section_id,
            ]);
            
            \App\Models\StudentPromotion::create([
                'school_id' => session('school_id'),
                'student_id' => $studentId,
                'from_academic_year_id' => $data['from_year_id'],
                'to_academic_year_id' => $data['to_year_id'],
                'from_class_id' => $student->class_id,
                'to_class_id' => $data['to_class_id'] ?? $student->class_id,
                'status' => 'promoted'
            ]);
        }
    }

    public function createTimetableEntry(array $data)
    {
        // AUTO CLASH DETECTION
        $clash = Timetable::where('period_id', $data['period_id'])
            ->where('day', $data['day'])
            ->where(function ($query) use ($data) {
                // Teacher clash: teacher already has this slot
                $query->where('teacher_id', $data['teacher_id'])
                    ->orWhere(function ($q) use ($data) {
                        // Room/class clash: class+section already have this slot
                        $q->where('class_id', $data['class_id']);
                        if (!empty($data['section_id'])) {
                            $q->where('section_id', $data['section_id']);
                        }
                    });
            })->exists();

        if ($clash) {
            throw new \Exception('Timetable clash detected! The teacher or class/section already has an entry for this period and day.');
        }

        return Timetable::create($data);
    }

    public function getStaff()
    {
        return \App\Modules\HR\Domain\Models\Staff::where('status', 'active')->get();
    }
}
