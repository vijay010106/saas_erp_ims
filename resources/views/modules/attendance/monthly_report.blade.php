@extends('layouts.app')

@section('title', 'Monthly Attendance Report')

@push('styles')
<style>
.report-table th, .report-table td { font-size:0.72rem; padding:3px 5px; text-align:center; white-space:nowrap; }
.report-table td:first-child, .report-table td:nth-child(2) { text-align:left; white-space:nowrap; }
.att-P  { background:#d4edda; color:#155724; font-weight:600; }
.att-A  { background:#f8d7da; color:#721c24; font-weight:600; }
.att-L  { background:#fff3cd; color:#856404; font-weight:600; }
.att-H  { background:#e2d9f3; color:#432874; font-weight:600; }
.att-X  { background:#f8f9fa; color:#adb5bd; }
.summary-pct { font-size:0.75rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Monthly Attendance Report</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
                <li class="breadcrumb-item active">Monthly Report</li>
            </ul>
        </div>
        <div class="col-auto">
            @if(count($report))
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i> Print</button>
            @endif
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('attendance.report') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Month</label>
                <input type="month" name="month" class="form-control form-control-sm" value="{{ $month }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId==$class->id?'selected':'' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm">
                    <option value="">All Sections</option>
                    @if($classId)
                        @foreach($classes->find($classId)?->sections ?? [] as $sec)
                            <option value="{{ $sec->id }}" {{ $sectionId==$sec->id?'selected':'' }}>{{ $sec->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Generate Report</button>
            </div>
        </form>
    </div>
</div>

@if(count($report))
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">{{ \Carbon\Carbon::create($year, $monthNum)->format('F Y') }} — {{ count($report) }} Students</span>
        <div class="d-flex gap-2">
            <span class="badge att-P px-2">P=Present</span>
            <span class="badge att-A px-2">A=Absent</span>
            <span class="badge att-L px-2">L=Late</span>
            <span class="badge att-H px-2">H=Half Day</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered report-table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        @foreach($days as $d)
                            <th>{{ str_pad($d,2,'0',STR_PAD_LEFT) }}</th>
                        @endforeach
                        <th>P</th><th>A</th><th>L</th><th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report as $i => $row)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>
                            <div>{{ $row['student']->first_name }} {{ $row['student']->last_name }}</div>
                            <small class="text-muted">{{ $row['student']->admission_number }}</small>
                        </td>
                        @foreach($days as $d)
                            @php $att = $row['days']->get($d); @endphp
                            @if($att)
                                @php $code = ['present'=>'P','absent'=>'A','late'=>'L','half_day'=>'H'][$att->status] ?? '?'; $cls = ['present'=>'att-P','absent'=>'att-A','late'=>'att-L','half_day'=>'att-H'][$att->status]; @endphp
                                <td class="{{ $cls }}" title="{{ ucfirst($att->status) }}">{{ $code }}</td>
                            @else
                                <td class="att-X">—</td>
                            @endif
                        @endforeach
                        <td class="fw-bold text-success">{{ $row['present'] }}</td>
                        <td class="fw-bold text-danger">{{ $row['absent'] }}</td>
                        <td class="fw-bold text-warning">{{ $row['late'] }}</td>
                        <td class="fw-bold">
                            @php $total = $row['present'] + $row['absent'] + $row['late'] + $row['half_day'];
                                 $pct = $total > 0 ? round($row['present']/$total*100) : 0; @endphp
                            <span class="badge {{ $pct >= 75 ? 'bg-success' : 'bg-danger' }}">{{ $pct }}%</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@elseif($classId)
    <div class="card"><div class="card-body text-center text-muted py-5">No attendance records for this month/class.</div></div>
@else
    <div class="card"><div class="card-body text-center text-muted py-5"><i class="fas fa-hand-pointer fa-2x mb-2 d-block"></i>Select a class and month to generate the report.</div></div>
@endif
@endsection
