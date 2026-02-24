@extends('layouts.app')
@section('title', 'Exam Results')

@push('styles')
<style>
.rank-medal { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: .8rem; }
.rank-1 { background: #FFD700; color: #333; }
.rank-2 { background: #C0C0C0; color: #333; }
.rank-3 { background: #CD7F32; color: #fff; }
.rank-other { background: #e8eeff; color: #3D5EE1; }
.pct-bar { height: 6px; border-radius: 3px; background: #eee; overflow: hidden; width: 100px; display: inline-block; vertical-align: middle; }
.pct-fill { height: 100%; border-radius: 3px; }
.result-pass-badge { background: #d4edda; color: #155724; font-weight: 700; border-radius: 20px; padding: 3px 10px; font-size: .78rem; }
.result-fail-badge { background: #f8d7da; color: #721c24; font-weight: 700; border-radius: 20px; padding: 3px 10px; font-size: .78rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Exam Results</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('school.exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Results</li>
            </ul>
        </div>
        @if($resultData->count())
        <div class="col-auto">
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm"><i class="fas fa-print me-1"></i> Print Results</button>
        </div>
        @endif
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- SELECT EXAM + CLASS --}}
<div class="card mb-3">
    <div class="card-header fw-semibold bg-primary text-white"><i class="fas fa-filter me-2"></i>Filter Results</div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Select Completed Exam <span class="text-danger">*</span></label>
                <select name="exam_id" class="form-select" required onchange="this.form.submit()">
                    <option value="">-- Select Exam --</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ request('exam_id')==$exam->id?'selected':'' }}>
                            {{ $exam->name }} · {{ optional($exam->examType)->name }}
                        </option>
                    @endforeach
                </select>
                @if($exams->isEmpty())
                <div class="form-text text-warning">No completed exams. <a href="{{ route('school.exams.index') }}">Publish an exam →</a></div>
                @endif
            </div>
            <div class="col-md-3">
                <label class="form-label">Select Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- All Classes --</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ request('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
                @if(request('exam_id'))<input type="hidden" name="exam_id" value="{{ request('exam_id') }}">@endif
            </div>
        </form>
    </div>
</div>

@if($resultData->count())
{{-- SUMMARY CARDS --}}
@php
    $passed = $resultData->where('result','PASS')->count();
    $failed = $resultData->where('result','FAIL')->count();
    $avgPct = round($resultData->avg('percentage'), 2);
    $highest = $resultData->first()['percentage'] ?? 0;
@endphp
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-primary text-white text-center p-3">
            <div class="fs-3 fw-bold">{{ $resultData->count() }}</div><div class="small">Total Students</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-success text-white text-center p-3">
            <div class="fs-3 fw-bold">{{ $passed }}</div><div class="small">Passed ({{ $resultData->count() > 0 ? round(($passed/$resultData->count())*100) : 0 }}%)</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-danger text-white text-center p-3">
            <div class="fs-3 fw-bold">{{ $failed }}</div><div class="small">Failed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-info text-white text-center p-3">
            <div class="fs-3 fw-bold">{{ $avgPct }}%</div><div class="small">Class Average</div>
        </div>
    </div>
</div>

{{-- RESULTS TABLE --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">📊 Result Sheet — {{ $selectedExam->name }}</span>
        <div class="d-flex gap-2">
            <span class="badge bg-success">Highest: {{ $highest }}%</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Rank</th>
                        <th>Student</th>
                        @if($resultData->first())
                        @foreach($resultData->first()['subjects'] as $sub)
                        <th class="text-center" style="min-width:80px">{{ $sub['subject'] }}</th>
                        @endforeach
                        @endif
                        <th class="text-center">Total</th>
                        <th class="text-center">%</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Result</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resultData as $row)
                    <tr>
                        <td>
                            <span class="rank-medal {{ $row['rank'] <= 3 ? 'rank-'.$row['rank'] : 'rank-other' }}">{{ $row['rank'] }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $row['student']->first_name }} {{ $row['student']->last_name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $row['student']->admission_number }} | Roll: {{ $row['student']->roll_number ?? '—' }}</div>
                        </td>
                        @foreach($row['subjects'] as $sub)
                        <td class="text-center">
                            @if($sub['absent'])
                                <span class="badge bg-secondary">AB</span>
                            @elseif($sub['obtained'] !== null)
                                <span class="{{ $sub['passed'] ? 'text-success' : 'text-danger' }} fw-bold">
                                    {{ $sub['obtained'] }}/{{ $sub['max'] }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="text-center fw-bold">{{ $row['total_marks'] }}/{{ $row['total_max'] }}</td>
                        <td class="text-center">
                            <div>{{ $row['percentage'] }}%</div>
                            <div class="pct-bar"><div class="pct-fill" style="width:{{ $row['percentage'] }}%; background: {{ $row['percentage']>=75 ? '#28a745' : ($row['percentage']>=33 ? '#ffc107' : '#dc3545') }};"></div></div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary">{{ optional($row['grade'])->grade ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $row['result'] === 'PASS' ? 'result-pass-badge' : 'result-fail-badge' }}">{{ $row['result'] }}</span>
                        </td>
                        <td>
                            <a href="{{ route('school.exams.report_card', $row['student']->id) }}?exam_id={{ request('exam_id') }}" class="btn btn-xs btn-sm bg-info-light" title="Report Card" target="_blank">
                                <i class="fas fa-file-alt"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@elseif(request('exam_id') && request('class_id'))
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>No marks data found for this exam/class combination. Please enter marks first.
    <a href="{{ route('school.exams.marks_entry') }}" class="btn btn-sm btn-warning ms-2">Enter Marks →</a>
</div>
@else
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i> Select a <strong>completed exam</strong> and <strong>class</strong> above to view results.
</div>
@endif
@endsection
