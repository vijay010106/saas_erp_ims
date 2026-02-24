@extends('layouts.app')

@section('title', 'School Control Center')

@push('styles')
<style>
    .bg-gradient-primary { background: linear-gradient(135deg, hslate(225, 75%, 55%), hslate(225, 75%, 45%)); }
    .bg-gradient-success { background: linear-gradient(135deg, hslate(145, 65%, 45%), hslate(145, 65%, 35%)); }
    .bg-gradient-info { background: linear-gradient(135deg, hslate(195, 75%, 55%), hslate(195, 75%, 45%)); }
    .bg-gradient-warning { background: linear-gradient(135deg, hslate(35, 85%, 55%), hslate(35, 85%, 45%)); }
    .bg-gradient-danger { background: linear-gradient(135deg, hslate(0, 75%, 55%), hslate(0, 75%, 45%)); }
    .bg-gradient-purple { background: linear-gradient(135deg, hslate(275, 75%, 55%), hslate(275, 75%, 45%)); }

    .dash-widget {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    .dash-widget:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12), 0 4px 8px rgba(0,0,0,0.06);
    }
    .dash-widget .card-body { padding: 1.5rem; }
    .dash-widget h3 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.25rem; }
    .dash-widget h6 { font-size: 0.9rem; opacity: 0.9; margin-bottom: 0; font-weight: 500; }
    .dash-icon-circle {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
    }
    
    .status-tile {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        transition: all 0.2s;
    }
    .status-tile:hover { background: #f9f9f9; border-color: #e0e0e0; }
    .status-icon {
        width: 40px; height: 40px; min-width: 40px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        font-size: 18px;
    }
    .status-content h5 { margin: 0; font-size: 1rem; font-weight: 600; color: #333; }
    .status-content p { margin: 0; font-size: 0.8rem; color: #777; }
    .status-badge { margin-left: auto; font-weight: 700; font-size: 14px; }

    .chart-container { background: #fff; border-radius: 15px; padding: 20px; margin-bottom: 30px; border: 1px solid #f0f0f0; }
    .chart-title { font-weight: 700; color: #333; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm-12">
                <div class="page-sub-header">
                    <h3 class="page-title">School Control Center</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Primary Real-Time Widgets -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-gradient-primary dash-widget w-100 text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Total Students</h6>
                            <h3>{{ number_format($stats['total_students']) }}</h3>
                        </div>
                        <div class="dash-icon-circle">
                            <i class="feather-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-gradient-success dash-widget w-100 text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Total Teachers</h6>
                            <h3>{{ number_format($stats['total_teachers']) }}</h3>
                        </div>
                        <div class="dash-icon-circle">
                            <i class="feather-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-gradient-info dash-widget w-100 text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Today Fees</h6>
                            <h3>₹{{ number_format($stats['today_fees']) }}</h3>
                        </div>
                        <div class="dash-icon-circle">
                            <i class="feather-dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-gradient-warning dash-widget w-100 text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Attendance</h6>
                            <h3>{{ $stats['attendance_rate'] }}</h3>
                        </div>
                        <div class="dash-icon-circle">
                            <i class="feather-calendar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Secondary Status Tiles (Left Column) -->
        <div class="col-xl-4 col-lg-5">
            <div class="card dash-card h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="feather-activity me-2"></i> Operational Alerts</h5>
                </div>
                <div class="card-body pt-0">
                    <div class="status-tile">
                        <div class="status-icon bg-danger-light text-danger"><i class="feather-credit-card"></i></div>
                        <div class="status-content">
                            <h5>Pending Fees</h5>
                            <p>Students with overdue</p>
                        </div>
                        <div class="status-badge text-danger">#{{ $stats['pending_fees_count'] }}</div>
                    </div>
                    <div class="status-tile">
                        <div class="status-icon bg-info-light text-info"><i class="feather-file-text"></i></div>
                        <div class="status-content">
                            <h5>Active Exams</h5>
                            <p>Current schedule</p>
                        </div>
                        <div class="status-badge text-info">{{ $stats['active_exams'] }}</div>
                    </div>
                    <div class="status-tile">
                        <div class="status-icon bg-warning-light text-warning"><i class="feather-book"></i></div>
                        <div class="status-content">
                            <h5>Homework</h5>
                            <p>Pending review</p>
                        </div>
                        <div class="status-badge text-warning">{{ $alerts['homework_pending'] }}</div>
                    </div>
                    <div class="status-tile">
                        <div class="status-icon bg-purple-light text-purple"><i class="feather-mail"></i></div>
                        <div class="status-content">
                            <h5>Leave Requests</h5>
                            <p>Staff & Students</p>
                        </div>
                        <div class="status-badge text-purple">{{ $alerts['leave_requests'] }}</div>
                    </div>
                    
                    <h6 class="text-uppercase text-muted fw-bold small mt-4 mb-3">System Warnings</h6>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-soft-danger me-2"><i class="feather-alert-triangle"></i></span>
                        <span class="small">Transport: 2 vehicles require maintenance</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-soft-warning me-2"><i class="feather-shopping-cart"></i></span>
                        <span class="small">Inventory: 5 items out of stock</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Chart Section (Right Column) -->
        <div class="col-xl-8 col-lg-7">
            <div class="chart-container">
                <div class="chart-title">
                    <span><i class="feather-trending-up me-2 text-primary"></i> Monthly Revenue Trend</span>
                    <span class="badge bg-primary-light text-primary">FY 2025-26</span>
                </div>
                <div id="monthly-collection-chart"></div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Admission Growth Chart -->
        <div class="col-lg-4">
            <div class="chart-container">
                <div class="chart-title"><span><i class="feather-user-plus me-2 text-success"></i> Admission Growth</span></div>
                <div id="admission-growth-chart"></div>
            </div>
        </div>
        <!-- Attendance Trend Chart -->
        <div class="col-lg-4">
            <div class="chart-container">
                <div class="chart-title"><span><i class="feather-check-circle me-2 text-info"></i> Attendance (%)</span></div>
                <div id="attendance-trend-chart"></div>
            </div>
        </div>
        <!-- Expense vs Income -->
        <div class="col-lg-4">
            <div class="chart-container">
                <div class="chart-title"><span><i class="feather-pie-chart me-2 text-warning"></i> Income vs Expense</span></div>
                <div id="expense-income-chart"></div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Upcoming Birthdays -->
        <div class="col-xl-6 col-lg-12 d-flex">
            <div class="card flex-fill dash-card">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0">🎂 Upcoming Birthdays</h5>
                    <a href="#" class="text-primary small fw-bold">View All</a>
                </div>
                <div class="card-body">
                    @forelse($birthdays as $student)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 border-start border-4 border-info bg-light">
                        <div class="badge bg-white shadow-sm text-dark p-2 me-3 rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-gift text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $student->first_name }} {{ $student->last_name }}</h6>
                            <span class="text-muted small">Academic Year: {{ $student->academic_year_id ?? 'N/A' }}</span>
                        </div>
                        <div class="ms-auto text-end">
                            <span class="badge bg-info-light text-info rounded-pill px-3">{{ \Carbon\Carbon::parse($student->dob)->format('d M') }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <img src="{{ asset('assets/img/icons/dash-icon-01.svg') }}" width="60" class="opacity-25" alt="">
                        <p class="text-muted mt-2">No birthdays this week</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="col-xl-6 col-lg-12 d-flex">
            <div class="card flex-fill dash-card">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0">⚡ Real-Time Activity Log</h5>
                    <i class="feather-refresh-cw text-muted small"></i>
                </div>
                <div class="card-body">
                    <div class="activity-feed">
                        @foreach($recent_activities as $activity)
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <span class="badge bg-primary-light text-primary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                    <i class="feather-terminal"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1 fw-bold">{{ $activity->module }}</h6>
                                    <span class="text-muted extra-small">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</span>
                                </div>
                                <p class="text-muted small mb-0">{{ $activity->description }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Monthly Revenue Chart (Area)
    var revenueOptions = {
        chart: { height: 320, type: 'area', toolbar: { show: false }, zoom: { enabled: false } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 4 },
        colors: ['#3D5EE1'],
        series: [{ name: 'Income', data: {!! json_encode($financeComparison['income']) !!} }],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.2, stops: [0, 90, 100] } },
        xaxis: { categories: {!! json_encode($financeComparison['labels']) !!} },
        tooltip: { y: { formatter: function(v) { return "₹ " + v.toLocaleString() } } }
    };
    new ApexCharts(document.querySelector("#monthly-collection-chart"), revenueOptions).render();

    // 2. Admission Growth (Bar)
    var admissionOptions = {
        chart: { height: 250, type: 'bar', toolbar: { show: false } },
        plotOptions: { bar: { columnWidth: '50%', borderRadius: 5 } },
        colors: ['#18D26B'],
        series: [{ name: 'New Admissions', data: {!! json_encode($admissionTrend['data']) !!} }],
        xaxis: { categories: {!! json_encode($admissionTrend['labels']) !!} }
    };
    new ApexCharts(document.querySelector("#admission-growth-chart"), admissionOptions).render();

    // 3. Attendance Trend (Line)
    var attendanceOptions = {
        chart: { height: 250, type: 'line', toolbar: { show: false } },
        stroke: { width: 4, curve: 'smooth' },
        colors: ['#28C3D7'],
        series: [{ name: 'Attendance %', data: {!! json_encode($attendanceTrend['data']) !!} }],
        xaxis: { categories: {!! json_encode($attendanceTrend['labels']) !!} },
        yaxis: { max: 100, min: 0 }
    };
    new ApexCharts(document.querySelector("#attendance-trend-chart"), attendanceOptions).render();

    // 4. Income vs Expense (Multi Bar)
    var financeOptions = {
        chart: { height: 250, type: 'bar', stacked: false, toolbar: { show: false } },
        stroke: { width: [0, 0] },
        colors: ['#3D5EE1', '#F7D024'],
        series: [
            { name: 'Income', data: {!! json_encode($financeComparison['income']) !!} },
            { name: 'Salary Exp', data: {!! json_encode($financeComparison['expense']) !!} }
        ],
        xaxis: { categories: {!! json_encode($financeComparison['labels']) !!} },
        plotOptions: { bar: { columnWidth: '60%' } }
    };
    new ApexCharts(document.querySelector("#expense-income-chart"), financeOptions).render();
});
</script>
@endpush
