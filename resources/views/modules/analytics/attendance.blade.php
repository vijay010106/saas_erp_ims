@extends('layouts.app')
@section('title', 'Attendance Analytics')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📅 Attendance Analytics</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('analytics.index') }}">Analytics</a></li>
                <li class="breadcrumb-item active">Attendance</li>
            </ul>
        </div>
        <div class="col-auto"><a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a></div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="class_id" class="form-select form-select-sm" style="width:auto">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ $classId==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
            <select name="month" class="form-select form-select-sm" style="width:auto">
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ \Carbon\Carbon::create(null,$m)->format('F') }}</option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width:auto">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">🔍 Apply</button>
            <a href="{{ route('analytics.attendance') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </form>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Avg Attendance',      $stats['avg_present_pct'].'%',      '#3D5EE1','fas fa-chart-bar'],
        ['Total Students',      $stats['total_students'],            '#6f42c1','fas fa-users'],
        ['100% Attendance',     $stats['perfect_attendance'],        '#28a745','fas fa-star'],
        ['Chronic Absentees',   $stats['chronic_absentees'],         '#dc3545','fas fa-exclamation-circle'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-left:4px solid {{ $clr }} !important;border-radius:12px">
            <i class="{{ $ico }} mb-1" style="color:{{ $clr }};font-size:1.2rem"></i>
            <div class="fs-3 fw-bold mt-1">{{ $val }}</div>
            <div class="text-muted small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    {{-- DAILY TREND CHART --}}
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">📊 Daily Attendance — {{ \Carbon\Carbon::create($year,$month)->format('F Y') }}</div>
            <div class="card-body">
                @php $maxDay = $dailyTrend->max('total') ?: 1; @endphp
                <div class="d-flex align-items-flex-end" style="height:100px;gap:2px;overflow-x:auto">
                    @forelse($dailyTrend as $d)
                    @php
                        $hp = max(2, round(($d->present/$maxDay)*90));
                        $ha = max(2, round(($d->absent/$maxDay)*90));
                        $pct = $d->total>0?round(($d->present/$d->total)*100):0;
                        $clr = $pct>=90?'#28a745':($pct>=75?'#fd7e14':'#dc3545');
                    @endphp
                    <div class="d-flex flex-column align-items-center" style="min-width:20px;flex:1;gap:1px" title="{{ $d->date }}: {{ $d->present }}/{{ $d->total }} present ({{ $pct }}%)">
                        <div style="height:{{ $hp }}px;background:{{ $clr }};border-radius:3px 3px 0 0;width:80%;transition:.4s"></div>
                        <div style="height:{{ $ha }}px;background:#ffd6d6;border-radius:0 0 3px 3px;width:80%"></div>
                        <div style="font-size:.5rem;color:#999">{{ \Carbon\Carbon::parse($d->date)->format('d') }}</div>
                    </div>
                    @empty
                    <div class="w-100 text-center text-muted py-4 small">No attendance data for this month</div>
                    @endforelse
                </div>
                <div class="d-flex gap-4 mt-2 small">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#28a745;margin-right:4px"></span>Present</span>
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#ffd6d6;margin-right:4px"></span>Absent</span>
                </div>
            </div>
        </div>
    </div>

    {{-- DAY-OF-WEEK PATTERN --}}
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">📆 Day-of-Week Pattern</div>
            <div class="card-body">
                @foreach($dayPattern as $dp)
                @if(in_array($dp->label, ['Mon','Tue','Wed','Thu','Fri']))
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ $dp->label }}</span>
                        <span class="{{ $dp->pct>=90?'text-success':($dp->pct>=75?'text-warning':'text-danger') }} fw-bold">{{ $dp->pct }}%</span>
                    </div>
                    <div style="height:8px;border-radius:4px;background:#e9ecef">
                        <div style="width:{{ $dp->pct }}%;height:100%;border-radius:4px;background:{{ $dp->pct>=90?'#28a745':($dp->pct>=75?'#fd7e14':'#dc3545') }}"></div>
                    </div>
                </div>
                @endif
                @endforeach
                @if($dayPattern->isEmpty())
                <div class="text-center text-muted small py-3">No data</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- CLASS-WISE ATTENDANCE --}}
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">🏫 Class-wise Attendance %</div>
            <div class="card-body p-2">
                @php $maxCls = $classWise->max('pct') ?: 1; @endphp
                @forelse($classWise as $cw)
                <div class="d-flex align-items-center gap-2 px-2 py-1 mb-1 rounded {{ $loop->index%2==0?'bg-light':'' }}">
                    <div style="width:80px;font-size:.8rem;white-space:nowrap">{{ $cw->class_name }}</div>
                    <div style="flex:1;height:18px;background:#e9ecef;border-radius:4px">
                        <div style="width:{{ $cw->pct }}%;height:100%;border-radius:4px;background:{{ $cw->pct>=90?'#28a745':($cw->pct>=75?'#fd7e14':'#dc3545') }};display:flex;align-items:center;padding:0 6px">
                            @if($cw->pct>20)<span style="font-size:.65rem;color:white;font-weight:700">{{ $cw->pct }}%</span>@endif
                        </div>
                    </div>
                    <div class="fw-bold" style="font-size:.8rem;min-width:36px;text-align:right;color:{{ $cw->pct>=90?'#28a745':($cw->pct>=75?'#fd7e14':'#dc3545') }}">{{ $cw->pct }}%</div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">No attendance records for selected period</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TOP & BOTTOM ATTENDEES --}}
    <div class="col-md-6">
        <div class="row g-2">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold text-success py-2">⭐ Best Attendance</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0" style="font-size:.78rem">
                            <thead><tr><th>Student</th><th>Class</th><th>Days</th><th>%</th></tr></thead>
                            <tbody>
                                @forelse($topAttendees as $s)
                                <tr>
                                    <td class="fw-semibold">{{ $s->student_name }}</td>
                                    <td class="text-muted">{{ $s->class_name }}</td>
                                    <td>{{ $s->present_days }}/{{ $s->total_days }}</td>
                                    <td><span class="badge bg-success" style="font-size:.65rem">{{ $s->pct }}%</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-2">No data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold text-danger py-2">⚠️ Frequent Absentees</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0" style="font-size:.78rem">
                            <thead><tr><th>Student</th><th>Class</th><th>Days</th><th>%</th></tr></thead>
                            <tbody>
                                @forelse($absentees as $s)
                                <tr>
                                    <td class="fw-semibold">{{ $s->student_name }}</td>
                                    <td class="text-muted">{{ $s->class_name }}</td>
                                    <td class="text-danger">{{ $s->present_days }}/{{ $s->total_days }}</td>
                                    <td><span class="badge bg-danger" style="font-size:.65rem">{{ $s->pct }}%</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-2">No chronic absentees 🎉</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
