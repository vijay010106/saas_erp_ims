<?php

namespace App\Modules\SuperAdmin\Services;

use App\Models\School;
use App\Models\Subscription;
use App\Models\Plan;

class SuperAdminService
{
    public function getDashboardStats(): array
    {
        return [
            'total_schools' => School::count(),
            'active_schools' => School::where('status', 'active')->count(),
            'total_plans' => Plan::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'total_revenue' => Subscription::sum('amount'),
        ];
    }
}
