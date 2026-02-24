@extends('layouts.app')
@section('title', 'Grading System')

@push('styles')
<style>
.grade-row { border-radius: 8px; border: 1px solid #e0e7ff; padding: 10px 14px; margin-bottom: 6px; display: flex; align-items: center; gap: 14px; transition:.2s; }
.grade-row:hover { border-color:#3D5EE1; }
.grade-badge { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; color: white; flex-shrink: 0; }
.pct-bar { flex-grow: 1; height: 8px; border-radius: 4px; background: #e9ecef; overflow: hidden; }
.pct-fill { height: 100%; border-radius: 4px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Grading System</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('school.exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Grading</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            {{-- Import CBSE --}}
            <form action="{{ route('school.exams.grading.cbse') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-info btn-sm" onclick="return confirm('This will replace ALL current grades with CBSE Standard grades. Continue?')">
                    <i class="fas fa-download me-1"></i> Import CBSE Preset
                </button>
            </form>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                <i class="fas fa-plus me-1"></i> Add Grade
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-4">
    {{-- CURRENT GRADES --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header fw-semibold">🎯 Current Grading Scale ({{ $grades->count() }} entries)</div>
            <div class="card-body">
                @if($grades->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="fas fa-star fa-2x mb-2 d-block opacity-25"></i>
                    No grading scale defined. Import CBSE preset or add manually.
                </div>
                @else
                @foreach($grades as $grade)
                @php
                    $pct = $grade->max_percentage;
                    $gradeColors = [
                        'A1'=>'#28a745','A2'=>'#5cb85c','B1'=>'#17a2b8','B2'=>'#4bc8e0',
                        'C1'=>'#ffc107','C2'=>'#ffda47','D'=>'#fd7e14','E1'=>'#dc3545','E2'=>'#c82333'
                    ];
                    $color = $gradeColors[$grade->grade] ?? '#6c757d';
                @endphp
                <div class="grade-row">
                    <div class="grade-badge" style="background: {{ $color }}">{{ $grade->grade }}</div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold small">{{ $grade->name }} — {{ $grade->remark }}</span>
                            <span class="small text-muted">{{ $grade->min_percentage }}% – {{ $grade->max_percentage }}%</span>
                        </div>
                        <div class="pct-bar">
                            <div class="pct-fill" style="width:{{ $pct }}%; background: {{ $color }};"></div>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-xs bg-success-light btn-sm" onclick="editGrade('{{ $grade->id }}','{{ $grade->name }}','{{ $grade->grade }}','{{ $grade->min_percentage }}','{{ $grade->max_percentage }}','{{ $grade->remark }}')">
                            <i class="feather-edit"></i>
                        </button>
                        <form action="{{ route('school.exams.grading.destroy', $grade->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs bg-danger-light btn-sm" onclick="return confirm('Delete?')"><i class="feather-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- CBSE REFERENCE --}}
    <div class="col-md-5">
        <div class="card border-info">
            <div class="card-header bg-info text-white fw-semibold"><i class="fas fa-info-circle me-2"></i>CBSE Standard Reference</div>
            <div class="card-body p-0">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="student-thread">
                        <tr><th>Grade</th><th>% Range</th><th>Remark</th></tr>
                    </thead>
                    <tbody>
                        @foreach($presets as $p)
                        <tr>
                            <td><span class="badge bg-primary">{{ $p['grade'] }}</span></td>
                            <td>{{ $p['min_percentage'] }}% – {{ $p['max_percentage'] }}%</td>
                            <td>{{ $p['remark'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-3 border-warning">
            <div class="card-header bg-warning text-dark fw-semibold"><i class="fas fa-lightbulb me-2"></i>How Grading Works</div>
            <div class="card-body small">
                <ul class="mb-0 ps-3">
                    <li>Grades are auto-calculated based on <strong>percentage</strong> of marks obtained.</li>
                    <li>Each marks entry automatically maps to a grade from this scale.</li>
                    <li>Report cards use this scale for grade printing.</li>
                    <li>CBSE preset uses 9-point grading (A1 to E2).</li>
                    <li>You can create custom scales e.g. State Board, ICSE etc.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- ADD GRADE MODAL --}}
<div class="modal fade" id="addGradeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Grade Scale Entry</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.exams.grading.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Scale Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. CBSE, State Board">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Grade <span class="text-danger">*</span></label>
                            <input type="text" name="grade" class="form-control" required placeholder="e.g. A1, B2, C">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Min % <span class="text-danger">*</span></label>
                            <input type="number" name="min_percentage" class="form-control" required min="0" max="100" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max % <span class="text-danger">*</span></label>
                            <input type="number" name="max_percentage" class="form-control" required min="0" max="100" step="0.01">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remark</label>
                            <input type="text" name="remark" class="form-control" placeholder="e.g. Outstanding, Pass, Fail">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editGradeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Grade</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editGradeForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Scale Name</label>
                            <input type="text" name="name" id="eGName" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Grade</label>
                            <input type="text" name="grade" id="eGGrade" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Min %</label>
                            <input type="number" name="min_percentage" id="eGMin" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max %</label>
                            <input type="number" name="max_percentage" id="eGMax" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remark</label>
                            <input type="text" name="remark" id="eGRemark" class="form-control">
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
function editGrade(id, name, grade, min, max, remark) {
    document.getElementById('eGName').value = name;
    document.getElementById('eGGrade').value = grade;
    document.getElementById('eGMin').value = min;
    document.getElementById('eGMax').value = max;
    document.getElementById('eGRemark').value = remark;
    document.getElementById('editGradeForm').action = '{{ url("exams/grading") }}/' + id;
    new bootstrap.Modal(document.getElementById('editGradeModal')).show();
}
</script>
@endpush
