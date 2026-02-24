@extends('layouts.app')
@section('title', 'Student Promotion')

@push('styles')
<style>
.promo-filter-card { background: linear-gradient(135deg,#3D5EE1,#6f42c1); border-radius:14px; padding:20px; color:white; }
.promo-filter-card select, .promo-filter-card input { background: rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.3); color:white; border-radius:8px; }
.promo-filter-card select option { color:#000; }
.promo-filter-card .form-label { color:rgba(255,255,255,.85); font-size:.82rem; }
.student-promo-row { background:#fff; border-radius:10px; border:2px solid #e0e7ff; padding:10px 14px; margin-bottom:8px; transition:.2s; }
.student-promo-row:hover { border-color:#3D5EE1; box-shadow: 0 2px 10px rgba(61,94,225,.1); }
.student-promo-row.selected { border-color:#28a745; background:#f0fff4; }
.promo-avatar { width:38px; height:38px; border-radius:50%; object-fit:cover; }
.result-badge { padding: 3px 10px; border-radius: 20px; font-size:.78rem; cursor:pointer; border:2px solid transparent; }
.result-badge.selected-pass { background:#d4edda; border-color:#28a745; }
.result-badge.selected-fail { background:#f8d7da; border-color:#dc3545; }
.result-badge.selected-detained { background:#fff3cd; border-color:#ffc107; }
.stats-bar { display:flex; gap:20px; padding:12px 16px; background:#f8f9fa; border-radius:10px; }
.stats-bar .s-item .s-num { font-size:1.4rem; font-weight:700; }
.stats-bar .s-item .s-lbl { font-size:.75rem; color:#666; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Student Promotion</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                <li class="breadcrumb-item active">Promotion</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- PROMO CONFIG PANEL --}}
<div class="promo-filter-card mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-12 mb-1"><h5 class="mb-0">⚙️ Promotion Configuration</h5></div>
        <div class="col-md-3">
            <label class="form-label">Filter by Class</label>
            <select id="filterClass" class="form-select" onchange="filterStudents()">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Promote To Class</label>
            <select id="toClass" class="form-select">
                <option value="">Select Target Class</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Target Academic Year</label>
            <select id="toYear" class="form-select">
                <option value="">Select Target Year</option>
                @foreach($academicYears as $yr)
                    <option value="{{ $yr->id }}">{{ $yr->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Target Section</label>
            <select id="toSection" class="form-select">
                <option value="">Select Section</option>
            </select>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
            <button class="btn btn-light" onclick="selectAllPass()"><i class="fas fa-check-double me-1"></i> Mark All PASS</button>
            <button class="btn btn-outline-light" onclick="selectAllFail()"><i class="fas fa-times me-1"></i> Mark All FAIL</button>
            <button class="btn btn-warning text-dark ms-auto" onclick="processBulkPromotion()"><i class="fas fa-level-up-alt me-1"></i> Apply Promotion</button>
        </div>
    </div>
</div>

{{-- STATS BAR --}}
<div class="stats-bar mb-3">
    <div class="s-item"><div class="s-num text-primary" id="totalCount">{{ $students->count() }}</div><div class="s-lbl">Total</div></div>
    <div class="s-item"><div class="s-num text-success" id="passCount">0</div><div class="s-lbl">Marked Pass</div></div>
    <div class="s-item"><div class="s-num text-danger" id="failCount">0</div><div class="s-lbl">Marked Fail</div></div>
    <div class="s-item"><div class="s-num text-warning" id="detainedCount">0</div><div class="s-lbl">Detained</div></div>
    <div class="s-item"><div class="s-num text-secondary" id="pendingCount">{{ $students->count() }}</div><div class="s-lbl">Pending</div></div>
</div>

{{-- STUDENT LIST --}}
<form id="promoForm" method="POST">@csrf
<div id="studentList">
    @forelse($students as $student)
    <div class="student-promo-row d-flex align-items-center gap-3 flex-wrap"
         id="row-{{ $student->id }}"
         data-class="{{ $student->class_id }}">
        <input type="checkbox" class="form-check-input mt-0 student-check" value="{{ $student->id }}">
        <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="promo-avatar">
        <div class="flex-grow-1">
            <div class="fw-semibold">{{ $student->first_name }} {{ $student->last_name }}</div>
            <div class="small text-muted">{{ $student->admission_number }} | {{ optional($student->schoolClass)->name }} - {{ optional($student->section)->name }}</div>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <span class="result-badge bg-success-light text-success" onclick="setResult('{{ $student->id }}','pass',this)">✅ Pass</span>
            <span class="result-badge bg-warning-light text-warning" onclick="setResult('{{ $student->id }}','detained',this)">⚠️ Detained</span>
            <span class="result-badge bg-danger-light text-danger" onclick="setResult('{{ $student->id }}','fail',this)">❌ Fail</span>
            <input type="hidden" name="results[{{ $student->id }}]" id="result-{{ $student->id }}" value="">
            <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-primary" target="_blank" title="View Profile"><i class="fas fa-eye"></i></a>
            {{-- Individual promote button --}}
            <button type="button" class="btn btn-sm btn-outline-success" onclick="openSinglePromo('{{ $student->id }}','{{ addslashes($student->first_name.' '.$student->last_name) }}')">
                <i class="fas fa-arrow-up"></i> Promote
            </button>
        </div>
    </div>
    @empty
    <div class="text-center text-muted py-5">
        <i class="fas fa-user-graduate fa-2x mb-2 d-block opacity-25"></i>No active students found.
    </div>
    @endforelse
</div>
</form>

{{-- SINGLE STUDENT PROMOTE MODAL --}}
<div class="modal fade" id="singlePromoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Promote Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Promoting: <strong id="promoStudentName"></strong></p>
                <form id="singlePromoForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">To Class <span class="text-danger">*</span></label>
                        <select name="to_class_id" class="form-select" required id="singleToClass" onchange="loadSections(this.value,'singleToSection')">
                            <option value="">Select Class</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Section <span class="text-danger">*</span></label>
                        <select name="to_section_id" class="form-select" required id="singleToSection">
                            <option value="">Select Class First</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                        <select name="academic_year_id" class="form-select" required>
                            <option value="">Select Year</option>
                            @foreach($academicYears as $yr)
                                <option value="{{ $yr->id }}">{{ $yr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Result <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="result" value="pass" id="rPass" required> <label class="form-check-label text-success fw-bold" for="rPass">Pass</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="result" value="fail" id="rFail"> <label class="form-check-label text-danger fw-bold" for="rFail">Fail</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="result" value="detained" id="rDetained"> <label class="form-check-label text-warning fw-bold" for="rDetained">Detained</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="Optional notes"></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning ms-2">Confirm Promotion</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const resultCounts = { pass:0, fail:0, detained:0, pending:0 };

function setResult(id, result, badge) {
    // Remove old selection
    const prev = document.getElementById('result-'+id).value;
    if (prev) { document.getElementById('row-'+id).classList.remove('selected'); }

    document.getElementById('result-'+id).value = result;
    document.getElementById('row-'+id).classList.add('selected');

    // Highlight badge
    badge.parentNode.querySelectorAll('.result-badge').forEach(b => {
        b.classList.remove('selected-pass','selected-fail','selected-detained');
    });
    badge.classList.add('selected-' + result);

    updateStats();
}

function updateStats() {
    let pass=0,fail=0,detained=0,pending=0;
    document.querySelectorAll('[id^="result-"]').forEach(inp => {
        if (inp.value === 'pass') pass++;
        else if (inp.value === 'fail') fail++;
        else if (inp.value === 'detained') detained++;
        else pending++;
    });
    document.getElementById('passCount').textContent = pass;
    document.getElementById('failCount').textContent = fail;
    document.getElementById('detainedCount').textContent = detained;
    document.getElementById('pendingCount').textContent = pending;
}

function selectAllPass() {
    document.querySelectorAll('[id^="result-"]').forEach(inp => {
        const id = inp.id.replace('result-','');
        const firstBadge = document.querySelector(`#row-${id} .result-badge`);
        setResult(id, 'pass', firstBadge);
    });
}
function selectAllFail() {
    document.querySelectorAll('[id^="result-"]').forEach(inp => {
        const id = inp.id.replace('result-','');
        const badges = document.querySelectorAll(`#row-${id} .result-badge`);
        setResult(id, 'fail', badges[2]);
    });
}

function filterStudents() {
    const classId = document.getElementById('filterClass').value;
    document.querySelectorAll('.student-promo-row').forEach(row => {
        if (!classId || row.dataset.class === classId) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function loadSections(classId, targetId) {
    const sel = document.getElementById(targetId);
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!classId) { sel.innerHTML = '<option value="">Select Section</option>'; return; }
    fetch('{{ route("students.sections_by_class", ":id") }}'.replace(':id', classId))
        .then(r => r.json())
        .then(data => {
            sel.innerHTML = '<option value="">Select Section</option>';
            data.forEach(s => sel.innerHTML += `<option value="${s.id}">${s.name}</option>`);
        });
}

// Load sections for bulk promotion target
document.getElementById('toClass').addEventListener('change', function() {
    loadSections(this.value, 'toSection');
});

function openSinglePromo(id, name) {
    document.getElementById('promoStudentName').textContent = name;
    document.getElementById('singlePromoForm').action = '{{ url("students") }}/' + id + '/promote';
    new bootstrap.Modal(document.getElementById('singlePromoModal')).show();
}

function processBulkPromotion() {
    const toClass = document.getElementById('toClass').value;
    const toYear = document.getElementById('toYear').value;
    const toSection = document.getElementById('toSection').value;

    if (!toClass || !toYear) {
        alert('Please select Target Class and Academic Year first.');
        return;
    }

    const checkedStudents = [...document.querySelectorAll('.student-check:checked')].map(c => c.value);
    if (checkedStudents.length === 0) {
        alert('Please check at least one student row to bulk-promote.');
        return;
    }

    if (!confirm(`Promote ${checkedStudents.length} selected student(s)?`)) return;

    // Sequential promote calls
    let i = 0;
    const doNext = () => {
        if (i >= checkedStudents.length) { location.reload(); return; }
        const id = checkedStudents[i++];
        const result = document.getElementById('result-'+id).value || 'pass';
        fetch('{{ url("students") }}/' + id + '/promote', {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body: JSON.stringify({ to_class_id:toClass, to_section_id:toSection, academic_year_id:toYear, result:result })
        }).then(doNext);
    };
    doNext();
}
</script>
@endpush
