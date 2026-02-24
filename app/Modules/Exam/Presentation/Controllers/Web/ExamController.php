<?php

namespace App\Modules\Exam\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Exam\Application\Services\ExamService;
use App\Modules\Academics\Domain\Services\AcademicService;
use App\Modules\Exam\Domain\Models\Exam;
use App\Modules\Exam\Domain\Models\ExamType;
use App\Modules\Exam\Domain\Models\ExamSchedule;
use App\Modules\Exam\Domain\Models\ExamMark;
use App\Modules\Exam\Domain\Models\GradingScale;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    protected $examService;
    protected $academicService;

    public function __construct(ExamService $examService, AcademicService $academicService)
    {
        $this->examService = $examService;
        $this->academicService = $academicService;
    }

    // ─── EXAM TYPES ───────────────────────────────────────────────────────────

    public function examTypes()
    {
        $types = ExamType::withCount('exams')->latest()->get();
        return view('modules.exam.types', compact('types'));
    }

    public function storeExamType(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);
        $data['school_id'] = session('school_id');
        $data['slug'] = Str::slug($data['name']);
        ExamType::create($data);
        return back()->with('success', 'Exam type created successfully.');
    }

    public function updateExamType(Request $request, $id)
    {
        $type = ExamType::findOrFail($id);
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);
        $data['slug'] = Str::slug($data['name']);
        $type->update($data);
        return back()->with('success', 'Exam type updated.');
    }

    public function destroyExamType($id)
    {
        ExamType::findOrFail($id)->delete();
        return back()->with('success', 'Exam type deleted.');
    }

    // ─── EXAMS (SCHEDULE / MANAGE) ────────────────────────────────────────────

    public function index(Request $request)
    {
        $exams = Exam::with(['examType', 'academicYear'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->exam_type_id, fn($q) => $q->where('exam_type_id', $request->exam_type_id))
            ->latest()->get();
        $examTypes    = ExamType::where('status', 'active')->get();
        $academicYears = $this->academicService->getAllAcademicYears();
        $classes      = $this->academicService->getAllClasses();

        // Stats
        $stats = [
            'total'     => $exams->count(),
            'pending'   => $exams->where('status', 'pending')->count(),
            'ongoing'   => $exams->where('status', 'ongoing')->count(),
            'completed' => $exams->where('status', 'completed')->count(),
        ];

        return view('modules.exam.index', compact('exams', 'examTypes', 'academicYears', 'classes', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:150',
            'exam_type_id'     => 'required|uuid|exists:exam_types,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'status'           => 'required|in:pending,ongoing,completed',
        ]);
        $data['school_id'] = session('school_id');
        $exam = Exam::create($data);
        return redirect()->route('school.exams.schedule', $exam->id)->with('success', 'Exam created! Now add the schedule.');
    }

    public function update(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        $data = $request->validate([
            'name'             => 'required|string|max:150',
            'exam_type_id'     => 'required|uuid|exists:exam_types,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'status'           => 'required|in:pending,ongoing,completed',
        ]);
        $exam->update($data);
        return back()->with('success', 'Exam updated successfully.');
    }

    public function destroy($id)
    {
        Exam::findOrFail($id)->delete();
        return redirect()->route('school.exams.index')->with('success', 'Exam deleted.');
    }

    public function updateStatus(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['status' => $request->status]);
        return back()->with('success', 'Exam status updated to ' . ucfirst($request->status));
    }

    // ─── EXAM SCHEDULE (per-class, per-subject) ────────────────────────────────

    public function schedule($examId)
    {
        $exam      = Exam::with(['examType', 'academicYear', 'schedules.classModel', 'schedules.subject'])->findOrFail($examId);
        $classes   = $this->academicService->getAllClasses();
        $subjects  = \App\Modules\Academics\Domain\Models\Subject::where('school_id', session('school_id'))->get();
        return view('modules.exam.schedule', compact('exam', 'classes', 'subjects'));
    }

    public function storeSchedule(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);
        $data = $request->validate([
            'class_id'   => 'required|uuid|exists:classes,id',
            'subject_id' => 'required|uuid|exists:subjects,id',
            'exam_date'  => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
            'room_no'    => 'nullable|string',
            'max_marks'  => 'required|integer|min:1',
            'min_marks'  => 'required|integer|min:0',
        ]);
        $data['school_id'] = session('school_id');
        $data['exam_id']   = $examId;
        ExamSchedule::create($data);
        return back()->with('success', 'Schedule added successfully.');
    }

    public function destroySchedule($id)
    {
        ExamSchedule::findOrFail($id)->delete();
        return back()->with('success', 'Schedule entry removed.');
    }

    // ─── MARKS ENTRY ──────────────────────────────────────────────────────────

    public function marksEntry(Request $request)
    {
        $classes = $this->academicService->getAllClasses();
        $exams   = Exam::with('examType')->where('status', 'ongoing')->get();
        $schedules  = collect();
        $students   = collect();
        $marks      = collect();
        $selectedSchedule = null;

        if ($request->schedule_id) {
            $selectedSchedule = ExamSchedule::with(['exam.examType', 'classModel', 'subject'])->find($request->schedule_id);
            if ($selectedSchedule) {
                $students = Student::where('class_id', $selectedSchedule->class_id)
                    ->where('status', 'active')->get();
                $marks = ExamMark::where('exam_schedule_id', $request->schedule_id)
                    ->pluck('marks_obtained', 'student_id');
            }
        }

        if ($request->exam_id) {
            $schedules = ExamSchedule::with(['classModel', 'subject'])
                ->where('exam_id', $request->exam_id)->get();
        }

        return view('modules.exam.marks_entry', compact(
            'classes', 'exams', 'schedules', 'students', 'marks', 'selectedSchedule'
        ));
    }

    public function saveMarks(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|uuid|exists:exam_schedules,id',
            'marks'       => 'required|array',
        ]);

        $schedule = ExamSchedule::findOrFail($request->schedule_id);

        foreach ($request->marks as $studentId => $markData) {
            $isAbsent = isset($markData['is_absent']) && $markData['is_absent'];
            ExamMark::updateOrCreate(
                ['exam_schedule_id' => $request->schedule_id, 'student_id' => $studentId],
                [
                    'school_id'      => session('school_id'),
                    'marks_obtained' => $isAbsent ? 0 : ($markData['marks'] ?? 0),
                    'is_absent'      => $isAbsent,
                    'remarks'        => $markData['remarks'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Marks saved successfully for ' . count($request->marks) . ' students!');
    }

    // ─── GRADING SYSTEM ───────────────────────────────────────────────────────

    public function grading()
    {
        $grades   = GradingScale::orderBy('min_percentage', 'desc')->get();
        $presets  = $this->cbseGradingPreset();
        return view('modules.exam.grading', compact('grades', 'presets'));
    }

    public function storeGrade(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'grade'          => 'required|string|max:10',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'required|numeric|min:0|max:100|gte:min_percentage',
            'remark'         => 'nullable|string',
        ]);
        $data['school_id'] = session('school_id');
        GradingScale::create($data);
        return back()->with('success', 'Grade scale entry added.');
    }

    public function updateGrade(Request $request, $id)
    {
        $grade = GradingScale::findOrFail($id);
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'grade'          => 'required|string|max:10',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'required|numeric|min:0|max:100',
            'remark'         => 'nullable|string',
        ]);
        $grade->update($data);
        return back()->with('success', 'Grade scale updated.');
    }

    public function destroyGrade($id)
    {
        GradingScale::findOrFail($id)->delete();
        return back()->with('success', 'Grade scale entry deleted.');
    }

    public function importCbseGrades()
    {
        GradingScale::where('school_id', session('school_id'))->delete();
        foreach ($this->cbseGradingPreset() as $g) {
            $g['school_id'] = session('school_id');
            GradingScale::create($g);
        }
        return back()->with('success', 'CBSE grading scale imported successfully!');
    }

    private function cbseGradingPreset(): array
    {
        return [
            ['name' => 'CBSE', 'grade' => 'A1', 'min_percentage' => 91, 'max_percentage' => 100, 'remark' => 'Outstanding'],
            ['name' => 'CBSE', 'grade' => 'A2', 'min_percentage' => 81, 'max_percentage' => 90,  'remark' => 'Excellent'],
            ['name' => 'CBSE', 'grade' => 'B1', 'min_percentage' => 71, 'max_percentage' => 80,  'remark' => 'Very Good'],
            ['name' => 'CBSE', 'grade' => 'B2', 'min_percentage' => 61, 'max_percentage' => 70,  'remark' => 'Good'],
            ['name' => 'CBSE', 'grade' => 'C1', 'min_percentage' => 51, 'max_percentage' => 60,  'remark' => 'Average'],
            ['name' => 'CBSE', 'grade' => 'C2', 'min_percentage' => 41, 'max_percentage' => 50,  'remark' => 'Satisfactory'],
            ['name' => 'CBSE', 'grade' => 'D',  'min_percentage' => 33, 'max_percentage' => 40,  'remark' => 'Pass'],
            ['name' => 'CBSE', 'grade' => 'E1', 'min_percentage' => 21, 'max_percentage' => 32,  'remark' => 'Need Improvement'],
            ['name' => 'CBSE', 'grade' => 'E2', 'min_percentage' => 0,  'max_percentage' => 20,  'remark' => 'Fail'],
        ];
    }

    // ─── RESULTS ──────────────────────────────────────────────────────────────

    public function results(Request $request)
    {
        $exams   = Exam::with('examType')->where('status', 'completed')->get();
        $classes = $this->academicService->getAllClasses();
        $resultData = collect();
        $selectedExam = null;

        if ($request->exam_id && $request->class_id) {
            $selectedExam = Exam::with('examType')->find($request->exam_id);
            $schedules = ExamSchedule::with('subject')
                ->where('exam_id', $request->exam_id)
                ->where('class_id', $request->class_id)
                ->get();

            $students = Student::where('class_id', $request->class_id)
                ->where('status', 'active')->with('section')->get();

            foreach ($students as $student) {
                $totalMarks    = 0;
                $totalMaxMarks = 0;
                $subjectResults = [];
                $allPassed = true;

                foreach ($schedules as $schedule) {
                    $mark = ExamMark::where('exam_schedule_id', $schedule->id)
                        ->where('student_id', $student->id)->first();

                    $obtained = $mark ? ($mark->is_absent ? 0 : $mark->marks_obtained) : null;
                    $passed   = $obtained >= $schedule->min_marks;
                    if (!$passed) $allPassed = false;

                    $subjectResults[] = [
                        'subject' => $schedule->subject->name ?? 'N/A',
                        'max'     => $schedule->max_marks,
                        'min'     => $schedule->min_marks,
                        'obtained'=> $obtained,
                        'absent'  => $mark ? $mark->is_absent : false,
                        'passed'  => $passed,
                        'grade'   => $obtained !== null ? $this->examService->calculateGrade(($obtained / $schedule->max_marks) * 100) : null,
                    ];

                    if ($obtained !== null) {
                        $totalMarks    += $obtained;
                        $totalMaxMarks += $schedule->max_marks;
                    }
                }

                $percentage = $totalMaxMarks > 0 ? round(($totalMarks / $totalMaxMarks) * 100, 2) : 0;
                $overallGrade = $this->examService->calculateGrade($percentage);

                $resultData->push([
                    'student'        => $student,
                    'subjects'       => $subjectResults,
                    'total_marks'    => $totalMarks,
                    'total_max'      => $totalMaxMarks,
                    'percentage'     => $percentage,
                    'grade'          => $overallGrade,
                    'result'         => $allPassed ? 'PASS' : 'FAIL',
                ]);
            }

            // Rank students
            $resultData = $resultData->sortByDesc('percentage')->values()
                ->map(function ($r, $i) { $r['rank'] = $i + 1; return $r; });
        }

        return view('modules.exam.results', compact('exams', 'classes', 'resultData', 'selectedExam'));
    }

    public function publishResult(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);
        $exam->update(['status' => 'completed']);
        return back()->with('success', 'Results published! Exam marked as completed.');
    }

    // ─── REPORT CARD ──────────────────────────────────────────────────────────

    public function reportCard(Request $request, $studentId)
    {
        $student = Student::with(['schoolClass', 'section', 'parent', 'academicYear'])->findOrFail($studentId);
        $exams   = Exam::with('examType')->where('status', 'completed')->get();
        $selectedExam = null;
        $subjects = collect();
        $subjectResults = collect();
        $totalMarks = 0;
        $totalMaxMarks = 0;
        $attendance = null;

        if ($request->exam_id) {
            $selectedExam = Exam::with('examType')->find($request->exam_id);
            $schedules = ExamSchedule::with('subject')
                ->where('exam_id', $request->exam_id)
                ->where('class_id', $student->class_id)
                ->get();

            foreach ($schedules as $schedule) {
                $mark = ExamMark::where('exam_schedule_id', $schedule->id)
                    ->where('student_id', $studentId)->first();

                $obtained = $mark ? ($mark->is_absent ? 0 : $mark->marks_obtained) : 0;
                $totalMarks    += $obtained;
                $totalMaxMarks += $schedule->max_marks;
                $pct = $schedule->max_marks > 0 ? ($obtained / $schedule->max_marks) * 100 : 0;
                $grade = $this->examService->calculateGrade($pct);

                $subjectResults->push([
                    'subject'    => $schedule->subject->name ?? '---',
                    'max_marks'  => $schedule->max_marks,
                    'min_marks'  => $schedule->min_marks,
                    'obtained'   => $obtained,
                    'absent'     => $mark ? $mark->is_absent : false,
                    'remarks'    => $mark ? $mark->remarks : '',
                    'grade'      => $grade ? $grade->grade : 'N/A',
                    'passed'     => $obtained >= $schedule->min_marks,
                    'percentage' => round($pct, 2),
                ]);
            }

            // Attendance for academic year
            $attRecords = \App\Models\Attendance::where('student_id', $studentId)
                ->whereYear('date', date('Y'))->get();
            $attendance = [
                'total'   => $attRecords->count(),
                'present' => $attRecords->where('status', 'present')->count(),
                'absent'  => $attRecords->where('status', 'absent')->count(),
                'pct'     => $attRecords->count() > 0
                    ? round(($attRecords->where('status','present')->count() / $attRecords->count()) * 100, 1)
                    : 0,
            ];
        }

        $percentage  = $totalMaxMarks > 0 ? round(($totalMarks / $totalMaxMarks) * 100, 2) : 0;
        $overallGrade = $this->examService->calculateGrade($percentage);
        $overallResult = $subjectResults->count() > 0 && $subjectResults->where('passed', false)->count() === 0 ? 'PASS' : 'FAIL';

        return view('modules.exam.report_card', compact(
            'student', 'exams', 'selectedExam', 'subjectResults',
            'totalMarks', 'totalMaxMarks', 'percentage', 'overallGrade',
            'overallResult', 'attendance'
        ));
    }
}
