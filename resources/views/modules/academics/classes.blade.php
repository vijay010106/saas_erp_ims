@extends('layouts.app')

@section('title', 'Class Management')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Classes</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Classes</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_class"><i class="fas fa-plus"></i> Add Class</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row">
    <div class="col-sm-12">
        <div class="card card-table">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                        <thead class="student-thread">
                            <tr>
                                <th>Class Name</th>
                                <th>Sections</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classes as $class)
                            <tr>
                                <td><strong>{{ $class->name }}</strong></td>
                                <td>
                                    @forelse($class->sections as $section)
                                        <span class="badge bg-info-light text-info">{{ $section->name }}</span>
                                    @empty
                                        <span class="text-muted small">No sections</span>
                                    @endforelse
                                </td>
                                <td>
                                    <span class="badge {{ $class->status == 'active' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }}">
                                        {{ ucfirst($class->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="actions d-flex justify-content-end gap-2">
                                        <a href="#" class="btn btn-sm bg-success-light" data-bs-toggle="modal" data-bs-target="#edit_class_{{ $class->id }}">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <form action="{{ route('school.academics.classes.destroy', $class->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm bg-danger-light" onclick="return confirm('Delete class &quot;{{ $class->name }}&quot; and all its sections?')">
                                                <i class="feather-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Edit Class Modal --}}
                            <div class="modal fade" id="edit_class_{{ $class->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Class: {{ $class->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('school.academics.classes.update', $class->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="mb-3">
                                                    <label class="form-label">Class Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $class->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="active" {{ $class->status == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $class->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                                <div class="text-end">
                                                    <button type="submit" class="btn btn-primary">Update Class</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No classes found. Add your first class!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Class Modal --}}
<div class="modal fade" id="add_class" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Class</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.classes.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>Class Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Class 10" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Create Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
