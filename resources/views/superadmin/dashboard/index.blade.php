@extends('layouts.app')

@section('title', 'Dashboard Overview (Control Tower)')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">Super Admin Dashboard</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Control Tower</a></li>
                <li class="breadcrumb-item active">Overview</li>
            </ul>
        </div>
    </div>
</div>
<!-- /Page Header -->

<!-- KPI WIDGETS ROW 1 -->
<div class="row">
    <!-- Total Schools -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Total Schools</h6>
                        <h3>{{ number_format($metrics['total_schools']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-university fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Subscriptions -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Active Subscriptions</h6>
                        <h3>{{ number_format($metrics['active_subscriptions']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trial Schools -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Trial Schools</h6>
                        <h3>{{ number_format($metrics['trial_schools']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Est. Monthly Revenue</h6>
                        <h3>₹{{ number_format($metrics['monthly_revenue']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-rupee-sign fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KPI WIDGETS ROW 2 -->
<div class="row">
    <!-- Expiring Plans -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Expiring Plans (30d)</h6>
                        <h3 class="text-danger">{{ number_format($metrics['expiring_plans']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Server Health -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Server Health</h6>
                        <h3>{{ $metrics['server_health'] }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-server fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users (Live) -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Active Users (Live)</h6>
                        <h3>{{ number_format($metrics['active_users_live']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- API Usage Stats -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>API Usage Stats</h6>
                        <h3>{{ number_format($metrics['api_usage_stats']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-network-wired fa-2x text-dark"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KPI WIDGETS ROW 3 -->
<div class="row">
    <!-- Failed Jobs Queue -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Failed Jobs Queue</h6>
                        <h3>{{ number_format($metrics['failed_jobs_queue']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-bug fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Ratio -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Payment Success Rate</h6>
                        <h3>{{ $metrics['payment_ratio'] }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Tickets -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Support Tickets</h6>
                        <h3>{{ number_format($metrics['support_tickets_pending']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-headset fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Revenue Placeholder -->
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="card bg-comman w-100">
            <div class="card-body">
                <div class="db-widgets d-flex justify-content-between align-items-center">
                    <div class="db-info">
                        <h6>Top Performing Schools</h6>
                        <h3>{{ count($metrics['top_revenue_schools']) }}</h3>
                    </div>
                    <div class="db-icon">
                        <i class="fas fa-trophy fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAPHS SECTION -->
<div class="row">
    <!-- 1. Revenue Growth Chart -->
    <div class="col-md-12 col-lg-6">
        <div class="card card-chart">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title">Revenue Growth</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="revenue_growth_chart"></div>
            </div>
        </div>
    </div>

    <!-- 2. School Growth Chart -->
    <div class="col-md-12 col-lg-6">
        <div class="card card-chart">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title">School Growth</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="school_growth_chart"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- 3. Plan Distribution Pie Chart -->
    <div class="col-md-12 col-lg-6">
        <div class="card card-chart">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title">Plan Distribution</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="plan_distribution_chart"></div>
            </div>
        </div>
    </div>

    <!-- 4. Active vs Inactive Schools -->
    <div class="col-md-12 col-lg-6">
        <div class="card card-chart">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title">Active vs Inactive Schools</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="active_inactive_chart"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- 5. Payment Gateway Performance -->
    <div class="col-md-12 col-lg-12">
        <div class="card card-chart">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title">Payment Gateway Performance</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="payment_gateways_chart"></div>
                <div class="row mt-4 text-center">
                    @foreach($charts['payment_gateways'] as $pg)
                        <div class="col-4">
                            <p class="text-muted mb-1">{{ $pg['gateway'] }}</p>
                            <h5 class="text-dark">₹{{ number_format($pg['amount']) }}</h5>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // --- 1. Revenue Growth (Area Chart) ---
        var revenueData = @json($charts['revenue_growth']);
        var revenueCategories = revenueData.map(item => item.month);
        var revenueValues = revenueData.map(item => item.revenue);

        var revenueOptions = {
            series: [{ name: 'Revenue (₹)', data: revenueValues }],
            chart: { type: 'area', height: 300, toolbar: { show: false } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2, colors: ['#0d6efd'] },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.9, stops: [0, 90, 100] }, colors: ['#0d6efd'] },
            xaxis: { categories: revenueCategories },
            yaxis: { labels: { formatter: (value) => { return value / 1000 + 'k' } } }
        };
        new ApexCharts(document.querySelector("#revenue_growth_chart"), revenueOptions).render();

        // --- 2. School Growth (Bar Chart) ---
        var schoolData = @json($charts['school_growth']);
        var schoolCategories = schoolData.map(item => item.month);
        var schoolValues = schoolData.map(item => item.count);

        var schoolOptions = {
            series: [{ name: 'New Schools', data: schoolValues }],
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 4, horizontal: false, columnWidth: '55%' } },
            dataLabels: { enabled: false },
            colors: ['#198754'],
            xaxis: { categories: schoolCategories },
        };
        new ApexCharts(document.querySelector("#school_growth_chart"), schoolOptions).render();

        // --- 3. Plan Distribution (Donut Chart) ---
        var planData = @json($charts['plan_distribution']);
        var planLabels = planData.map(item => item.name);
        var planValues = planData.map(item => item.count);

        var planOptions = {
            series: planValues,
            labels: planLabels,
            chart: { type: 'donut', height: 300 },
            plotOptions: { donut: { size: '65%' } },
            dataLabels: { enabled: true },
            legend: { position: 'bottom' }
        };
        new ApexCharts(document.querySelector("#plan_distribution_chart"), planOptions).render();

        // --- 4. Active vs Inactive (Pie Chart) ---
        var activeVsInactiveData = @json($charts['active_vs_inactive']);
        var statusLabels = Object.keys(activeVsInactiveData);
        var statusValues = Object.values(activeVsInactiveData);

        var statusOptions = {
            series: statusValues,
            labels: statusLabels,
            chart: { type: 'pie', height: 300 },
            colors: ['#198754', '#dc3545', '#ffc107'],
            dataLabels: { enabled: true },
            legend: { position: 'bottom' }
        };
        new ApexCharts(document.querySelector("#active_inactive_chart"), statusOptions).render();

        // --- 5. Payment Gateways (Bar Chart) ---
        var pgData = @json($charts['payment_gateways']);
        var pgLabels = pgData.map(item => item.gateway);
        var pgValues = pgData.map(item => item.amount);

        var pgOptions = {
            series: [{ name: 'Volume (₹)', data: pgValues }],
            chart: { type: 'bar', height: 250, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '50%' } },
            dataLabels: { enabled: true, formatter: function (val) { return "₹" + val.toLocaleString(); } },
            colors: ['#6f42c1'],
            xaxis: { categories: pgLabels },
        };
        new ApexCharts(document.querySelector("#payment_gateways_chart"), pgOptions).render();

    });
</script>
@endpush
