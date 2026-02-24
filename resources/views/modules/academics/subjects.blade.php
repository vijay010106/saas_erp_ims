@extends('layouts.app')

@section('title', 'Subject Management')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Subject Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Subjects</li>
            </ul>
        </div>
        <div class="col-auto text-end">
            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#assign_subject_modal"><i class="fas fa-link"></i> Assign to Class</button>
            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#add_subject"><i class="fas fa-plus"></i> Add Subject</a>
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
                                <th>Subject Name</th>
                                <th>Subject Code</th>
                                <th>Type</th>
                                <th>Assigned Classes</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $subject)
                            <tr>
                                <td><strong>{{ $subject->name }}</strong></td>
                                <td><span class="badge bg-primary text-white">{{ $subject->code ?? 'N/A' }}</span></td>
                                <td><span class="badge bg-info-light text-info">{{ ucfirst($subject->type) }}</span></td>
                                <td>
                                    @foreach($subject->classSubjects as $cs)
                                        <span class="badge bg-light text-dark border">{{ optional($cs->schoolClass)->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    <span class="badge {{ $subject->status == 'active' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }}">
                                        {{ ucfirst($subject->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="actions">
                                        <a href="#" class="btn btn-sm bg-success-light me-2" data-bs-toggle="modal" data-bs-target="#edit_subject_{{ $subject->id }}">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <form action="{{ route('school.academics.subjects.destroy', $subject->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this subject?')">
                                                <i class="feather-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            {{-- Edit Subject Modal --}}
                            <div class="modal fade" id="edit_subject_{{ $subject->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Subject: {{ $subject->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('school.academics.subjects.update', $subject->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="mb-3">
                                                    <label class="form-label">Subject Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Subject Code</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $subject->code }}" placeholder="e.g. MATH101">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Type</label>
                                                    <select name="type" class="form-select">
                                                        <option value="theory" {{ $subject->type == 'theory' ? 'selected' : '' }}>Theory</option>
                                                        <option value="practical" {{ $subject->type == 'practical' ? 'selected' : '' }}>Practical</option>
                                                        <option value="both" {{ $subject->type == 'both' ? 'selected' : '' }}>Both</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="active" {{ $subject->status == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $subject->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                                <div class="text-end">
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No subjects found. Add your first subject!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Subject Modal --}}
<div class="modal fade" id="add_subject" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.subjects.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Mathematics" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code" class="form-control" placeholder="e.g. MATH101">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="theory">Theory</option>
                            <option value="practical">Practical</option>
                            <option value="both">Both (Theory + Practical)</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Add Subject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Assign Subject to Class Modal --}}
<div class="modal fade" id="assign_subject_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Subject to Class & Teacher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.subjects.assign_class') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">-- Select Subject --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                            @endforeach
                        </select>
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
                        <label class="form-label">Section (Optional)</label>
                        <select name="section_id" class="form-select">
                            <option value="">-- All Sections --</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}">{{ optional($section->schoolClass)->name }} - {{ $section->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign Teacher</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">-- No Teacher --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
