@extends('layouts.app')

@section('title', 'Section Management')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Sections</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('school.academics.classes.index') }}">Classes</a></li>
                <li class="breadcrumb-item active">Sections</li>
            </ul>
        </div>
        <div class="col-auto text-end">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_section">
                <i class="fas fa-plus"></i> Add Section
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row">
    <div class="col-sm-12">
        <div class="card card-table">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                        <thead class="student-thread">
                            <tr>
                                <th>Section</th>
                                <th>Class</th>
                                <th>Class Teacher</th>
                                <th>Seat Capacity</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sections as $section)
                            <tr>
                                <td><span class="fw-bold">{{ $section->name }}</span></td>
                                <td>{{ optional($section->schoolClass)->name ?? 'N/A' }}</td>
                                <td>
                                    @if($section->teacher_id)
                                        <span class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('assets/img/profiles/avatar-01.jpg') }}" alt="Teacher" class="rounded-circle" style="width:30px;height:30px;object-fit:cover;">
                                            {{ optional($section->teacher)->name ?? 'Assigned' }}
                                        </span>
                                    @else
                                        <span class="text-muted">Not Assigned</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info-light text-info">{{ $section->capacity }} seats</span>
                                </td>
                                <td>
                                    <span class="badge {{ $section->status == 'active' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }}">
                                        {{ ucfirst($section->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="actions">
                                        <a href="#" class="btn btn-sm bg-success-light me-2" data-bs-toggle="modal" data-bs-target="#edit_section_{{ $section->id }}">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <form action="{{ route('school.academics.sections.destroy', $section->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this section?')">
                                                <i class="feather-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            {{-- Edit Modal per Section --}}
                            <div class="modal fade" id="edit_section_{{ $section->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Section: {{ $section->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('school.academics.sections.update', $section->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="mb-3">
                                                    <label class="form-label">Section Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $section->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Class</label>
                                                    <select name="class_id" class="form-select" required>
                                                        @foreach($classes as $class)
                                                            <option value="{{ $class->id }}" {{ $section->class_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Class Teacher</label>
                                                    <select name="teacher_id" class="form-select">
                                                        <option value="">-- No Teacher --</option>
                                                        @foreach($teachers as $teacher)
                                                            <option value="{{ $teacher->id }}" {{ $section->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Seat Capacity</label>
                                                    <input type="number" name="capacity" class="form-control" value="{{ $section->capacity }}" min="1" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="active" {{ $section->status == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $section->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                                <div class="text-end">
                                                    <button type="submit" class="btn btn-primary">Update Section</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No sections found. Add your first section!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Section Modal --}}
<div class="modal fade" id="add_section" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.sections.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Section Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Section A" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Select Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign Class Teacher</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">-- No Teacher --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seat Capacity <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control" value="40" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Create Section</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
