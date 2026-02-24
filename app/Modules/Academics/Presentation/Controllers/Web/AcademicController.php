<?php

namespace App\Modules\Academics\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Models\ClassSubject;
use App\Modules\Academics\Domain\Models\Period;
use App\Modules\Academics\Domain\Models\Subject;
use App\Modules\Academics\Domain\Models\Timetable;
use App\Modules\Academics\Domain\Services\AcademicService;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    protected AcademicService $academicService;

    public function __construct(AcademicService $academicService)
    {
        $this->academicService = $academicService;
    }

    // ─── SUBJECTS ──────────────────────────────────────────────────────────────

    public function subjects()
    {
        $subjects = Subject::with('classSubjects.schoolClass')->get();
        $classes   = $this->academicService->getAllClasses();
        $sections  = $this->academicService->getAllSections();
        $teachers  = $this->academicService->getStaff();
        return view('modules.academics.subjects', compact('subjects', 'classes', 'sections', 'teachers'));
    }

    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'code'   => 'nullable|string|max:50',
            'type'   => 'required|in:theory,practical,both',
            'status' => 'nullable|in:active,inactive',
        ]);

        $this->academicService->storeSubject($validated);

        return back()->with('success', 'Subject created successfully');
    }

    public function updateSubject(Request $request, $id)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'code'   => 'nullable|string|max:50',
            'type'   => 'required|in:theory,practical,both',
            'status' => 'nullable|in:active,inactive',
        ]);

        $subject = Subject::findOrFail($id);
        $subject->update($validated);

        return back()->with('success', 'Subject updated successfully');
    }

    public function destroySubject($id)
    {
        Subject::findOrFail($id)->delete();
        return back()->with('success', 'Subject deleted successfully');
    }

    public function assignToClass(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|uuid|exists:subjects,id',
            'class_id'   => 'required|uuid|exists:classes,id',
            'section_id' => 'nullable|uuid|exists:sections,id',
            'teacher_id' => 'nullable|uuid|exists:staff,id',
        ]);

        $data = [
            'school_id'  => session('school_id'),
            'class_id'   => $validated['class_id'],
            'subject_id' => $validated['subject_id'],
            'section_id' => $validated['section_id'] ?? null,
            'teacher_id' => $validated['teacher_id'] ?? null,
        ];

        // Avoid duplicate assignment
        ClassSubject::firstOrCreate(
            array_intersect_key($data, array_flip(['school_id', 'class_id', 'subject_id', 'section_id'])),
            $data
        );

        return back()->with('success', 'Subject assigned to class successfully');
    }

    // ─── PERIODS ───────────────────────────────────────────────────────────────

    public function periods()
    {
        $periods = Period::orderBy('sort_order')->get();
        return view('modules.academics.periods', compact('periods'));
    }

    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'start_time' => 'required',
            'end_time'   => 'required',
            'sort_order' => 'required|integer',
            'is_break'   => 'nullable|boolean',
        ]);

        Period::create([
            'school_id'  => session('school_id'),
            'name'       => $validated['name'],
            'start_time' => $validated['start_time'],
            'end_time'   => $validated['end_time'],
            'sort_order' => $validated['sort_order'],
            'is_break'   => $request->boolean('is_break'),
        ]);

        return back()->with('success', 'Period added successfully');
    }

    public function destroyPeriod($id)
    {
        Period::findOrFail($id)->delete();
        return back()->with('success', 'Period deleted successfully');
    }

    // ─── TIMETABLE ─────────────────────────────────────────────────────────────

    public function timetable(Request $request)
    {
        $classes  = $this->academicService->getAllClasses();
        $sections = $this->academicService->getAllSections();
        $subjects = $this->academicService->getAllSubjects();
        $teachers = $this->academicService->getStaff();
        $periods  = Period::orderBy('sort_order')->get();

        $query = Timetable::with(['subject', 'teacher', 'period', 'schoolClass', 'section']);
        if ($request->class_id)   $query->where('class_id',   $request->class_id);
        if ($request->section_id) $query->where('section_id', $request->section_id);

        // Build a map: [period_id][day] => Timetable entry
        $timetableMap = [];
        foreach ($query->get() as $entry) {
            $timetableMap[$entry->period_id][$entry->day] = $entry;
        }

        return view('modules.academics.timetable', compact('classes', 'sections', 'subjects', 'teachers', 'periods', 'timetableMap'));
    }

    public function storeTimetable(Request $request)
    {
        $validated = $request->validate([
            'period_id'  => 'required|uuid|exists:periods,id',
            'day'        => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'class_id'   => 'required|uuid|exists:classes,id',
            'section_id' => 'nullable|uuid|exists:sections,id',
            'subject_id' => 'required|uuid|exists:subjects,id',
            'teacher_id' => 'nullable|uuid|exists:staff,id',
        ]);

        try {
            $this->academicService->createTimetableEntry([
                'school_id'  => session('school_id'),
                'period_id'  => $validated['period_id'],
                'day'        => $validated['day'],
                'class_id'   => $validated['class_id'],
                'section_id' => $validated['section_id'] ?? null,
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $validated['teacher_id'] ?? null,
            ]);

            return back()->with('success', 'Timetable entry added successfully');
        } catch (\Exception $e) {
            return back()->with('error', '⚠️ ' . $e->getMessage());
        }
    }

    public function destroyTimetable($id)
    {
        Timetable::findOrFail($id)->delete();
        return back()->with('success', 'Timetable entry removed');
    }

    public function getTimetableSlots(Request $request)
    {
        $slots = Timetable::where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->with(['period', 'subject', 'teacher'])
            ->get();

        return response()->json($slots);
    }
}
