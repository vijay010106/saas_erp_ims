@extends('layouts.app')
@section('title', 'Reports & Analytics')

@push('styles')
<style>
:root{--c1:#3D5EE1;--c2:#28a745;--c3:#fd7e14;--c4:#dc3545;}
.analytics-card{border-radius:14px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.07);transition:.2s;}
.analytics-card:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.12);}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;}
.mini-bar{height:6px;border-radius:3px;background:#e9ecef;overflow:hidden;}
.mini-bar-fill{height:100%;border-radius:3px;transition:.5s;}
.report-link{border-radius:12px;padding:20px;color:white;text-decoration:none;display:block;position:relative;overflow:hidden;transition:.2s;}
.report-link:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.2);color:white;}
.report-link .icon{font-size:2.5rem;margin-bottom:8px;display:block;}
.report-link .overlay{position:absolute;bottom:-20px;right:-10px;font-size:5rem;opacity:.12;}
.sparkline{display:flex;align-items:flex-end;gap:2px;height:40px;margin-top:8px;}
.spark-bar{flex:1;border-radius:2px 2px 0 0;min-height:2px;opacity:.8;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📊 Reports & Analytics</h3>
            <ul class="breadcrumb"><li class="breadcrumb-item active">Analytics Hub</li></ul>
        </div>
        <div class="col-auto">
            <select class="form-select form-select-sm" onchange="window.location='?year='+this.value" style="width:auto">
                @foreach(range(date('Y'), date('Y')-3) as $y)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- OVERVIEW STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Students',    $summary['total_students'],  'fas fa-user-graduate', 'var(--c1)', 'bg-primary'],
        ['Fee Collected',     '₹'.number_format($summary['fee_collected']), 'fas fa-rupee-sign', 'var(--c2)', 'bg-success'],
        ['Avg Attendance',    $summary['avg_attendance'].'%', 'fas fa-calendar-check', 'var(--c3)', 'bg-warning'],
        ['Pass Percentage',   $summary['pass_percentage'].'%', 'fas fa-chart-line',  'var(--c4)', 'bg-danger'],
    ] as [$label,$val,$ico,$clr,$bg])
    <div class="col-6 col-md-3">
        <div class="card analytics-card p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="stat-icon {{ $bg }} bg-opacity-15">
                    <i class="{{ $ico }}" style="color:{{ $clr }}"></i>
                </div>
            </div>
            <div class="fs-3 fw-bold">{{ $val }}</div>
            <div class="text-muted small">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    {{-- FEE COLLECTION CHART --}}
    <div class="col-md-7">
        <div class="card analytics-card">
            <div class="card-header fw-semibold">💰 Fee Collection — Last 6 Months</div>
            <div class="card-body">
                @php $maxFee = collect($feeChart)->max('amount') ?: 1; @endphp
                <div class="d-flex align-items-flex-end justify-content-between" style="height:100px">
                    @foreach($feeChart as $d)
                    @php $h = max(4, round(($d['amount']/$maxFee)*90)); @endphp
                    <div class="d-flex flex-column align-items-center" style="flex:1;gap:4px">
                        <div style="font-size:.65rem;color:#999">{{ $d['amount']>0?'₹'.number_format($d['amount']/1000,0).'K':'' }}</div>
                        <div style="height:{{ $h }}px;background:linear-gradient(180deg,#3D5EE1,#6676da);border-radius:4px 4px 0 0;width:70%;transition:.5s" title="{{ $d['month'] }}: ₹{{ number_format($d['amount']) }}"></div>
                        <div style="font-size:.65rem;color:#777">{{ $d['month'] }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end mt-2">
                    <a href="{{ route('analytics.fees') }}" class="btn btn-sm btn-outline-primary">View Full Report →</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ATTENDANCE TREND --}}
    <div class="col-md-5">
        <div class="card analytics-card">
            <div class="card-header fw-semibold">📅 Attendance — Last 7 Days</div>
            <div class="card-body">
                @php $maxAtt = collect($attendanceChart)->max('pct') ?: 1; @endphp
                <div class="d-flex align-items-flex-end justify-content-between" style="height:80px">
                    @foreach($attendanceChart as $d)
                    @php $h = max(4, round(($d['pct']/$maxAtt)*70)); $clr = $d['pct']>=90?'#28a745':($d['pct']>=75?'#fd7e14':'#dc3545'); @endphp
                    <div class="d-flex flex-column align-items-center" style="flex:1;gap:3px">
                        <div style="height:{{ $h }}px;background:{{ $clr }};border-radius:4px 4px 0 0;width:60%;transition:.5s" title="{{ $d['date'] }}: {{ $d['pct'] }}%"></div>
                        <div style="font-size:.6rem;color:#777">{{ $d['date'] }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end mt-2">
                    <a href="{{ route('analytics.attendance') }}" class="btn btn-sm btn-outline-success">View Full Report →</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- QUICK REPORT LINKS --}}
<div class="row g-3">
    <div class="col-12"><h6 class="text-muted text-uppercase fw-bold small">Quick Access</h6></div>

    @foreach([
        ['🎓 Academic Performance', 'Class rankings, subject analysis, grade distribution', 'analytics.academic', 'linear-gradient(135deg,#3D5EE1,#6676da)'],
        ['💰 Fee Analytics',        'Collection trends, defaulters, payment modes',           'analytics.fees',     'linear-gradient(135deg,#28a745,#43c464)'],
        ['📅 Attendance Analytics', 'Daily trends, class-wise, absentees',                    'analytics.attendance','linear-gradient(135deg,#fd7e14,#fd9745)'],
        ['👩‍🏫 Teacher Performance',  'Homework, marks entry, attendance score',              'analytics.teachers', 'linear-gradient(135deg,#6f42c1,#8e6dd4)'],
        ['💳 Expense Report',       'Monthly expenses, category breakdown, income vs cost',   'analytics.expenses', 'linear-gradient(135deg,#dc3545,#e56073)'],
    ] as [$title,$desc,$route,$grad])
    <div class="col-md-4 col-lg-{{ in_array($route,['analytics.expenses','analytics.teachers'])?'6':'4' }}">
        <a href="{{ route($route) }}" class="report-link" style="background:{{ $grad }}">
            <div class="icon">{{ explode(' ',$title)[0] }}</div>
            <div class="fw-bold">{{ implode(' ', array_slice(explode(' ',$title),1)) }}</div>
            <div style="font-size:.78rem;opacity:.85;margin-top:4px">{{ $desc }}</div>
            <div class="overlay">→</div>
        </a>
    </div>
    @endforeach
</div>
@endsection
