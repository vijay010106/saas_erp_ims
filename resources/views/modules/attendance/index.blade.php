@extends('layouts.app')

@section('title', 'Daily Attendance')

@push('styles')
<style>
.att-btn { min-width: 80px; font-size: 0.78rem; padding: 4px 8px; }
.att-btn.active-present  { background:#28a745; color:white; border-color:#28a745; }
.att-btn.active-absent   { background:#dc3545; color:white; border-color:#dc3545; }
.att-btn.active-late     { background:#fd7e14; color:white; border-color:#fd7e14; }
.att-btn.active-half_day { background:#6f42c1; color:white; border-color:#6f42c1; }
.att-row td { vertical-align: middle; }
.summary-card { border-left: 4px solid transparent; }
.summary-card.present  { border-left-color: #28a745; }
.summary-card.absent   { border-left-color: #dc3545; }
.summary-card.late     { border-left-color: #fd7e14; }
.summary-card.half_day { border-left-color: #6f42c1; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Daily Attendance</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Attendance</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('attendance.report') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-chart-bar me-1"></i> Monthly Report</a>
            <a href="{{ route('attendance.leaves') }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-calendar-times me-1"></i> Leave Applications</a>
            <a href="{{ route('attendance.qr') }}" class="btn btn-outline-success btn-sm"><i class="fas fa-qrcode me-1"></i> QR Scan</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- FILTER CARD --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end" id="filterForm">
            <div class="col-md-3">
                <label class="form-label small mb-1">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select form-select-sm" onchange="loadSections(this.value); this.form.submit()">
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId==$class->id?'selected':'' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Sections --</option>
                    @if($classId)
                        @foreach($classes->find($classId)?->sections ?? [] as $sec)
                            <option value="{{ $sec->id }}" {{ $sectionId==$sec->id?'selected':'' }}>{{ $sec->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1 d-block">&nbsp;</label>
                <div class="d-flex gap-2">
                    <span class="badge bg-success px-2 py-2 align-self-end">{{ $students->count() }} students</span>
                    <span class="badge bg-info px-2 py-2 align-self-end">{{ \Carbon\Carbon::parse($date)->format('D, d M Y') }}</span>
                </div>
            </div>
        </form>
    </div>
</div>

@if($students->count() > 0)
{{-- QUICK SUMMARY COUNTERS (live updating via JS) --}}
<div class="row mb-3" id="summaryBar">
    <div class="col-6 col-md-3 mb-2">
        <div class="card summary-card present p-2 text-center">
            <div class="fw-bold fs-4 text-success" id="cnt-present">0</div>
            <small>Present</small>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card summary-card absent p-2 text-center">
            <div class="fw-bold fs-4 text-danger" id="cnt-absent">0</div>
            <small>Absent</small>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card summary-card late p-2 text-center">
            <div class="fw-bold fs-4 text-warning" id="cnt-late">0</div>
            <small>Late</small>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card summary-card half_day p-2 text-center">
            <div class="fw-bold fs-4 text-purple" id="cnt-half_day">0</div>
            <small>Half Day</small>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <form action="{{ route('attendance.save') }}" method="POST" id="attendanceForm">
            @csrf
            <input type="hidden" name="date"             value="{{ $date }}">
            <input type="hidden" name="class_id"         value="{{ $classId }}">
            <input type="hidden" name="section_id"       value="{{ $sectionId }}">
            <input type="hidden" name="academic_year_id" value="{{ optional($activeYear)->id }}">

            {{-- BULK ACTIONS --}}
            <div class="d-flex align-items-center gap-2 p-3 border-bottom bg-light">
                <span class="me-2 fw-semibold small">Mark All:</span>
                <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">✅ All Present</button>
                <button type="button" class="btn btn-sm btn-outline-danger"  onclick="markAll('absent')">❌ All Absent</button>
                <button type="button" class="btn btn-sm btn-outline-warning" onclick="markAll('late')">⏰ All Late</button>
                <div class="ms-auto">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Attendance</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">#</th>
                            <th>Student</th>
                            <th>Roll No.</th>
                            <th>Status</th>
                            <th>Check-in Time</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        @php $existing = $attendanceMap->get($student->id); @endphp
                        <tr class="att-row" data-student="{{ $student->id }}">
                            <td>{{ $i+1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}"
                                         class="rounded-circle" style="width:34px;height:34px;object-fit:cover;" alt="">
                                    <div>
                                        <div class="fw-semibold">{{ $student->first_name }} {{ $student->last_name }}</div>
                                        <small class="text-muted">{{ $student->admission_number }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $student->roll_number ?? '—' }}</td>
                            <td>
                                <input type="hidden" name="attendance[{{ $student->id }}][status]"
                                       id="status-{{ $student->id }}" value="{{ $existing?->status ?? 'present' }}">
                                <div class="btn-group" role="group">
                                    @foreach(['present' => '✅ Present', 'absent' => '❌ Absent', 'late' => '⏰ Late', 'half_day' => '🌙 Half Day'] as $val => $label)
                                    <button type="button"
                                        class="att-btn btn btn-outline-secondary btn-sm {{ ($existing?->status ?? 'present') == $val ? 'active-'.$val : '' }}"
                                        data-status="{{ $val }}"
                                        data-student="{{ $student->id }}"
                                        onclick="setStatus('{{ $student->id }}', '{{ $val }}')">
                                        {{ $val === 'present' ? '✅' : ($val === 'absent' ? '❌' : ($val === 'late' ? '⏰' : '🌙')) }}
                                    </button>
                                    @endforeach
                                </div>
                            </td>
                            <td style="width:120px">
                                <input type="time" name="attendance[{{ $student->id }}][check_in_time]"
                                       class="form-control form-control-sm"
                                       value="{{ $existing?->check_in_time ? \Carbon\Carbon::parse($existing->check_in_time)->format('H:i') : '' }}">
                            </td>
                            <td>
                                <input type="text" name="attendance[{{ $student->id }}][note]"
                                       class="form-control form-control-sm"
                                       placeholder="Optional note"
                                       value="{{ $existing?->note }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ $students->count() }} students · {{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</small>
                <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i> Save Attendance</button>
            </div>

            {{-- SMS Alert --}}
            <div class="p-3 border-top bg-light">
                <form action="{{ route('attendance.sms_alerts') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="hidden" name="date" value="{{ $date }}">
                    <input type="hidden" name="class_id" value="{{ $classId }}">
                    <button type="submit" class="btn btn-outline-primary btn-sm" onclick="return confirm('Send SMS to parents of absent students?')">
                        <i class="fas fa-sms me-1"></i> Send SMS to Absent Parents
                    </button>
                    <small class="text-muted">Notifies parents of absences via SMS</small>
                </form>
            </div>
        </form>
    </div>
</div>
@elseif($classId)
    <div class="card"><div class="card-body text-center text-muted py-5"><i class="fas fa-users fa-2x mb-2 d-block"></i> No active students found in this class/section.</div></div>
@else
    <div class="card"><div class="card-body text-center text-muted py-5"><i class="fas fa-hand-pointer fa-2x mb-2 d-block"></i> Select a <strong>Class</strong> above to load students for attendance.</div></div>
@endif
@endsection

@push('scripts')
<script>
function setStatus(studentId, status) {
    document.getElementById('status-' + studentId).value = status;
    // update button styles
    const row = document.querySelector(`[data-student="${studentId}"].att-row`);
    row.querySelectorAll('.att-btn').forEach(btn => {
        const s = btn.dataset.status;
        btn.classList.remove('active-present','active-absent','active-late','active-half_day');
        if (s === status) btn.classList.add('active-' + s);
    });
    updateCounters();
}

function markAll(status) {
    document.querySelectorAll('input[id^="status-"]').forEach(inp => {
        const studentId = inp.id.replace('status-','');
        setStatus(studentId, status);
    });
}

function updateCounters() {
    const counts = {present:0, absent:0, late:0, half_day:0};
    document.querySelectorAll('input[id^="status-"]').forEach(inp => {
        if (counts[inp.value] !== undefined) counts[inp.value]++;
    });
    document.getElementById('cnt-present').textContent  = counts.present;
    document.getElementById('cnt-absent').textContent   = counts.absent;
    document.getElementById('cnt-late').textContent     = counts.late;
    document.getElementById('cnt-half_day').textContent = counts.half_day;
}

document.addEventListener('DOMContentLoaded', updateCounters);
</script>
@endpush
