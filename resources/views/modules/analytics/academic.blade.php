@extends('layouts.app')
@section('title', 'Academic Performance')

@push('styles')
<style>
.perf-card{border-radius:14px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.07);}
.grade-block{border-radius:10px;padding:10px 14px;text-align:center;color:white;min-width:70px;}
.progress-thin{height:8px;border-radius:4px;}
.rank-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:800;}
.subject-bar{height:22px;border-radius:4px;transition:.5s;display:flex;align-items:center;padding:0 8px;font-size:.7rem;color:white;font-weight:600;}
.class-row{border-radius:8px;transition:.15s;}
.class-row:hover{background:#f8f9ff;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🎓 Academic Performance</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('analytics.index') }}">Analytics</a></li>
                <li class="breadcrumb-item active">Academic</li>
            </ul>
        </div>
        <div class="col-auto">
            <a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label class="form-label form-label-sm mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm" style="width:auto">
                    <option value="">All Classes</option>
                    @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ $classId==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label form-label-sm mb-1">Exam</label>
                <select name="exam_id" class="form-select form-select-sm" style="width:auto">
                    <option value="">All Exams</option>
                    @foreach($exams as $ex)
                    <option value="{{ $ex->id }}" {{ $examId==$ex->id?'selected':'' }}>{{ $ex->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label form-label-sm mb-1">Year</label>
                <select name="year" class="form-select form-select-sm" style="width:auto">
                    @foreach(range(date('Y'), date('Y')-3) as $y)
                    <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm align-self-end">🔍 Apply</button>
            <a href="{{ route('analytics.academic') }}" class="btn btn-outline-secondary btn-sm align-self-end">Clear</a>
        </form>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Students', $stats['total_students'], '#3D5EE1', 'fas fa-users'],
        ['Exams Conducted',$stats['total_exams'],    '#fd7e14', 'fas fa-clipboard-list'],
        ['Avg Score',      $stats['avg_marks'].'%',  '#28a745', 'fas fa-percent'],
        ['Pass Rate',      $stats['pass_pct'].'%',   '#6f42c1', 'fas fa-check-double'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card perf-card p-3">
            <i class="{{ $ico }} fa-lg mb-2" style="color:{{ $clr }}"></i>
            <div class="fs-3 fw-bold">{{ $val }}</div>
            <div class="text-muted small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    {{-- CLASS-WISE PERFORMANCE --}}
    <div class="col-md-7">
        <div class="card perf-card">
            <div class="card-header fw-semibold">📊 Class-wise Performance</div>
            <div class="card-body p-2">
                @php $maxAvg = $classPerformance->max('avg_pct') ?: 1; @endphp
                @forelse($classPerformance as $i => $cls)
                <div class="class-row px-3 py-2 mb-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rank-badge" style="background:{{ ['#ffd700','#c0c0c0','#cd7f32','#3D5EE1','#28a745'][$i] ?? '#3D5EE1' }};color:#{{'000000,000000,ffffff,ffffff,ffffff'}}{{ $i>4?'666':'' }}">
                                {{ $i+1 }}
                            </div>
                            <span class="fw-semibold">{{ $cls->class_name }}</span>
                            <span class="badge bg-light text-dark border" style="font-size:.65rem">{{ $cls->student_count }} students</span>
                        </div>
                        <div class="d-flex gap-3 small">
                            <span class="fw-bold" style="color:#3D5EE1">{{ $cls->avg_pct }}%</span>
                            <span class="badge {{ $cls->pass_pct>=80?'bg-success':($cls->pass_pct>=60?'bg-warning text-dark':'bg-danger') }}" style="font-size:.65rem">{{ $cls->pass_pct }}% pass</span>
                        </div>
                    </div>
                    <div class="progress-thin bg-light">
                        <div class="progress-thin bg-primary" style="width:{{ $cls->avg_pct }}%;border-radius:4px;background:linear-gradient(90deg,#3D5EE1,#6676da) !important"></div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">No marks data available. Add exam marks first.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- GRADE DISTRIBUTION --}}
    <div class="col-md-5">
        <div class="card perf-card">
            <div class="card-header fw-semibold">📈 Grade Distribution</div>
            <div class="card-body">
                @php
                    $gradeColors = ['A+'=>'#28a745','A'=>'#20c997','B'=>'#3D5EE1','C'=>'#fd7e14','D'=>'#ffc107','F'=>'#dc3545'];
                @endphp
                @foreach($gradeDistribution as $g)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="grade-block" style="background:{{ $gradeColors[$g['label']] ?? '#999' }};min-width:36px;padding:4px 8px;font-size:.75rem">{{ $g['label'] }}</div>
                    <div class="flex-fill">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ number_format($g['count']) }} students</span>
                            <span class="fw-bold">{{ $g['pct'] }}%</span>
                        </div>
                        <div class="progress-thin bg-light">
                            <div style="width:{{ $g['pct'] }}%;height:8px;border-radius:4px;background:{{ $gradeColors[$g['label']] ?? '#999' }}"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- SUBJECT PERFORMANCE --}}
    <div class="col-md-6">
        <div class="card perf-card">
            <div class="card-header fw-semibold">📚 Subject-wise Average Score</div>
            <div class="card-body p-2">
                @php $maxSubj = $subjectPerformance->max('avg_pct') ?: 1; @endphp
                @forelse($subjectPerformance as $sub)
                <div class="d-flex align-items-center gap-2 mb-2 px-2">
                    <div style="width:90px;font-size:.78rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $sub->subject_name }}</div>
                    <div class="flex-fill d-flex align-items-center gap-2">
                        <div style="flex:1;background:#f0f3ff;border-radius:4px;height:20px;">
                            <div class="subject-bar" style="width:{{ $sub->avg_pct }}%;background:linear-gradient(90deg,#3D5EE1,#6676da)">
                                @if($sub->avg_pct>20){{ $sub->avg_pct }}%@endif
                            </div>
                        </div>
                        <span class="fw-bold text-primary" style="font-size:.75rem;min-width:36px;text-align:right">{{ $sub->avg_pct }}%</span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">No subject data yet</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TOP STUDENTS --}}
    <div class="col-md-6">
        <div class="card perf-card">
            <div class="card-header fw-semibold">🏆 Top 10 Performers</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.8rem">
                    <thead style="background:#f8f9ff"><tr><th>#</th><th>Student</th><th>Score</th><th>%</th></tr></thead>
                    <tbody>
                        @forelse($topStudents as $i => $stu)
                        <tr>
                            <td>
                                <span class="rank-badge d-inline-flex" style="background:{{ ['#ffd700','#c0c0c0','#cd7f32'][$i] ?? '#e9ecef' }};color:{{ $i<3?'#333':'#666' }};width:22px;height:22px;font-size:.65rem">{{ $i+1 }}</span>
                            </td>
                            <td class="fw-semibold">{{ $stu->student_name }}</td>
                            <td>{{ $stu->total_obtained }}/{{ $stu->total_possible }}</td>
                            <td>
                                <span class="badge {{ $stu->percentage>=80?'bg-success':($stu->percentage>=60?'bg-warning text-dark':'bg-danger') }}">{{ $stu->percentage }}%</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No data yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
