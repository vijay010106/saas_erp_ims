<?php

namespace App\Modules\Reporting\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    // ─── REPORTS HUB (overview dashboard) ────────────────────────────────────
    public function index()
    {
        $schoolId = session('school_id');
        $year = request('year', date('Y'));

        $summary = [
            'total_students'  => DB::table('students')->where('school_id', $schoolId)->where('status','active')->count(),
            'total_staff'     => DB::table('users')->where('school_id', $schoolId)->whereNotNull('school_id')->count(),
            'fee_collected'   => DB::table('fee_payments')->where('school_id', $schoolId)->whereYear('payment_date', $year)->sum('amount_paid'),
            'fee_pending'     => DB::table('fee_payments')->where('school_id', $schoolId)->where('payment_status','pending')->sum('amount_paid'),
            'avg_attendance'  => $this->getSchoolAvgAttendance($schoolId, $year),
            'pass_percentage' => $this->getOverallPassPct($schoolId, $year),
        ];

        // Monthly fee collection (last 6 months)
        $feeChart = $this->getMonthlyFeeChart($schoolId, 6);

        // Attendance trend (last 7 days)
        $attendanceChart = $this->getAttendanceTrend($schoolId, 7);

        return view('modules.analytics.index', compact('summary', 'feeChart', 'attendanceChart', 'year'));
    }

    // ─── ACADEMIC PERFORMANCE ─────────────────────────────────────────────────
    public function academic(Request $request)
    {
        $schoolId   = session('school_id');
        $classId    = $request->class_id;
        $examId     = $request->exam_id;
        $subject    = $request->subject;
        $year       = $request->year ?? date('Y');

        // Classes for filter
        $classes = DB::table('classes')->where('school_id', $schoolId)->get();
        $exams   = DB::table('exams')->where('school_id', $schoolId)
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->get();

        // Overall stats
        $stats = [
            'total_students' => DB::table('students')->where('school_id', $schoolId)->where('status','active')->count(),
            'total_exams'    => DB::table('exams')->where('school_id', $schoolId)->count(),
            'avg_marks'      => $this->safeRound(DB::table('marks')->where('school_id', $schoolId)
                ->when($examId, fn($q) => $q->where('exam_id', $examId))
                ->when($classId, fn($q) => $q->whereHas ?? $q->where('class_id', $classId))
                ->avg('marks_obtained'), 1),
            'pass_pct'       => $this->getOverallPassPct($schoolId, $year),
        ];

        // Class-wise performance (avg marks per class)
        $classPerformance = DB::table('marks')
            ->join('students', 'marks.student_id', '=', 'students.id')
            ->join('classes',  'students.class_id', '=', 'classes.id')
            ->where('marks.school_id', $schoolId)
            ->when($examId, fn($q) => $q->where('marks.exam_id', $examId))
            ->select(
                'classes.name as class_name',
                DB::raw('AVG(marks.marks_obtained) as avg_marks'),
                DB::raw('AVG(marks.total_marks) as avg_total'),
                DB::raw('COUNT(DISTINCT marks.student_id) as student_count'),
                DB::raw('SUM(CASE WHEN marks.marks_obtained >= (marks.total_marks * 0.33) THEN 1 ELSE 0 END) as pass_count'),
                DB::raw('COUNT(marks.id) as total_records')
            )
            ->groupBy('classes.id', 'classes.name')
            ->orderBy('avg_marks', 'desc')
            ->get()
            ->map(function ($r) {
                $r->pass_pct = $r->total_records > 0 ? round(($r->pass_count / $r->total_records) * 100, 1) : 0;
                $r->avg_pct  = $r->avg_total  > 0 ? round(($r->avg_marks  / $r->avg_total)  * 100, 1) : 0;
                return $r;
            });

        // Subject-wise performance
        $subjectPerformance = DB::table('marks')
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->where('marks.school_id', $schoolId)
            ->when($examId, fn($q) => $q->where('marks.exam_id', $examId))
            ->when($classId, fn($q) => $q->join('students','marks.student_id','=','students.id')
                ->where('students.class_id', $classId))
            ->select(
                'subjects.name as subject_name',
                DB::raw('AVG(marks.marks_obtained) as avg_marks'),
                DB::raw('AVG(marks.total_marks) as avg_total'),
                DB::raw('MAX(marks.marks_obtained) as max_marks'),
                DB::raw('MIN(marks.marks_obtained) as min_marks'),
                DB::raw('COUNT(marks.id) as entries')
            )
            ->groupBy('subjects.id', 'subjects.name')
            ->orderBy('avg_marks', 'desc')
            ->get()
            ->map(function ($r) {
                $r->avg_pct = $r->avg_total > 0 ? round(($r->avg_marks / $r->avg_total) * 100, 1) : 0;
                return $r;
            });

        // Top performers
        $topStudents = DB::table('marks')
            ->join('students', 'marks.student_id', '=', 'students.id')
            ->join('users as u', 'students.user_id', '=', 'u.id')
            ->where('marks.school_id', $schoolId)
            ->when($examId, fn($q) => $q->where('marks.exam_id', $examId))
            ->when($classId, fn($q) => $q->where('students.class_id', $classId))
            ->select(
                'u.name as student_name',
                'students.id as student_id',
                DB::raw('SUM(marks.marks_obtained) as total_obtained'),
                DB::raw('SUM(marks.total_marks) as total_possible'),
                DB::raw('COUNT(marks.id) as subjects_count')
            )
            ->groupBy('students.id', 'u.name')
            ->having('subjects_count', '>', 0)
            ->orderBy('total_obtained', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($r) {
                $r->percentage = $r->total_possible > 0 ? round(($r->total_obtained / $r->total_possible) * 100, 1) : 0;
                return $r;
            });

        // Grade distribution (A/B/C/D/F)
        $gradeDistribution = $this->getGradeDistribution($schoolId, $examId, $classId);

        return view('modules.analytics.academic', compact(
            'classes', 'exams', 'stats', 'classPerformance',
            'subjectPerformance', 'topStudents', 'gradeDistribution',
            'classId', 'examId', 'year'
        ));
    }

    // ─── FEE ANALYTICS ───────────────────────────────────────────────────────
    public function fees(Request $request)
    {
        $schoolId  = session('school_id');
        $year      = $request->year ?? date('Y');
        $classId   = $request->class_id;
        $month     = $request->month;

        $classes = DB::table('classes')->where('school_id', $schoolId)->get();

        // Summary cards
        $stats = [
            'total_collected'  => DB::table('fee_payments')->where('school_id', $schoolId)
                ->whereYear('payment_date', $year)->where('payment_status', 'paid')->sum('amount_paid'),
            'total_pending'    => DB::table('fee_payments')->where('school_id', $schoolId)
                ->whereYear('payment_date', $year)->where('payment_status', 'pending')->sum('amount_paid'),
            'total_defaulters' => DB::table('fee_payments')->where('school_id', $schoolId)
                ->where('payment_status', 'pending')->distinct('student_id')->count('student_id'),
            'collection_rate'  => 0,
        ];
        $total = $stats['total_collected'] + $stats['total_pending'];
        $stats['collection_rate'] = $total > 0 ? round(($stats['total_collected'] / $total) * 100, 1) : 0;

        // Monthly collection trend (all months of selected year)
        $monthlyCollection = DB::table('fee_payments')
            ->where('school_id', $schoolId)
            ->whereYear('payment_date', $year)
            ->where('payment_status', 'paid')
            ->select(DB::raw('MONTH(payment_date) as month'), DB::raw('SUM(amount_paid) as total'))
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $monthlyChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyChart[] = [
                'month'  => Carbon::create(null, $m)->format('M'),
                'amount' => $monthlyCollection->get($m)->total ?? 0,
            ];
        }

        // Fee type-wise collection
        $feeTypeBreakdown = DB::table('fee_payments')
            ->join('fee_types', 'fee_payments.fee_type_id', '=', 'fee_types.id')
            ->where('fee_payments.school_id', $schoolId)
            ->whereYear('fee_payments.payment_date', $year)
            ->where('fee_payments.payment_status', 'paid')
            ->select('fee_types.name', DB::raw('SUM(fee_payments.amount_paid) as total'))
            ->groupBy('fee_types.id', 'fee_types.name')
            ->orderBy('total', 'desc')
            ->get();

        // Class-wise collection
        $classWise = DB::table('fee_payments')
            ->join('students', 'fee_payments.student_id', '=', 'students.id')
            ->join('classes',  'students.class_id', '=', 'classes.id')
            ->where('fee_payments.school_id', $schoolId)
            ->whereYear('fee_payments.payment_date', $year)
            ->select('classes.name as class_name',
                DB::raw('SUM(CASE WHEN fee_payments.payment_status="paid" THEN fee_payments.amount_paid ELSE 0 END) as collected'),
                DB::raw('SUM(CASE WHEN fee_payments.payment_status="pending" THEN fee_payments.amount_paid ELSE 0 END) as pending'),
                DB::raw('COUNT(DISTINCT fee_payments.student_id) as students'))
            ->groupBy('classes.id', 'classes.name')
            ->orderBy('collected', 'desc')
            ->get();

        // Payment mode distribution
        $paymentModes = DB::table('fee_payments')
            ->where('school_id', $schoolId)
            ->whereYear('payment_date', $year)
            ->where('payment_status', 'paid')
            ->select('payment_mode', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount_paid) as total'))
            ->groupBy('payment_mode')
            ->get();

        // Top defaulters
        $defaulters = DB::table('fee_payments')
            ->join('students', 'fee_payments.student_id', '=', 'students.id')
            ->join('users as u', 'students.user_id', '=', 'u.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('fee_payments.school_id', $schoolId)
            ->where('fee_payments.payment_status', 'pending')
            ->select('u.name as student_name', 'classes.name as class_name',
                DB::raw('SUM(fee_payments.amount_paid) as due_amount'),
                DB::raw('MIN(fee_payments.due_date) as oldest_due'))
            ->groupBy('students.id', 'u.name', 'classes.name')
            ->orderBy('due_amount', 'desc')
            ->limit(10)
            ->get();

        return view('modules.analytics.fees', compact(
            'stats', 'monthlyChart', 'feeTypeBreakdown', 'classWise',
            'paymentModes', 'defaulters', 'classes', 'year'
        ));
    }

    // ─── ATTENDANCE ANALYTICS ─────────────────────────────────────────────────
    public function attendance(Request $request)
    {
        $schoolId = session('school_id');
        $classId  = $request->class_id;
        $month    = $request->month ?? date('m');
        $year     = $request->year  ?? date('Y');

        $classes = DB::table('classes')->where('school_id', $schoolId)->get();

        // Summary
        $period = Carbon::create($year, $month);
        $totalWorkingDays = $period->daysInMonth;

        $stats = [
            'avg_present_pct'   => $this->getSchoolAvgAttendance($schoolId, $year),
            'perfect_attendance'=> 0, // students with 100%
            'chronic_absentees' => 0, // <75%
            'total_students'    => DB::table('students')->where('school_id', $schoolId)->where('status','active')
                ->when($classId, fn($q) => $q->where('class_id', $classId))->count(),
        ];

        // Daily attendance trend (this month)
        $dailyTrend = DB::table('attendances')
            ->where('school_id', $schoolId)
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->select('date',
                DB::raw('SUM(CASE WHEN status="present" THEN 1 ELSE 0 END) as present'),
                DB::raw('SUM(CASE WHEN status="absent" THEN 1 ELSE 0 END) as absent'),
                DB::raw('SUM(CASE WHEN status="late" THEN 1 ELSE 0 END) as late'),
                DB::raw('COUNT(*) as total'))
            ->groupBy('date')->orderBy('date')->get();

        // Class-wise attendance %
        $classWise = DB::table('attendances')
            ->join('classes', 'attendances.class_id', '=', 'classes.id')
            ->where('attendances.school_id', $schoolId)
            ->whereYear('attendances.date', $year)->whereMonth('attendances.date', $month)
            ->select('classes.name as class_name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN attendances.status="present" THEN 1 ELSE 0 END) as present'),
                DB::raw('SUM(CASE WHEN attendances.status="absent" THEN 1 ELSE 0 END) as absent'))
            ->groupBy('classes.id', 'classes.name')
            ->orderBy('present', 'desc')
            ->get()
            ->map(function ($r) {
                $r->pct = $r->total > 0 ? round(($r->present / $r->total) * 100, 1) : 0;
                return $r;
            });

        // Student-wise extremes (best and worst)
        $studentAttendance = DB::table('attendances')
            ->join('students', 'attendances.student_id', '=', 'students.id')
            ->join('users as u', 'students.user_id', '=', 'u.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('attendances.school_id', $schoolId)
            ->whereYear('attendances.date', $year)->whereMonth('attendances.date', $month)
            ->when($classId, fn($q) => $q->where('attendances.class_id', $classId))
            ->select('u.name as student_name', 'classes.name as class_name',
                DB::raw('COUNT(*) as total_days'),
                DB::raw('SUM(CASE WHEN attendances.status="present" THEN 1 ELSE 0 END) as present_days'))
            ->groupBy('students.id', 'u.name', 'classes.name')
            ->get()
            ->map(function ($r) {
                $r->pct = $r->total_days > 0 ? round(($r->present_days / $r->total_days) * 100, 1) : 0;
                return $r;
            });

        $stats['perfect_attendance'] = $studentAttendance->where('pct', 100)->count();
        $stats['chronic_absentees']  = $studentAttendance->where('pct', '<', 75)->count();

        $topAttendees  = $studentAttendance->sortByDesc('pct')->take(5)->values();
        $absentees     = $studentAttendance->sortBy('pct')->take(5)->values();

        // Day-of-week pattern
        $dayPattern = DB::table('attendances')
            ->where('school_id', $schoolId)
            ->whereYear('date', $year)
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->select(DB::raw('DAYOFWEEK(date) as dow'),
                DB::raw('SUM(CASE WHEN status="present" THEN 1 ELSE 0 END) as present'),
                DB::raw('COUNT(*) as total'))
            ->groupBy(DB::raw('DAYOFWEEK(date)'))->orderBy('dow')->get()
            ->map(function ($r) {
                $r->label = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'][$r->dow - 1];
                $r->pct   = $r->total > 0 ? round(($r->present / $r->total) * 100, 1) : 0;
                return $r;
            });

        return view('modules.analytics.attendance', compact(
            'stats', 'dailyTrend', 'classWise', 'topAttendees',
            'absentees', 'dayPattern', 'classes', 'classId', 'month', 'year'
        ));
    }

    // ─── TEACHER PERFORMANCE ──────────────────────────────────────────────────
    public function teachers(Request $request)
    {
        $schoolId = session('school_id');
        $month    = $request->month ?? date('m');
        $year     = $request->year  ?? date('Y');

        // Teacher list with attendance, homework, exams
        $teachers = DB::table('users')
            ->where('users.school_id', $schoolId)
            ->whereNotNull('users.school_id')
            ->leftJoin('staff', 'users.id', '=', 'staff.user_id')
            ->select('users.id','users.name','users.email',
                'staff.designation',
                'staff.department',
                DB::raw("COALESCE(staff.join_date, users.created_at) as join_date"))
            ->get();

        // Homework given per teacher this month
        $homeworkStats = DB::table('homeworks')
            ->where('school_id', $schoolId)
            ->whereYear('due_date', $year)->whereMonth('due_date', $month)
            ->select('assigned_by', DB::raw('COUNT(*) as count'))
            ->groupBy('assigned_by')
            ->pluck('count', 'assigned_by');

        // Staff attendance this month
        $staffAttendance = DB::table('staff_attendances')
            ->where('school_id', $schoolId)
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->select('staff_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status="present" THEN 1 ELSE 0 END) as present'))
            ->groupBy('staff_id')
            ->pluck(DB::raw('IF(total>0, ROUND(present/total*100,1), 0)'), 'staff_id');

        // Marks entry count per teacher
        $marksEntry = DB::table('marks')
            ->where('school_id', $schoolId)
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)
            ->select('created_by', DB::raw('COUNT(*) as count'))
            ->groupBy('created_by')
            ->pluck('count', 'created_by');

        // Build teacher performance table
        $teacherData = $teachers->map(function ($t) use ($homeworkStats, $staffAttendance, $marksEntry) {
            return [
                'id'           => $t->id,
                'name'         => $t->name,
                'email'        => $t->email,
                'designation'  => $t->designation ?? 'Teacher',
                'department'   => $t->department ?? '—',
                'homework_cnt' => $homeworkStats[$t->id] ?? 0,
                'attendance_pct'=> $staffAttendance[$t->id] ?? 0,
                'marks_entry'  => $marksEntry[$t->id] ?? 0,
                'score'        => 0,
            ];
        })->map(function ($t) {
            // Simple composite score (weighted)
            $t['score'] = round(
                ($t['attendance_pct'] * 0.5) +
                (min($t['homework_cnt'], 20) * 1.5) +
                (min($t['marks_entry'],  50) * 0.5)
            );
            return $t;
        })->sortByDesc('score')->values();

        // Stats
        $stats = [
            'total_teachers'   => $teachers->count(),
            'avg_attendance'   => $staffAttendance->avg() ?? 0,
            'avg_homework'     => $homeworkStats->avg() ?? 0,
            'top_performer'    => $teacherData->first()['name'] ?? '—',
        ];

        return view('modules.analytics.teachers', compact(
            'teacherData', 'stats', 'month', 'year'
        ));
    }

    // ─── EXPENSE REPORT ───────────────────────────────────────────────────────
    public function expenses(Request $request)
    {
        $schoolId = session('school_id');
        $year     = $request->year ?? date('Y');
        $month    = $request->month;
        $category = $request->category;

        // Try expense table — fallback gracefully if not present
        $expenseTableExists = $this->tableExists('school_expenses');

        $expenses      = collect();
        $monthlyChart  = [];
        $categoryBreak = collect();
        $stats = ['total_expense' => 0, 'this_month' => 0, 'avg_monthly' => 0, 'top_category' => '—'];

        if ($expenseTableExists) {
            $expenses = DB::table('school_expenses')
                ->where('school_id', $schoolId)
                ->whereYear('expense_date', $year)
                ->when($month,    fn($q) => $q->whereMonth('expense_date', $month))
                ->when($category, fn($q) => $q->where('category', $category))
                ->orderBy('expense_date', 'desc')
                ->get();

            $stats['total_expense'] = DB::table('school_expenses')->where('school_id', $schoolId)->whereYear('expense_date', $year)->sum('amount');
            $stats['this_month']    = DB::table('school_expenses')->where('school_id', $schoolId)->whereYear('expense_date', $year)->whereMonth('expense_date', date('m'))->sum('amount');
            $stats['avg_monthly']   = $stats['total_expense'] / 12;

            $categoryBreak = DB::table('school_expenses')
                ->where('school_id', $schoolId)->whereYear('expense_date', $year)
                ->select('category', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('category')->orderBy('total','desc')->get();

            $stats['top_category'] = $categoryBreak->first()->category ?? '—';

            for ($m = 1; $m <= 12; $m++) {
                $amt = DB::table('school_expenses')->where('school_id', $schoolId)
                    ->whereYear('expense_date', $year)->whereMonth('expense_date', $m)->sum('amount');
                $monthlyChart[] = ['month' => Carbon::create(null, $m)->format('M'), 'amount' => $amt];
            }
        }

        // Also pull fee income vs expense comparison
        $feeIncome = [];
        for ($m = 1; $m <= 12; $m++) {
            $feeIncome[] = [
                'month'  => Carbon::create(null, $m)->format('M'),
                'income' => DB::table('fee_payments')->where('school_id', $schoolId)
                    ->whereYear('payment_date', $year)->whereMonth('payment_date', $m)
                    ->where('payment_status','paid')->sum('amount_paid'),
                'expense'=> $monthlyChart[$m-1]['amount'] ?? 0,
            ];
        }

        $categories = $expenseTableExists
            ? DB::table('school_expenses')->where('school_id', $schoolId)->distinct()->pluck('category')
            : collect(['Salaries','Utilities','Maintenance','Supplies','Events','Other']);

        return view('modules.analytics.expenses', compact(
            'expenses', 'stats', 'monthlyChart', 'categoryBreak',
            'feeIncome', 'categories', 'year', 'month', 'category',
            'expenseTableExists'
        ));
    }

    // ─── HELPERS ──────────────────────────────────────────────────────────────
    private function getSchoolAvgAttendance($schoolId, $year): float
    {
        $row = DB::table('attendances')->where('school_id', $schoolId)->whereYear('date', $year)
            ->select(DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN status="present" THEN 1 ELSE 0 END) as present'))->first();
        return ($row && $row->total > 0) ? round(($row->present / $row->total) * 100, 1) : 0;
    }

    private function getOverallPassPct($schoolId, $year): float
    {
        $total = DB::table('marks')->where('school_id', $schoolId)->whereYear('created_at', $year)->count();
        if (!$total) return 0;
        $passed = DB::table('marks')->where('school_id', $schoolId)->whereYear('created_at', $year)
            ->whereRaw('marks_obtained >= (total_marks * 0.33)')->count();
        return round(($passed / $total) * 100, 1);
    }

    private function getMonthlyFeeChart($schoolId, int $months): array
    {
        $chart = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $chart[] = [
                'month'  => $d->format('M Y'),
                'amount' => DB::table('fee_payments')->where('school_id', $schoolId)
                    ->whereYear('payment_date', $d->year)->whereMonth('payment_date', $d->month)
                    ->where('payment_status','paid')->sum('amount_paid'),
            ];
        }
        return $chart;
    }

    private function getAttendanceTrend($schoolId, int $days): array
    {
        $chart = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $row = DB::table('attendances')->where('school_id', $schoolId)->whereDate('date', $d)
                ->select(DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN status="present" THEN 1 ELSE 0 END) as present'))->first();
            $chart[] = [
                'date'    => now()->subDays($i)->format('d M'),
                'present' => $row->present ?? 0,
                'total'   => $row->total   ?? 0,
                'pct'     => ($row && $row->total > 0) ? round(($row->present / $row->total) * 100) : 0,
            ];
        }
        return $chart;
    }

    private function getGradeDistribution($schoolId, $examId, $classId): array
    {
        $grades = ['A+' => [90,100], 'A' => [80,89], 'B' => [70,79], 'C' => [60,69], 'D' => [50,59], 'F' => [0,49]];
        $dist   = [];
        $total  = DB::table('marks')->where('school_id', $schoolId)
            ->when($examId, fn($q) => $q->where('exam_id', $examId))->count();
        foreach ($grades as $label => [$min, $max]) {
            $count = DB::table('marks')->where('school_id', $schoolId)
                ->when($examId, fn($q) => $q->where('exam_id', $examId))
                ->whereRaw("(marks_obtained/total_marks*100) BETWEEN ? AND ?", [$min, $max])
                ->count();
            $dist[] = ['label' => $label, 'count' => $count, 'pct' => $total > 0 ? round(($count/$total)*100,1) : 0];
        }
        return $dist;
    }

    private function safeRound($val, int $dp = 1): float { return round((float)$val, $dp); }
    private function tableExists(string $table): bool { try { DB::table($table)->limit(1)->get(); return true; } catch (\Exception $e) { return false; } }
}
