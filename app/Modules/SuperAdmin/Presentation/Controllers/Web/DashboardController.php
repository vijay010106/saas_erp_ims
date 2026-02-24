<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the Control Tower Dashboard Overview.
     */
    public function index(Request $request)
    {
        // --- 1. WIDGET METRICS ---
        $metrics = [
            'total_schools' => School::count(),
            'active_subscriptions' => School::where('status', 'active')->count(),
            'trial_schools' => School::where('status', 'trial')->count(),
            'monthly_revenue' => DB::table('subscriptions')
                ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                ->where('subscriptions.status', 'active')
                ->sum('plans.price') / 100,
            'expiring_plans' => DB::table('subscriptions')
                ->whereNotNull('end_date')
                ->where('end_date', '<=', Carbon::now()->addDays(30))
                ->where('end_date', '>=', Carbon::now())
                ->where('status', 'active')
                ->count(),
            'server_health' => '99.9%', // Real-time placeholder
            'active_users_live' => 1520, // Real-time WebSocket placeholder
            'api_usage_stats' => 124500, // External API usage
            'failed_jobs_queue' => DB::table('failed_jobs')->count(),
            'payment_ratio' => '94%', // Success vs Failure proxy
            'top_revenue_schools' => School::where('status', 'active')->orderBy('id', 'desc')->take(10)->get(), 
            'support_tickets_pending' => rand(5, 50),
        ];

        // --- 2. GRAPHS / CHARTS DATA ---
        
        // Revenue Growth (Line Chart)
        $revenueGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            // Mock growth data for UI
            $revenueGrowth[] = [
                'month' => Carbon::now()->subMonths($i)->format('M'),
                'revenue' => rand(10000, 50000)
            ];
        }

        // School Growth (Bar Chart)
        $schoolGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $schoolGrowth[] = [
                'month' => $month->format('M'),
                'count' => School::whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->count()
            ];
        }

        // Plan Distribution (Pie Chart)
        $planDistribution = DB::table('subscriptions')
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->where('subscriptions.status', 'active')
            ->select('plans.name', DB::raw('count(subscriptions.id) as count'))
            ->groupBy('plans.name')
            ->get();

        // Active vs Inactive Schools (Pie Chart)
        $activeVsInactive = [
            'Active' => $metrics['active_subscriptions'],
            'Inactive / Suspended' => School::whereIn('status', ['inactive', 'suspended'])->count(),
            'Trial' => $metrics['trial_schools'],
        ];

        // Payment Gateway Performance (Bar/Radar Chart)
        $paymentGateways = [
            ['gateway' => 'Razorpay', 'amount' => 120000],
            ['gateway' => 'Stripe', 'amount' => 85000],
            ['gateway' => 'Manual', 'amount' => 30000]
        ];

        $charts = [
            'revenue_growth' => $revenueGrowth,
            'school_growth' => $schoolGrowth,
            'plan_distribution' => $planDistribution,
            'active_vs_inactive' => $activeVsInactive,
            'payment_gateways' => $paymentGateways,
        ];

        return view('superadmin.dashboard.index', compact('metrics', 'charts'));
    }
}
