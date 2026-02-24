<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\SuperAdmin\Services\SuperAdminService;
use App\Traits\ApiResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    protected SuperAdminService $superAdminService;
    protected \App\Modules\Finance\Application\Services\FinanceService $financeService;

    public function __construct(
        SuperAdminService $superAdminService,
        \App\Modules\Finance\Application\Services\FinanceService $financeService
    ) {
        $this->superAdminService = $superAdminService;
        $this->financeService = $financeService;
    }

    /**
     * Show the Admin Dashboard.
     */
    public function index(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();

        // 1. Redirect Super Admin to their dedicated Control Tower
        if ($user->hasRole('super-admin')) {
            return redirect()->route('superadmin.dashboard.index');
        }

        // 2. Otherwise, treat as a Tenant Admin (School Admin)
        if ($user->school_id && !session()->has('school_id')) {
            session(['school_id' => $user->school_id]);
        }

        $schoolId = session('school_id');

        // Fetch Tenant Specific Stats
        $collectionStats = $this->financeService->getCollectionStats();
        
        $stats = [
            'total_students' => \App\Models\Student::count(),
            'total_staff' => \App\Modules\HR\Domain\Models\Staff::count(),
            'total_teachers' => \App\Modules\HR\Domain\Models\Staff::where('designation', 'Teacher')->count(),
            'today_fees' => $collectionStats['today_collection'],
            'month_fees' => $collectionStats['month_collection'],
            'pending_fees_count' => $collectionStats['pending_fees'],
            'pending_fees_amount' => \App\Models\FeeAllocation::where('status', 'Unpaid')->sum('amount'), // Basic sum for overview
            'attendance_rate' => $this->calculateTodayAttendanceRate(),
            'active_exams' => \App\Models\Exam::whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now())->count(),
            'upcoming_exams' => \App\Models\Exam::whereDate('start_date', '>', now())->limit(5)->get(),
        ];

        // Mock/Placeholder Data for pending modules
        $alerts = [
            'homework_pending' => 0,
            'leave_requests' => 0,
            'transport_alerts' => 0,
            'inventory_alerts' => 0,
        ];

        $recent_activities = \Illuminate\Support\Facades\DB::table('school_activity_logs')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Chart 1: Fee Collection Trend (Last 7 Days)
        $feeTrend = $this->getFeeTrendData();

        // Chart 2: Attendance Trend (Last 7 Days)
        $attendanceTrend = $this->getAttendanceTrendData();

        // Chart 3: Admission Growth (Last 6 Months)
        $admissionTrend = $this->getAdmissionGrowthData();

        // Chart 4: Expense vs Income (Mock Comparison)
        $financeComparison = $this->getFinanceComparisonData();

        // Birthdays (Sorted in PHP for cross-database compatibility, especially SQLite)
        $birthdays = \App\Models\Student::whereMonth('dob', now()->month)
            ->whereDay('dob', '>=', now()->day)
            ->get()
            ->sortBy(function($student) {
                return \Carbon\Carbon::parse($student->dob)->day;
            })
            ->take(5);

        return view('modules.dashboard.index', compact(
            'stats', 
            'alerts',
            'recent_activities', 
            'feeTrend', 
            'attendanceTrend', 
            'admissionTrend', 
            'financeComparison',
            'birthdays'
        ));
    }

    private function calculateTodayAttendanceRate()
    {
        $totalStudents = \App\Models\Student::count();
        if ($totalStudents === 0) return '0%';

        $presentCount = \App\Models\Attendance::whereDate('attendance_date', now()->toDateString())
            ->where('status', 'present')
            ->count();

        return round(($presentCount / $totalStudents) * 100) . '%';
    }

    private function getFeeTrendData()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $data['labels'][] = now()->subDays($i)->format('d M');
            $data['data'][] = \App\Models\FeePayment::whereDate('payment_date', $date)->sum('amount');
        }
        return $data;
    }

    private function getAttendanceTrendData()
    {
        $data = [];
        $totalStudents = \App\Models\Student::count();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $data['labels'][] = now()->subDays($i)->format('d M');
            $present = \App\Models\Attendance::whereDate('attendance_date', $date)->where('status', 'present')->count();
            $data['data'][] = $totalStudents > 0 ? round(($present / $totalStudents) * 100) : 0;
        }
        return $data;
    }

    private function getAdmissionGrowthData()
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $data['labels'][] = $month->format('M');
            $data['data'][] = \App\Models\Student::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }
        return $data;
    }

    private function getFinanceComparisonData()
    {
        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'income' => [45000, 52000, 48000, 61000, 55000, 67000],
            'expense' => [32000, 35000, 33000, 38000, 36000, 40000]
        ];
    }

    /**
     * Get Dashboard Analytics for API.
     */
    public function apiAnalytics(): JsonResponse
    {
        $stats = $this->superAdminService->getDashboardStats();
        return $this->successResponse($stats, 'Dashboard analytics fetched successfully');
    }
}
