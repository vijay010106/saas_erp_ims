@extends('layouts.app')
@section('title', 'Teacher Performance')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">👩‍🏫 Teacher Performance</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('analytics.index') }}">Analytics</a></li>
                <li class="breadcrumb-item active">Teacher Performance</li>
            </ul>
        </div>
        <div class="col-auto"><a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a></div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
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
        </form>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Teachers',  $stats['total_teachers'],                 '#3D5EE1','fas fa-chalkboard-teacher'],
        ['Avg Attendance',  round($stats['avg_attendance'],1).'%',    '#28a745','fas fa-calendar-check'],
        ['Avg Homework Set',round($stats['avg_homework'],1).' tasks', '#fd7e14','fas fa-book-open'],
        ['Top Performer',   $stats['top_performer'],                  '#6f42c1','fas fa-trophy'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-left:4px solid {{ $clr }} !important;border-radius:12px">
            <i class="{{ $ico }}" style="color:{{ $clr }};font-size:1.2rem"></i>
            <div class="fs-{{ strlen((string)$val)>8?'5':'3' }} fw-bold mt-1">{{ $val }}</div>
            <div class="text-muted small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- SCORING LEGEND --}}
<div class="alert alert-info d-flex gap-3 align-items-center py-2 mb-3" style="font-size:.82rem">
    <i class="fas fa-info-circle fa-lg"></i>
    <div>
        <strong>Performance Score</strong> = Attendance (50%) + Homework Volume (30%) + Marks Entry (20%)
        &nbsp;|&nbsp; <span class="badge bg-success">80+</span> Excellent &nbsp;<span class="badge bg-primary">60-79</span> Good &nbsp;<span class="badge bg-warning text-dark">40-59</span> Average &nbsp;<span class="badge bg-danger">&lt;40</span> Needs Attention
    </div>
</div>

{{-- TEACHER TABLE --}}
<div class="card shadow-sm">
    <div class="card-header fw-semibold d-flex justify-content-between">
        <span>📋 Teacher Performance — {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</span>
        <span class="text-muted small">{{ count($teacherData) }} teachers</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:.82rem">
            <thead style="background:#f8f9ff">
                <tr>
                    <th>#</th>
                    <th>Teacher</th>
                    <th>Designation</th>
                    <th class="text-center">Attendance %</th>
                    <th class="text-center">Homework Set</th>
                    <th class="text-center">Marks Entry</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Rating</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teacherData as $i => $t)
                @php
                    $score = $t['score'];
                    $rating = $score>=80?['Excellent','success']:($score>=60?['Good','primary']:($score>=40?['Average','warning text-dark']:['Needs Attention','danger']));
                    $attClr = $t['attendance_pct']>=90?'text-success':($t['attendance_pct']>=75?'text-warning':'text-danger');
                @endphp
                <tr>
                    <td>
                        @if($i < 3)
                        <span style="font-size:1rem">{{ ['🥇','🥈','🥉'][$i] }}</span>
                        @else
                        <span class="text-muted">{{ $i+1 }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $t['name'] }}</div>
                        <div class="text-muted" style="font-size:.7rem">{{ $t['email'] }}</div>
                    </td>
                    <td>
                        <div>{{ $t['designation'] }}</div>
                        @if($t['department'] && $t['department'] !== '—')
                        <div class="text-muted" style="font-size:.7rem">{{ $t['department'] }}</div>
                        @endif
                    </td>
                    <td class="text-center {{ $attClr }} fw-bold">
                        {{ $t['attendance_pct'] > 0 ? $t['attendance_pct'].'%' : '—' }}
                    </td>
                    <td class="text-center fw-bold">{{ $t['homework_cnt'] ?: '—' }}</td>
                    <td class="text-center fw-bold">{{ $t['marks_entry'] ?: '—' }}</td>
                    <td class="text-center">
                        <div class="fw-bold fs-6">{{ $score }}</div>
                        <div style="height:4px;border-radius:2px;background:#e9ecef;width:60px;margin:0 auto">
                            <div style="width:{{ min($score,100) }}%;height:100%;border-radius:2px;background:#3D5EE1"></div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $rating[1] }}" style="font-size:.68rem">{{ $rating[0] }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No teacher data available</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
