@extends('layouts.app')
@section('title', 'Exam Types')

@push('styles')
<style>
.type-card { border-radius: 12px; border: 2px solid #e8eeff; transition: .2s; }
.type-card:hover { border-color: #3D5EE1; box-shadow: 0 4px 14px rgba(61,94,225,.1); }
.type-icon { width: 46px; height: 46px; border-radius: 10px; background: linear-gradient(135deg,#3D5EE1,#6f42c1); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Exam Types</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('school.exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Exam Types</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTypeModal"><i class="fas fa-plus me-1"></i> New Exam Type</button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- PRESET TYPES INFO --}}
<div class="alert alert-info d-flex align-items-center gap-2 mb-3">
    <i class="fas fa-info-circle"></i>
    <span>Standard types: <strong>Unit Test</strong>, <strong>Half Yearly</strong>, <strong>Annual / Final</strong>, <strong>Pre-Board</strong>, <strong>Quarterly</strong> — Add custom types as needed.</span>
</div>

<div class="row g-3">
    @forelse($types as $type)
    <div class="col-md-4">
        <div class="card type-card">
            <div class="card-body d-flex align-items-start gap-3">
                <div class="type-icon">
                    @php
                        $icons = ['unit'=>'fas fa-pencil-alt','half'=>'fas fa-calendar-half','annual'=>'fas fa-award','board'=>'fas fa-university','quarterly'=>'fas fa-chart-bar'];
                        $icon = 'fas fa-clipboard-list';
                        foreach($icons as $k=>$v) { if(str_contains(strtolower($type->slug),$k)) { $icon=$v; break; } }
                    @endphp
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $type->name }}</h6>
                            <div class="small text-muted">{{ $type->exams_count }} exam(s)</div>
                        </div>
                        <span class="badge {{ $type->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($type->status) }}</span>
                    </div>
                    @if($type->description)
                    <p class="small text-muted mt-1 mb-0">{{ $type->description }}</p>
                    @endif
                    <div class="mt-2 d-flex gap-1">
                        <button class="btn btn-xs bg-success-light btn-sm" onclick="editType('{{ $type->id }}','{{ $type->name }}','{{ $type->description }}','{{ $type->status }}')">
                            <i class="feather-edit"></i>
                        </button>
                        <form action="{{ route('school.exams.types.destroy', $type->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs bg-danger-light btn-sm" onclick="return confirm('Delete {{ $type->name }}?')"><i class="feather-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="fas fa-clipboard-list fa-3x mb-3 d-block opacity-25"></i>
        No exam types yet. <button onclick="document.getElementById('addTypeModal').style=''" class="btn btn-link p-0">Add your first type →</button>
    </div>
    @endforelse
</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addTypeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Exam Type</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.exams.types.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Type Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Unit Test, Half Yearly, Annual">
                        <div class="form-text">Common: Unit Test · Half Yearly · Annual · Pre-Board · Quarterly</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Optional details"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Type</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editTypeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Exam Type</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editTypeForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editDesc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="editStatus" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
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
function editType(id, name, desc, status) {
    document.getElementById('editName').value = name;
    document.getElementById('editDesc').value = desc;
    document.getElementById('editStatus').value = status;
    document.getElementById('editTypeForm').action = '{{ url("exams/types") }}/' + id;
    new bootstrap.Modal(document.getElementById('editTypeModal')).show();
}
</script>
@endpush
