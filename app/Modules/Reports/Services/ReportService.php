<?php

namespace App\Modules\Reports\Services;

use App\Models\FeeAllocation;
use App\Models\Attendance;
use App\Models\Mark;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Get Fee Collection Report Data
     */
    public function getFeeReport(string $schoolId)
    {
        return Cache::remember("fee_report_{$schoolId}", 3600, function () use ($schoolId) {
            return [
                'total_receivable' => FeeAllocation::where('school_id', $schoolId)->sum('amount'),
                'total_collected' => FeeAllocation::where('school_id', $schoolId)->sum('paid_amount'),
                'total_pending' => FeeAllocation::where('school_id', $schoolId)->get()->sum('balance'),
                'collection_by_group' => DB::table('fee_allocations')
                    ->join('fee_masters', 'fee_allocations.fee_master_id', '=', 'fee_masters.id')
                    ->join('fee_groups', 'fee_masters.fee_group_id', '=', 'fee_groups.id')
                    ->where('fee_allocations.school_id', $schoolId)
                    ->select('fee_groups.name', DB::raw('SUM(fee_allocations.paid_amount) as total_paid'))
                    ->groupBy('fee_groups.name')
                    ->get()
            ];
        });
    }

    /**
     * Get Attendance Report Data
     */
    public function getAttendanceReport(string $schoolId)
    {
        return Cache::remember("attendance_report_{$schoolId}", 3600, function () use ($schoolId) {
            return DB::table('attendances')
                ->where('school_id', $schoolId)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();
        });
    }

    /**
     * Get Results Report Data
     */
    public function getResultReport(string $schoolId)
    {
        return Cache::remember("result_report_{$schoolId}", 3600, function () use ($schoolId) {
            return DB::table('marks')
                ->where('school_id', $schoolId)
                ->select(DB::raw('CASE WHEN (marks_obtained / total_marks * 100) >= 40 THEN "Pass" ELSE "Fail" END as result'), DB::raw('count(*) as count'))
                ->groupBy('result')
                ->get();
        });
    }
}
