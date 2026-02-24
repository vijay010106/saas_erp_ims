<?php

namespace App\Modules\Homework\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Homework\Models\Homework;
use App\Modules\Homework\Models\HomeworkAttachment;
use App\Modules\Homework\Models\HomeworkSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class HomeworkController extends Controller
{
    // ─── LIST ALL HOMEWORKS ───────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Homework::with(['schoolClass', 'section', 'subject', 'submissions', 'attachments'])
            ->when($request->class_id,  fn($q) => $q->where('class_id',  $request->class_id))
            ->when($request->status,    fn($q) => $q->where('status',    $request->status))
            ->when($request->subject_id,fn($q) => $q->where('subject_id', $request->subject_id))
            ->when($request->search,    fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->latest('due_date');

        $homeworks = $query->get();

        $classes  = \App\Modules\Academics\Domain\Models\SchoolClass::all();
        $subjects = \App\Modules\Academics\Domain\Models\Subject::all();

        $stats = [
            'total'    => $homeworks->count(),
            'active'   => $homeworks->where('status', 'active')->count(),
            'overdue'  => $homeworks->filter(fn($h) => $h->due_status === 'overdue')->count(),
            'pending_grade' => HomeworkSubmission::where('status', 'submitted')->count(),
        ];

        return view('modules.homework.index', compact('homeworks', 'classes', 'subjects', 'stats'));
    }

    // ─── CREATE HOMEWORK ──────────────────────────────────────────────────────

    public function create()
    {
        $classes  = \App\Modules\Academics\Domain\Models\SchoolClass::all();
        $sections = \App\Modules\Academics\Domain\Models\Section::all();
        $subjects = \App\Modules\Academics\Domain\Models\Subject::all();
        return view('modules.homework.create', compact('classes', 'sections', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'                  => 'required|string|max:255',
            'description'            => 'nullable|string',
            'class_id'               => 'required|uuid',
            'section_id'             => 'nullable|uuid',
            'subject_id'             => 'required|uuid',
            'assigned_date'          => 'required|date',
            'due_date'               => 'required|date|after_or_equal:assigned_date',
            'due_time'               => 'required',
            'max_marks'              => 'required|integer|min:0',
            'submission_type'        => 'required|in:file,text,both',
            'allow_late_submission'  => 'nullable|boolean',
            'late_penalty_per_day'   => 'nullable|integer|min:0|max:100',
            'max_late_days'          => 'nullable|integer|min:0',
            'max_file_size_mb'       => 'nullable|integer|min:1|max:100',
            'allowed_file_types'     => 'nullable|array',
            'status'                 => 'required|in:active,draft,closed',
            'attachments.*'          => 'nullable|file|max:20480',
        ]);

        $data['school_id']             = session('school_id');
        $data['assigned_by']           = auth()->id();
        $data['allow_late_submission'] = $request->boolean('allow_late_submission');
        $data['late_penalty_per_day']  = $data['late_penalty_per_day'] ?? 0;
        $data['max_late_days']         = $data['max_late_days'] ?? 0;

        $homework = Homework::create($data);

        // Store teacher-uploaded reference attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('homework/attachments', 'public');
                HomeworkAttachment::create([
                    'homework_id' => $homework->id,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_path'   => $path,
                    'file_type'   => $file->getClientOriginalExtension(),
                    'file_size'   => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('homework.show', $homework->id)
            ->with('success', "Homework '{$homework->title}' created successfully!");
    }

    // ─── VIEW SINGLE HOMEWORK + SUBMISSION TRACKER ────────────────────────────

    public function show($id)
    {
        $homework = Homework::with([
            'schoolClass', 'section', 'subject', 'assignedBy',
            'attachments', 'submissions.student',
        ])->findOrFail($id);

        // Fetch all students in that class/section
        $query = \App\Modules\Student\Models\Student::where('class_id', $homework->class_id)
            ->where('status', 'active');
        if ($homework->section_id) {
            $query->where('section_id', $homework->section_id);
        }
        $students = $query->get();

        // Map submissions by student
        $submissionMap = $homework->submissions->keyBy('student_id');

        $submissionStats = [
            'total'     => $students->count(),
            'submitted' => $homework->submissions->count(),
            'not_submitted' => $students->count() - $homework->submissions->count(),
            'late'      => $homework->submissions->where('is_late', true)->count(),
            'graded'    => $homework->submissions->where('status', 'graded')->count(),
        ];

        return view('modules.homework.show', compact(
            'homework', 'students', 'submissionMap', 'submissionStats'
        ));
    }

    // ─── EDIT HOMEWORK ────────────────────────────────────────────────────────

    public function edit($id)
    {
        $homework = Homework::with('attachments')->findOrFail($id);
        $classes  = \App\Modules\Academics\Domain\Models\SchoolClass::all();
        $sections = \App\Modules\Academics\Domain\Models\Section::all();
        $subjects = \App\Modules\Academics\Domain\Models\Subject::all();
        return view('modules.homework.edit', compact('homework', 'classes', 'sections', 'subjects'));
    }

    public function update(Request $request, $id)
    {
        $homework = Homework::findOrFail($id);
        $data = $request->validate([
            'title'                 => 'required|string|max:255',
            'description'           => 'nullable|string',
            'class_id'              => 'required|uuid',
            'section_id'            => 'nullable|uuid',
            'subject_id'            => 'required|uuid',
            'assigned_date'         => 'required|date',
            'due_date'              => 'required|date',
            'due_time'              => 'required',
            'max_marks'             => 'required|integer',
            'submission_type'       => 'required|in:file,text,both',
            'allow_late_submission' => 'nullable|boolean',
            'late_penalty_per_day'  => 'nullable|integer|min:0|max:100',
            'max_late_days'         => 'nullable|integer|min:0',
            'status'                => 'required|in:active,draft,closed',
        ]);
        $data['allow_late_submission'] = $request->boolean('allow_late_submission');
        $homework->update($data);
        return redirect()->route('homework.show', $id)->with('success', 'Homework updated!');
    }

    public function destroy($id)
    {
        $homework = Homework::findOrFail($id);
        // Delete uploaded files
        foreach ($homework->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }
        $homework->delete();
        return redirect()->route('homework.index')->with('success', 'Homework deleted.');
    }

    public function updateStatus(Request $request, $id)
    {
        Homework::findOrFail($id)->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    // ─── DELETE ATTACHMENT ────────────────────────────────────────────────────

    public function deleteAttachment($id)
    {
        $att = HomeworkAttachment::findOrFail($id);
        Storage::disk('public')->delete($att->file_path);
        $att->delete();
        return back()->with('success', 'Attachment removed.');
    }

    // ─── STUDENT SUBMISSION ───────────────────────────────────────────────────

    public function submitForm($homeworkId, $studentId)
    {
        $homework = Homework::with('attachments')->findOrFail($homeworkId);
        $student  = \App\Modules\Student\Models\Student::findOrFail($studentId);
        $existing = HomeworkSubmission::where('homework_id', $homeworkId)
            ->where('student_id', $studentId)->first();

        // Check late status
        $dueDateTime = Carbon::parse($homework->due_date->format('Y-m-d') . ' ' . $homework->due_time);
        $isLate      = now()->greaterThan($dueDateTime);
        $lateDays    = $isLate ? (int) now()->diffInDays($dueDateTime) : 0;

        return view('modules.homework.submit', compact(
            'homework', 'student', 'existing', 'isLate', 'lateDays', 'dueDateTime'
        ));
    }

    public function submitHomework(Request $request, $homeworkId, $studentId)
    {
        $homework = Homework::findOrFail($homeworkId);

        // Check if submission is allowed
        if (!$homework->canSubmit() && $homework->status !== 'active') {
            return back()->with('error', 'Submission is closed for this homework.');
        }

        $request->validate([
            'submission_text' => 'nullable|string',
            'submission_file' => 'nullable|file|max:' . ($homework->max_file_size_mb * 1024),
        ]);

        $dueDateTime = Carbon::parse($homework->due_date->format('Y-m-d') . ' ' . $homework->due_time);
        $submittedAt = now();
        $isLate      = $submittedAt->greaterThan($dueDateTime);
        $lateDays    = $isLate ? (int) $submittedAt->diffInDays($dueDateTime) : 0;

        $filePath = null; $fileName = null; $fileType = null; $fileSize = 0;
        if ($request->hasFile('submission_file')) {
            $file     = $request->file('submission_file');
            $filePath = $file->store('homework/submissions', 'public');
            $fileName = $file->getClientOriginalName();
            $fileType = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
        }

        HomeworkSubmission::updateOrCreate(
            ['homework_id' => $homeworkId, 'student_id' => $studentId],
            [
                'school_id'       => session('school_id'),
                'submission_text' => $request->submission_text,
                'file_path'       => $filePath,
                'file_name'       => $fileName,
                'file_type'       => $fileType,
                'file_size'       => $fileSize,
                'submitted_at'    => $submittedAt,
                'is_late'         => $isLate,
                'late_days'       => $lateDays,
                'status'          => 'submitted',
            ]
        );

        return redirect()->route('homework.show', $homeworkId)
            ->with('success', ($isLate ? '⚠️ Late submission recorded' : '✅ Submitted on time') . ' for ' . \App\Modules\Student\Models\Student::find($studentId)?->full_name);
    }

    // ─── GRADE SUBMISSION ─────────────────────────────────────────────────────

    public function gradeSubmission(Request $request, $submissionId)
    {
        $submission = HomeworkSubmission::with('homework')->findOrFail($submissionId);
        $homework   = $submission->homework;

        $data = $request->validate([
            'marks_obtained'  => 'required|numeric|min:0|max:' . $homework->max_marks,
            'teacher_remarks' => 'nullable|string',
            'status'          => 'required|in:graded,returned,resubmit',
        ]);

        // Apply late penalty
        $penalty = 0;
        if ($submission->is_late && $homework->late_penalty_per_day > 0) {
            $penalty = min(
                $submission->late_days * $homework->late_penalty_per_day,
                100 // max 100% deduction
            );
        }

        $marksObtained = (float) $data['marks_obtained'];
        $deduction     = $marksObtained * $penalty / 100;
        $finalMarks    = max(0, $marksObtained - $deduction);

        $submission->update([
            'marks_obtained'       => $marksObtained,
            'late_penalty_applied' => $penalty,
            'final_marks'          => $finalMarks,
            'grade'                => HomeworkSubmission::gradeFromMarks($finalMarks, $homework->max_marks),
            'teacher_remarks'      => $data['teacher_remarks'],
            'status'               => $data['status'],
            'graded_at'            => now(),
            'graded_by'            => auth()->id(),
        ]);

        return back()->with('success', 'Submission graded! Final marks: ' . $finalMarks . '/' . $homework->max_marks
            . ($penalty > 0 ? " (−{$penalty}% late penalty applied)" : ''));
    }

    // ─── BULK GRADE ───────────────────────────────────────────────────────────

    public function bulkGrade(Request $request, $homeworkId)
    {
        $homework = Homework::findOrFail($homeworkId);
        $grades   = $request->input('grades', []);

        foreach ($grades as $submissionId => $marks) {
            if ($marks === '' || $marks === null) continue;

            $submission = HomeworkSubmission::find($submissionId);
            if (!$submission) continue;

            $penalty = 0;
            if ($submission->is_late && $homework->late_penalty_per_day > 0) {
                $penalty = min($submission->late_days * $homework->late_penalty_per_day, 100);
            }

            $marksObtained = (float) $marks;
            $finalMarks    = max(0, $marksObtained - ($marksObtained * $penalty / 100));

            $submission->update([
                'marks_obtained'       => $marksObtained,
                'late_penalty_applied' => $penalty,
                'final_marks'          => $finalMarks,
                'grade'                => HomeworkSubmission::gradeFromMarks($finalMarks, $homework->max_marks),
                'status'               => 'graded',
                'graded_at'            => now(),
                'graded_by'            => auth()->id(),
            ]);
        }

        return back()->with('success', 'Bulk grading saved!');
    }

    // ─── SUBMISSIONS VIEW ─────────────────────────────────────────────────────

    public function submissions(Request $request)
    {
        $submissions = HomeworkSubmission::with(['homework.subject', 'homework.schoolClass', 'student'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->is_late, fn($q) => $q->where('is_late', true))
            ->latest()
            ->get();

        $stats = [
            'total'    => $submissions->count(),
            'on_time'  => $submissions->where('is_late', false)->count(),
            'late'     => $submissions->where('is_late', true)->count(),
            'graded'   => $submissions->where('status', 'graded')->count(),
            'pending'  => $submissions->where('status', 'submitted')->count(),
        ];

        return view('modules.homework.submissions', compact('submissions', 'stats'));
    }
}
