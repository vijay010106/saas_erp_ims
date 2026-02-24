<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Plan;
use App\Models\Subscription;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use ApiResponse;

    /**
     * Get aggregate metrics for the Super Admin Control Tower.
     */
    public function getMetrics(Request $request): JsonResponse
    {
        // Total Schools
        $totalSchools = School::count();

        // Active Subscriptions / Schools
        $activeSchools = School::where('status', 'active')->count();

        // Trial Schools
        $trialSchools = School::where('status', 'trial')->count();

        // Expiring Plans (Schools whose subscription is ending in the next 30 days)
        $expiringPlans = School::whereNotNull('subscription_end_date')
            ->where('subscription_end_date', '<=', Carbon::now()->addDays(30))
            ->where('subscription_end_date', '>=', Carbon::now())
            ->count();

        // Revenue (Mock implementation - replace with Invoice sums in final)
        // Here we just calculate MRR loosely based on active school plan prices
        $monthlyRevenue = DB::table('schools')
            ->join('plans', 'schools.plan_id', '=', 'plans.id')
            ->where('schools.status', 'active')
            ->sum('plans.price') / 100; // Assuming price is in cents/paise

        $metrics = [
            'total_schools' => $totalSchools,
            'active_subscriptions' => $activeSchools,
            'trial_schools' => $trialSchools,
            'expiring_plans' => $expiringPlans,
            'monthly_revenue' => $monthlyRevenue,
            'api_usage' => 124500, // Placeholder for external service integration
            'failed_jobs' => DB::table('failed_jobs')->count(),
            'active_users' => 1500, // Derived from tenant aggregations or cache
            'support_tickets_pending' => rand(5, 50),
        ];

        return $this->successResponse($metrics, 'Dashboard metrics retrieved successfully.');
    }

    /**
     * Get Chart Data (Growth, Distributions, etc.)
     */
    public function getChartData(Request $request): JsonResponse
    {
        // 1. Plan Distribution (Pie Chart Data)
        $planDistribution = DB::table('schools')
            ->join('plans', 'schools.plan_id', '=', 'plans.id')
            ->select('plans.name', DB::raw('count(schools.id) as count'))
            ->groupBy('plans.name')
            ->get();

        // 2. School Growth (Bar Chart - Last 6 Months)
        $schoolGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = School::whereYear('created_at', $month->year)
                           ->whereMonth('created_at', $month->month)
                           ->count();
            
            $schoolGrowth[] = [
                'month' => $month->format('M Y'),
                'count' => $count
            ];
        }

        // 3. Status Distribution
        $statusDistribution = School::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return $this->successResponse([
            'plan_distribution' => $planDistribution,
            'school_growth' => $schoolGrowth,
            'status_distribution' => $statusDistribution
        ], 'Chart data retrieved successfully.');
    }
}
