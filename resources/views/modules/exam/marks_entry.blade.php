@extends('layouts.app')
@section('title', 'Marks Entry')

@push('styles')
<style>
.marks-table input.mark-input { width: 80px; text-align: center; }
.marks-table input.mark-input:focus { border-color: #3D5EE1; box-shadow: 0 0 0 2px rgba(61,94,225,.15); }
.absent-row { background: #fff8e1 !important; }
.student-avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
.result-pass { color: #28a745; font-weight: 700; }
.result-fail { color: #dc3545; font-weight: 700; }
.grade-pill { font-size: .7rem; padding: 2px 7px; border-radius: 20px; }
.quick-fill { cursor: pointer; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Marks Entry</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('school.exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Marks Entry</li>
            </ul>
        </div>
        <div class="col-auto">
            <a href="{{ route('school.exams.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to Exams</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STEP 1: SELECT EXAM + SCHEDULE --}}
<div class="card mb-3">
    <div class="card-header fw-semibold bg-primary text-white"><i class="fas fa-filter me-2"></i>Step 1: Select Exam & Subject Schedule</div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Select Exam <span class="text-danger">*</span></label>
                <select name="exam_id" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Select Exam --</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ request('exam_id')==$exam->id?'selected':'' }}>
                            {{ $exam->name }} ({{ optional($exam->examType)->name }})
                        </option>
                    @endforeach
                </select>
                @if($exams->isEmpty())<div class="form-text text-danger">No ongoing exams. <a href="{{ route('school.exams.index') }}">Mark an exam as Ongoing →</a></div>@endif
            </div>

            @if($schedules->count())
            <div class="col-md-4">
                <label class="form-label">Select Subject Schedule <span class="text-danger">*</span></label>
                <select name="schedule_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Select Subject --</option>
                    @foreach($schedules as $sch)
                        <option value="{{ $sch->id }}" {{ request('schedule_id')==$sch->id?'selected':'' }}>
                            {{ optional($sch->subject)->name }} – {{ optional($sch->classModel)->name }} | {{ $sch->exam_date->format('d M Y') }} | Max: {{ $sch->max_marks }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="exam_id" value="{{ request('exam_id') }}">
            @endif
        </form>
    </div>
</div>

@if($selectedSchedule && $students->count())

{{-- SELECTED SCHEDULE INFO BAR --}}
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 bg-primary-light text-center py-2">
            <div class="fw-bold text-primary">{{ optional($selectedSchedule->subject)->name }}</div>
            <div class="small text-muted">Subject</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-info-light text-center py-2">
            <div class="fw-bold text-info">{{ $selectedSchedule->max_marks }}</div>
            <div class="small text-muted">Max Marks</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning-light text-center py-2">
            <div class="fw-bold text-warning">{{ $selectedSchedule->min_marks }}</div>
            <div class="small text-muted">Pass Marks</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success-light text-center py-2">
            <div class="fw-bold text-success">{{ $students->count() }}</div>
            <div class="small text-muted">Students</div>
        </div>
    </div>
</div>

{{-- MARKS ENTRY TABLE --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">📝 Enter Marks — {{ optional($selectedSchedule->classModel)->name }}</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary quick-fill" onclick="fillAllPresent()">✅ Mark All Present</button>
            <button type="button" class="btn btn-sm btn-outline-secondary quick-fill" onclick="fillAllAbsent()">❌ Mark All Absent</button>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('school.exams.marks.save') }}" method="POST" id="marksForm">
            @csrf
            <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">
            <div class="table-responsive">
                <table class="table marks-table table-hover border-0 mb-2">
                    <thead class="student-thread">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Roll No.</th>
                            <th class="text-center">Marks (Max: {{ $selectedSchedule->max_marks }})</th>
                            <th class="text-center">Absent?</th>
                            <th class="text-center">Pass/Fail</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="marksBody">
                        @foreach($students as $i => $student)
                        @php $existingMark = $marks->get($student->id); @endphp
                        <tr id="row-{{ $student->id }}" class="{{ $existingMark && $existingMark == 0 ? 'absent-row' : '' }}">
                            <td class="text-muted small">{{ $i+1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="student-avatar">
                                    <div>
                                        <div class="fw-semibold small">{{ $student->first_name }} {{ $student->last_name }}</div>
                                        <div class="text-muted" style="font-size:.72rem">{{ $student->admission_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $student->roll_number ?? '—' }}</td>
                            <td class="text-center">
                                <input type="number" name="marks[{{ $student->id }}][marks]"
                                       id="marks-{{ $student->id }}"
                                       class="form-control form-control-sm mark-input d-inline-block"
                                       min="0" max="{{ $selectedSchedule->max_marks }}"
                                       value="{{ $existingMark ?? '' }}"
                                       placeholder="0-{{ $selectedSchedule->max_marks }}"
                                       oninput="updateResult('{{ $student->id }}', {{ $selectedSchedule->min_marks }}, {{ $selectedSchedule->max_marks }})">
                            </td>
                            <td class="text-center">
                                <div class="form-check d-flex justify-content-center mb-0">
                                    <input class="form-check-input absent-check" type="checkbox"
                                           name="marks[{{ $student->id }}][is_absent]"
                                           id="absent-{{ $student->id }}"
                                           value="1"
                                           onchange="toggleAbsent('{{ $student->id }}')"
                                           {{ !$existingMark && isset($marks[$student->id]) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <span id="result-{{ $student->id }}" class="">—</span>
                            </td>
                            <td>
                                <input type="text" name="marks[{{ $student->id }}][remarks]"
                                       class="form-control form-control-sm"
                                       placeholder="Optional" style="min-width:100px">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <button type="button" class="btn btn-outline-secondary me-2" onclick="window.location.reload()">Reset</button>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Save Marks</button>
            </div>
        </form>
    </div>
</div>

@elseif(request('exam_id') && $schedules->isEmpty())
<div class="alert alert-warning mt-3">
    <i class="fas fa-exclamation-triangle me-2"></i>No subject schedules found for this exam.
    <a href="{{ route('school.exams.schedule', request('exam_id')) }}" class="btn btn-sm btn-warning ms-2">Add Schedule →</a>
</div>
@elseif(!request('exam_id'))
<div class="alert alert-info mt-3">
    <i class="fas fa-info-circle me-2"></i> Select an <strong>ongoing exam</strong> above to start entering marks.
</div>
@endif

@endsection

@push('scripts')
<script>
const minMarks = {{ $selectedSchedule->min_marks ?? 0 }};
const maxMarks = {{ $selectedSchedule->max_marks ?? 100 }};

function updateResult(studentId, min, max) {
    const val = parseFloat(document.getElementById('marks-' + studentId).value);
    const el  = document.getElementById('result-' + studentId);
    if (isNaN(val)) { el.textContent = '—'; el.className = ''; return; }
    if (val >= min) {
        el.textContent = '✅ PASS';
        el.className = 'result-pass';
    } else {
        el.textContent = '❌ FAIL';
        el.className = 'result-fail';
    }
}

function toggleAbsent(studentId) {
    const row    = document.getElementById('row-' + studentId);
    const check  = document.getElementById('absent-' + studentId);
    const markIn = document.getElementById('marks-' + studentId);
    const result = document.getElementById('result-' + studentId);
    if (check.checked) {
        row.classList.add('absent-row');
        markIn.disabled = true;
        markIn.value    = '';
        result.textContent = 'AB';
        result.className = 'text-muted';
    } else {
        row.classList.remove('absent-row');
        markIn.disabled = false;
    }
}

function fillAllPresent() {
    document.querySelectorAll('.absent-check').forEach(c => {
        c.checked = false;
        const id = c.id.replace('absent-','');
        toggleAbsent(id);
    });
}

function fillAllAbsent() {
    document.querySelectorAll('.absent-check').forEach(c => {
        c.checked = true;
        const id = c.id.replace('absent-','');
        toggleAbsent(id);
    });
}

// Init existing marks pass/fail
document.querySelectorAll('.mark-input').forEach(inp => {
    if (inp.value) {
        const id = inp.id.replace('marks-','');
        updateResult(id, minMarks, maxMarks);
    }
});
</script>
@endpush
