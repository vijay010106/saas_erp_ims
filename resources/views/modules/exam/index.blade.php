@extends('layouts.app')
@section('title', 'Examinations')

@push('styles')
<style>
.stat-card { border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 14px; }
.stat-icon { width: 48px; height: 48px; border-radius: 10px; background: rgba(255,255,255,.25); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
.stat-num { font-size: 1.7rem; font-weight: 700; line-height: 1; }
.exam-card { border: 2px solid #e8eeff; border-radius: 12px; transition: .2s; }
.exam-card:hover { border-color: #3D5EE1; box-shadow: 0 4px 14px rgba(61,94,225,.1); }
.status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Examination Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Examinations</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2 flex-wrap">
            <a href="{{ route('school.exams.types') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-tags me-1"></i> Exam Types</a>
            <a href="{{ route('school.exams.grading') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-star me-1"></i> Grading</a>
            <a href="{{ route('school.exams.marks_entry') }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-pen me-1"></i> Marks Entry</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExamModal"><i class="fas fa-plus me-1"></i> New Exam</button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg,#3D5EE1,#5e7df8)">
            <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
            <div><div class="stat-num">{{ $stats['total'] }}</div><div class="small opacity-85">Total Exams</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg,#ffc107,#ffda47)">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="stat-num">{{ $stats['pending'] }}</div><div class="small opacity-85">Pending</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg,#17a2b8,#5ec5d6)">
            <div class="stat-icon"><i class="fas fa-running"></i></div>
            <div><div class="stat-num">{{ $stats['ongoing'] }}</div><div class="small opacity-85">Ongoing</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-white" style="background: linear-gradient(135deg,#28a745,#4fd679)">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div><div class="stat-num">{{ $stats['completed'] }}</div><div class="small opacity-85">Completed</div></div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Exam Type</label>
                <select name="exam_type_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    @foreach($examTypes as $t)
                        <option value="{{ $t->id }}" {{ request('exam_type_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                    <option value="ongoing" {{ request('status')=='ongoing'?'selected':'' }}>Ongoing</option>
                    <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                </select>
            </div>
            @if(request()->hasAny(['exam_type_id','status']))
            <div class="col-md-2">
                <a href="{{ route('school.exams.index') }}" class="btn btn-outline-secondary btn-sm">Clear ✕</a>
            </div>
            @endif
        </form>
    </div>
</div>

{{-- EXAM LIST --}}
<div class="row g-3">
    @forelse($exams as $exam)
    @php
        $statusColors = ['pending'=>['border'=>'#ffc107','badge'=>'bg-warning text-dark'], 'ongoing'=>['border'=>'#17a2b8','badge'=>'bg-info'], 'completed'=>['border'=>'#28a745','badge'=>'bg-success']];
        $sc = $statusColors[$exam->status] ?? ['border'=>'#dee2e6','badge'=>'bg-secondary'];
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="exam-card card" style="border-left: 4px solid {{ $sc['border'] }}; border-top-left-radius:0; border-bottom-left-radius:0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $exam->name }}</h6>
                        <span class="small text-muted">{{ optional($exam->examType)->name }}</span>
                    </div>
                    <span class="badge {{ $sc['badge'] }}">{{ ucfirst($exam->status) }}</span>
                </div>
                <div class="small text-muted mb-2">
                    <i class="fas fa-calendar me-1"></i> {{ $exam->start_date->format('d M Y') }} → {{ $exam->end_date->format('d M Y') }}
                    &nbsp;·&nbsp; <i class="fas fa-graduation-cap me-1"></i> {{ optional($exam->academicYear)->name }}
                </div>
                <div class="d-flex gap-1 flex-wrap mt-2">
                    <a href="{{ route('school.exams.schedule', $exam->id) }}" class="btn btn-sm bg-info-light" title="Manage Schedule"><i class="fas fa-calendar-check me-1"></i> Schedule</a>
                    <a href="{{ route('school.exams.results') }}?exam_id={{ $exam->id }}" class="btn btn-sm bg-primary-light" title="View Results"><i class="fas fa-chart-bar me-1"></i> Results</a>
                    @if($exam->status !== 'completed')
                    <form action="{{ route('school.exams.publish', $exam->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm bg-success-light" title="Publish / Mark Completed" onclick="return confirm('Mark this exam as COMPLETED and publish results?')"><i class="fas fa-bullhorn"></i></button>
                    </form>
                    @endif
                    <button class="btn btn-sm bg-warning-light" title="Edit" onclick="openEditExam('{{ $exam->id }}','{{ addslashes($exam->name) }}','{{ $exam->exam_type_id }}','{{ $exam->academic_year_id }}','{{ $exam->start_date->format('Y-m-d') }}','{{ $exam->end_date->format('Y-m-d') }}','{{ $exam->status }}')">
                        <i class="feather-edit"></i>
                    </button>
                    <form action="{{ route('school.exams.destroy', $exam->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this exam?')"><i class="feather-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="fas fa-clipboard-list fa-3x mb-3 d-block opacity-25"></i>
        No exams yet. <button class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#addExamModal">Create your first exam →</button>
    </div>
    @endforelse
</div>

{{-- ADD EXAM MODAL --}}
<div class="modal fade" id="addExamModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Create New Exam</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.exams.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Exam Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. 2024-25 Annual Examination">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Exam Type <span class="text-danger">*</span></label>
                            <select name="exam_type_id" class="form-select" required>
                                <option value="">Select Type</option>
                                @foreach($examTypes as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                <option value="">Select Year</option>
                                @foreach($academicYears as $yr)
                                    <option value="{{ $yr->id }}">{{ $yr->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Exam</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT EXAM MODAL --}}
<div class="modal fade" id="editExamModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Exam</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editExamForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Exam Name</label>
                        <input type="text" name="name" id="editExamName" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Exam Type</label>
                            <select name="exam_type_id" id="editExamType" class="form-select" required>
                                @foreach($examTypes as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" id="editExamYear" class="form-select" required>
                                @foreach($academicYears as $yr)
                                    <option value="{{ $yr->id }}">{{ $yr->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="editExamStart" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" id="editExamEnd" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select name="status" id="editExamStatus" class="form-select" required>
                                <option value="pending">Pending</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditExam(id, name, typeId, yearId, start, end, status) {
    document.getElementById('editExamName').value = name;
    document.getElementById('editExamType').value = typeId;
    document.getElementById('editExamYear').value = yearId;
    document.getElementById('editExamStart').value = start;
    document.getElementById('editExamEnd').value = end;
    document.getElementById('editExamStatus').value = status;
    document.getElementById('editExamForm').action = '{{ url("exams") }}/' + id;
    new bootstrap.Modal(document.getElementById('editExamModal')).show();
}
</script>
@endpush
