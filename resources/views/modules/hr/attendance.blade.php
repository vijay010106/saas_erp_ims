@extends('layouts.app')
@section('title', 'Staff Attendance')

@push('styles')
<style>
.att-radio { display: none; }
.att-label { padding: 4px 10px; border-radius: 6px; cursor: pointer; font-size: .75rem; font-weight: 600; border: 2px solid transparent; transition: .15s; user-select: none; }
.att-radio:checked + .att-label { border-color: currentColor; }
.att-label-present { color: #28a745; background: #d4edda; }
.att-radio:checked + .att-label-present { box-shadow: 0 0 0 2px #28a745; }
.att-label-absent { color: #dc3545; background: #f8d7da; }
.att-radio:checked + .att-label-absent { box-shadow: 0 0 0 2px #dc3545; }
.att-label-half-day { color: #ffc107; background: #fff3cd; }
.att-radio:checked + .att-label-half-day { box-shadow: 0 0 0 2px #ffc107; }
.att-label-on-leave { color: #6f42c1; background: #e9d5ff; }
.att-radio:checked + .att-label-on-leave { box-shadow: 0 0 0 2px #6f42c1; }
.att-label-holiday { color: #17a2b8; background: #d1ecf1; }
.att-radio:checked + .att-label-holiday { box-shadow: 0 0 0 2px #17a2b8; }
.staff-mini-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Staff Attendance</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Attendance</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- DATE PICKER --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Select Date</label>
                <input type="date" name="date" class="form-control form-select-sm" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
            </div>
            <div class="col-auto">
                <a href="{{ route('hr.attendance') }}" class="btn btn-outline-secondary btn-sm">Today</a>
            </div>
            <div class="col-auto ms-auto">
                <div class="d-flex gap-2">
                    <span class="badge bg-success">Present</span>
                    <span class="badge bg-danger">Absent</span>
                    <span class="badge bg-warning text-dark">Half Day</span>
                    <span class="badge" style="background:#6f42c1">On Leave</span>
                    <span class="badge bg-info">Holiday</span>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- QUICK FILL --}}
<div class="d-flex gap-2 mb-3 flex-wrap">
    <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">✅ All Present</button>
    <button type="button" class="btn btn-sm btn-outline-danger"  onclick="markAll('absent')">❌ All Absent</button>
    <button type="button" class="btn btn-sm btn-outline-info"    onclick="markAll('holiday')">🏛 Mark Holiday</button>
    <span class="ms-auto text-muted small mt-2">{{ $date->format('l, d F Y') }}</span>
</div>

<form action="{{ route('hr.attendance.save') }}" method="POST">
    @csrf
    <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

    <div class="card">
        <div class="card-header fw-semibold">📋 Daily Attendance Sheet
            <span class="badge bg-primary ms-2">{{ $staff->count() }} Staff</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover border-0 mb-0">
                    <thead class="student-thread">
                        <tr>
                            <th>#</th>
                            <th>Staff Member</th>
                            <th>Designation</th>
                            <th>Attendance</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staff as $i => $s)
                        @php $current = $existing->get($s->id, 'present'); @endphp
                        <tr id="att-row-{{ $s->id }}">
                            <td class="text-muted small">{{ $i+1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $s->photo ? asset('storage/'.$s->photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="staff-mini-avatar">
                                    <div>
                                        <div class="fw-semibold small">{{ $s->full_name }}</div>
                                        <div class="text-muted" style="font-size:.7rem">{{ $s->employee_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $s->designation }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    @foreach(['present'=>'Present','absent'=>'Absent','half-day'=>'Half Day','on-leave'=>'Leave','holiday'=>'Holiday'] as $val => $label)
                                    <input type="radio" class="att-radio" name="attendance[{{ $s->id }}]"
                                           id="att-{{ $s->id }}-{{ $val }}" value="{{ $val }}"
                                           {{ $current === $val ? 'checked' : '' }}
                                           onchange="updateRow('{{ $s->id }}','{{ $val }}')">
                                    <label for="att-{{ $s->id }}-{{ $val }}" class="att-label att-label-{{ $val }}">{{ $label }}</label>
                                    @endforeach
                                </div>
                            </td>
                            <td><input type="time" name="check_in[{{ $s->id }}]" class="form-control form-control-sm" style="width:110px" value="09:00"></td>
                            <td><input type="time" name="check_out[{{ $s->id }}]" class="form-control form-control-sm" style="width:110px" value="17:00"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <div class="d-flex gap-3" id="attSummary">
                <span class="text-success small fw-bold" id="cnt-present">Present: 0</span>
                <span class="text-danger small fw-bold" id="cnt-absent">Absent: 0</span>
                <span class="text-warning small fw-bold" id="cnt-half-day">Half Day: 0</span>
                <span class="small fw-bold" style="color:#6f42c1" id="cnt-on-leave">Leave: 0</span>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Attendance</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function markAll(status) {
    document.querySelectorAll(`input[type=radio][value="${status}"]`).forEach(r => {
        r.checked = true;
        updateRow(r.name.match(/\[([^\]]+)\]/)[1], status);
    });
    updateSummary();
}

function updateRow(staffId, status) {
    updateSummary();
}

function updateSummary() {
    const counts = {};
    document.querySelectorAll('input[type=radio]:checked').forEach(r => {
        counts[r.value] = (counts[r.value] || 0) + 1;
    });
    document.getElementById('cnt-present').textContent = 'Present: ' + (counts['present'] || 0);
    document.getElementById('cnt-absent').textContent  = 'Absent: '  + (counts['absent'] || 0);
    document.getElementById('cnt-half-day').textContent= 'Half Day: '+ (counts['half-day'] || 0);
    document.getElementById('cnt-on-leave').textContent= 'Leave: '   + (counts['on-leave'] || 0);
}

// Init summary
document.addEventListener('DOMContentLoaded', updateSummary);
</script>
@endpush
