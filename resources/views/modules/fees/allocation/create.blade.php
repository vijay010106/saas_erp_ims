@extends('layouts.app')

@section('title', 'Assign Fees to Students')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Assign Fees</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Assign Fees</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="card">
    <div class="card-header"><h5 class="mb-0">Bulk Fee Assignment</h5></div>
    <div class="card-body">
        <form action="{{ route('fees.allocations.store') }}" method="POST" id="assignForm">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Fee Structure <span class="text-danger">*</span></label>
                    <select name="fee_master_id" class="form-select" required>
                        <option value="">Select Fee...</option>
                        @foreach($feeMasters as $fm)
                            <option value="{{ $fm->id }}">{{ optional($fm->feeGroup)->name }} — {{ optional($fm->feeType)->name }} (₹{{ number_format($fm->amount, 2) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Scholarship / Discount</label>
                    <select name="scholarship_id" class="form-select">
                        <option value="">No Scholarship</option>
                        @foreach($scholarships as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->type === 'percentage' ? $s->value.'%' : '₹'.$s->value }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Installment Label</label>
                    <input type="text" name="installment_label" class="form-control" placeholder="e.g. Term 1, Q2, Annual">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Filter by Class</label>
                    <select id="filterClass" class="form-select" onchange="filterStudents(this.value)">
                        <option value="">All</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Select All --}}
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleAll(this)">
                    <label class="form-check-label fw-bold" for="selectAll">Select All Students</label>
                </div>
                <span class="badge bg-primary" id="selectedCount">0 selected</span>
            </div>

            <div class="table-responsive" style="max-height: 400px; overflow-y:auto;">
                <table class="table table-hover mb-0" id="studentTable">
                    <thead class="student-thread sticky-top">
                        <tr><th width="40"></th><th>Student</th><th>Admission No.</th><th>Class</th><th>Section</th></tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr class="student-row" data-class="{{ $student->class_id }}">
                            <td>
                                <input class="form-check-input student-check" type="checkbox"
                                       name="student_ids[]" value="{{ $student->id }}"
                                       onchange="updateCount()">
                            </td>
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->admission_number }}</td>
                            <td>{{ optional($student->schoolClass)->name }}</td>
                            <td>{{ optional($student->section)->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-success px-4" id="assignBtn" disabled>
                    <i class="fas fa-check me-1"></i> Assign Fees to Selected Students
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleAll(cb) {
    document.querySelectorAll('.student-check:not(:disabled)').forEach(c => c.checked = cb.checked);
    updateCount();
}

function updateCount() {
    const count = document.querySelectorAll('.student-check:checked').length;
    document.getElementById('selectedCount').textContent = count + ' selected';
    document.getElementById('assignBtn').disabled = count === 0;
    document.getElementById('selectAll').indeterminate = count > 0 && count < document.querySelectorAll('.student-check').length;
}

function filterStudents(classId) {
    document.querySelectorAll('.student-row').forEach(row => {
        row.style.display = (!classId || row.dataset.class === classId) ? '' : 'none';
    });
    document.querySelectorAll('.student-check:checked').forEach(c => {
        if (c.closest('tr').style.display === 'none') {
            c.checked = false;
        }
    });
    updateCount();
}
</script>
@endpush
