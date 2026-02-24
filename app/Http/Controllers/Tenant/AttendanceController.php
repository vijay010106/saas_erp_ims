<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveApplication;
use App\Models\Student;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // DAILY ATTENDANCE
    // ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $classes = SchoolClass::with('sections')->get();
        $activeYear = AcademicYear::where('is_active', true)->first();

        $date     = $request->date ?? today()->format('Y-m-d');
        $classId  = $request->class_id;
        $sectionId = $request->section_id;
        $students = collect();
        $attendanceMap = collect();

        if ($classId) {
            $students = Student::with(['section', 'parent'])
                ->where('class_id', $classId)
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();

            $attendanceMap = Attendance::whereIn('student_id', $students->pluck('id'))
                ->whereDate('date', $date)
                ->get()
                ->keyBy('student_id');
        }

        return view('modules.attendance.index', compact(
            'classes', 'activeYear', 'date', 'classId', 'sectionId', 'students', 'attendanceMap'
        ));
    }

    public function save(Request $request)
    {
        $request->validate([
            'date'             => 'required|date',
            'class_id'         => 'required|uuid',
            'academic_year_id' => 'required|uuid',
            'attendance'       => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->attendance as $studentId => $data) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'date'       => $request->date,
                    ],
                    [
                        'school_id'        => session('school_id'),
                        'academic_year_id' => $request->academic_year_id,
                        'class_id'         => $request->class_id,
                        'section_id'       => $request->section_id,
                        'status'           => $data['status'],
                        'note'             => $data['note'] ?? null,
                        'check_in_time'    => $data['check_in_time'] ?? null,
                        'source'           => 'manual',
                        'marked_by'        => auth()->id(),
                    ]
                );
            }
        });

        return back()->with('success', 'Attendance saved for ' . Carbon::parse($request->date)->format('d M Y'));
    }

    // ─────────────────────────────────────────────────────────────
    // MONTHLY REPORT
    // ─────────────────────────────────────────────────────────────

    public function report(Request $request)
    {
        $classes   = SchoolClass::with('sections')->get();
        $classId   = $request->class_id;
        $sectionId = $request->section_id;
        $month     = $request->month ?? now()->format('Y-m');

        [$year, $monthNum] = explode('-', $month);
        $daysInMonth = Carbon::create($year, $monthNum)->daysInMonth;
        $days = range(1, $daysInMonth);

        $students = collect();
        $report   = collect();

        if ($classId) {
            $students = Student::where('class_id', $classId)
                ->when($sectionId, fn($q) => $q->where('section_id', $sectionId))
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();

            $attendances = Attendance::whereIn('student_id', $students->pluck('id'))
                ->whereYear('date', $year)->whereMonth('date', $monthNum)
                ->get();

            foreach ($students as $student) {
                $studentAtt = $attendances->where('student_id', $student->id)->keyBy(fn($a) => $a->date->day);
                $report[$student->id] = [
                    'student'  => $student,
                    'days'     => $studentAtt,
                    'present'  => $studentAtt->where('status', 'present')->count(),
                    'absent'   => $studentAtt->where('status', 'absent')->count(),
                    'late'     => $studentAtt->where('status', 'late')->count(),
                    'half_day' => $studentAtt->where('status', 'half_day')->count(),
                ];
            }
        }

        return view('modules.attendance.monthly_report', compact(
            'classes', 'classId', 'sectionId', 'month', 'days', 'daysInMonth', 'report', 'year', 'monthNum'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    // LEAVE APPLICATIONS
    // ─────────────────────────────────────────────────────────────

    public function leaves(Request $request)
    {
        $leaves = LeaveApplication::with(['student.schoolClass', 'student.section'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $students = Student::where('status', 'active')->orderBy('first_name')->get();

        return view('modules.attendance.leaves', compact('leaves', 'students'));
    }

    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|uuid|exists:students,id',
            'from_date'   => 'required|date',
            'to_date'     => 'required|date|after_or_equal:from_date',
            'reason'      => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $validated['school_id'] = session('school_id');
        LeaveApplication::create($validated);

        return back()->with('success', 'Leave application submitted successfully.');
    }

    public function approveLeave(string $id)
    {
        $leave = LeaveApplication::findOrFail($id);
        $leave->update(['status' => 'approved', 'approved_by' => auth()->id()]);

        // Auto-mark the student as "on leave" (absent with note) for those days
        $dates = collect();
        $date = $leave->from_date->copy();
        while ($date <= $leave->to_date) {
            $dates->push($date->format('Y-m-d'));
            $date->addDay();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        foreach ($dates as $d) {
            Attendance::updateOrCreate(
                ['student_id' => $leave->student_id, 'date' => $d],
                [
                    'school_id'        => session('school_id'),
                    'academic_year_id' => optional($activeYear)->id,
                    'status'           => 'absent',
                    'note'             => 'Leave: ' . $leave->reason,
                    'source'           => 'leave',
                ]
            );
        }

        return back()->with('success', 'Leave approved and attendance marked.');
    }

    public function rejectLeave(Request $request, string $id)
    {
        $leave = LeaveApplication::findOrFail($id);
        $leave->update([
            'status'  => 'rejected',
            'remarks' => $request->remarks ?? 'Rejected by admin',
        ]);
        return back()->with('success', 'Leave rejected.');
    }

    // ─────────────────────────────────────────────────────────────
    // QR ATTENDANCE
    // ─────────────────────────────────────────────────────────────

    public function qrPage()
    {
        return view('modules.attendance.qr');
    }

    // API endpoint hit when student scans QR code
    public function qrScan(Request $request)
    {
        $token = $request->token;
        $student = Student::where('admission_number', $token)->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        $activeYear = AcademicYear::where('is_active', true)->first();

        $att = Attendance::updateOrCreate(
            ['student_id' => $student->id, 'date' => today()],
            [
                'school_id'        => session('school_id'),
                'academic_year_id' => optional($activeYear)->id,
                'class_id'         => $student->class_id,
                'section_id'       => $student->section_id,
                'status'           => 'present',
                'source'           => 'qr',
                'check_in_time'    => now()->format('H:i:s'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance marked for ' . $student->first_name . ' ' . $student->last_name,
            'student' => $student->only(['first_name', 'last_name', 'admission_number']),
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // BIOMETRIC API WEBHOOK
    // ─────────────────────────────────────────────────────────────

    public function biometricPage()
    {
        return view('modules.attendance.biometric');
    }

    public function biometricWebhook(Request $request)
    {
        // Accept raw log from biometric device and queue for processing
        $data = $request->validate([
            'device_id'   => 'required|string',
            'student_id'  => 'nullable|string',
            'scanned_at'  => 'nullable|date_format:Y-m-d H:i:s',
            'raw_data'    => 'nullable|string',
        ]);

        \App\Models\AttendanceLog::create([
            'school_id'  => session('school_id') ?? $request->header('X-School-Id'),
            'device_id'  => $data['device_id'],
            'student_id' => $data['student_id'],
            'source'     => 'biometric',
            'raw_data'   => $data['raw_data'] ?? null,
            'scanned_at' => $data['scanned_at'] ?? now(),
        ]);

        // Try to immediately process
        $student = Student::where('admission_number', $data['student_id'])->first();
        if ($student) {
            $activeYear = AcademicYear::where('is_active', true)->first();
            Attendance::updateOrCreate(
                ['student_id' => $student->id, 'date' => today()],
                [
                    'school_id'        => $student->school_id,
                    'academic_year_id' => optional($activeYear)->id,
                    'class_id'         => $student->class_id,
                    'section_id'       => $student->section_id,
                    'status'           => 'present',
                    'source'           => 'biometric',
                    'check_in_time'    => now()->format('H:i:s'),
                ]
            );
        }

        return response()->json(['received' => true]);
    }

    // ─────────────────────────────────────────────────────────────
    // SMS ALERT TO PARENTS
    // ─────────────────────────────────────────────────────────────

    public function sendSmsAlerts(Request $request)
    {
        $date    = $request->date ?? today()->format('Y-m-d');
        $classId = $request->class_id;

        $absents = Attendance::with(['student.parent'])
            ->whereDate('date', $date)
            ->where('status', 'absent')
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->get();

        $sentCount = 0;
        foreach ($absents as $att) {
            $parent = optional($att->student)->parent;
            if (!$parent) continue;

            $phone   = $parent->father_phone ?? $parent->mother_phone ?? null;
            $name    = $att->student->first_name . ' ' . $att->student->last_name;
            $message = "Dear Parent, {$name} was ABSENT on " . Carbon::parse($date)->format('d M Y') . ". Please contact school if required.";

            // Stubbed SMS — integrate your SMS gateway (Twilio, MSG91, etc.) here
            // \App\Services\SmsService::send($phone, $message);
            \Log::info("SMS to {$phone}: {$message}");
            $sentCount++;
        }

        return back()->with('success', "SMS alerts queued for {$sentCount} absent student(s).");
    }

    // ─────────────────────────────────────────────────────────────
    // AJAX: GET SECTIONS BY CLASS
    // ─────────────────────────────────────────────────────────────

    public function sectionsByClass(string $classId)
    {
        return response()->json(Section::where('class_id', $classId)->get(['id', 'name']));
    }
}
