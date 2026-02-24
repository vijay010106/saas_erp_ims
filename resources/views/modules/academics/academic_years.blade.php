@extends('layouts.app')

@section('title', 'Academic Years & Sessions')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Academic Years</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Academic Years</li>
            </ul>
        </div>
        <div class="col-auto text-end">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_year"><i class="fas fa-plus"></i> New Session</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- Active Year Banner --}}
@php $activeYear = $academicYears->where('is_active', true)->first(); @endphp
@if($activeYear)
<div class="alert alert-success d-flex align-items-center gap-3" role="alert">
    <i class="fas fa-calendar-check fa-2x"></i>
    <div>
        <strong>Current Active Session:</strong> {{ $activeYear->name }}
        &nbsp;&mdash;&nbsp;
        {{ \Carbon\Carbon::parse($activeYear->start_date)->format('d M Y') }} to {{ \Carbon\Carbon::parse($activeYear->end_date)->format('d M Y') }}
        &nbsp;
        <a href="#promote_modal" data-bs-toggle="modal" data-bs-target="#promote_modal" class="btn btn-sm btn-warning ms-2">
            <i class="fas fa-arrow-circle-up"></i> Run Promotion
        </a>
    </div>
</div>
@endif

<div class="row">
    <div class="col-sm-12">
        <div class="card card-table">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                        <thead class="student-thread">
                            <tr>
                                <th>Session Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($academicYears as $year)
                            <tr>
                                <td>
                                    <strong>{{ $year->name }}</strong>
                                    @if($year->is_active) <span class="badge bg-success ms-2">Active</span> @endif
                                    @if($year->status == 'archived') <span class="badge bg-secondary ms-2">Archived</span> @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($year->start_date)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($year->end_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $year->is_active ? 'bg-success-light text-success' : ($year->status == 'archived' ? 'bg-secondary text-white' : 'bg-warning-light text-warning') }}">
                                        {{ $year->is_active ? 'Active' : ($year->status == 'archived' ? 'Archived' : 'Inactive') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="actions d-flex justify-content-end gap-2">
                                        @if(!$year->is_active && $year->status != 'archived')
                                        <form action="{{ route('school.academics.years.activate', $year->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-success" title="Set as Active"><i class="fas fa-check-circle"></i> Activate</button>
                                        </form>
                                        @endif
                                        @if(!$year->is_active && $year->status != 'archived')
                                        <form action="{{ route('school.academics.years.archive', $year->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm bg-secondary-light text-secondary" title="Archive Session" onclick="return confirm('Archive this session?')"><i class="fas fa-archive"></i></button>
                                        </form>
                                        @endif
                                        <a href="#" class="btn btn-sm bg-success-light" data-bs-toggle="modal" data-bs-target="#edit_year_{{ $year->id }}">
                                            <i class="feather-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            {{-- Edit Year Modal --}}
                            <div class="modal fade" id="edit_year_{{ $year->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Session: {{ $year->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('school.academics.years.update', $year->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="mb-3">
                                                    <label class="form-label">Session Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $year->name }}" required>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label">Start Date</label>
                                                        <input type="date" name="start_date" class="form-control" value="{{ $year->start_date->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">End Date</label>
                                                        <input type="date" name="end_date" class="form-control" value="{{ $year->end_date->format('Y-m-d') }}" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="is_active_{{ $year->id }}" name="is_active" value="1" {{ $year->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="is_active_{{ $year->id }}">Set as Active Session</label>
                                                    </div>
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
                            <tr><td colspan="5" class="text-center text-muted py-4">No academic sessions found. Create your first session!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Year Modal --}}
<div class="modal fade" id="add_year" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Academic Session</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.years.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Session Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. 2025-2026" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active_new" name="is_active" value="1">
                            <label class="form-check-label" for="is_active_new">Set as Active Session</label>
                        </div>
                        <small class="text-muted">Note: Activating this will deactivate the current active session.</small>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Create Session</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Promotion Modal --}}
<div class="modal fade" id="promote_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-user-graduate me-2"></i> Student Promotion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info"><i class="fas fa-info-circle me-1"></i> Select which class students should be promoted from and to. All students in the source class will be bulk-promoted.</div>
                <form action="{{ route('school.academics.years.promote') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">From Academic Year <span class="text-danger">*</span></label>
                        <select name="from_year_id" class="form-select" required>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ $year->is_active ? 'selected' : '' }}>{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Academic Year <span class="text-danger">*</span></label>
                        <select name="to_year_id" class="form-select" required>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">From Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Select Class to Promote --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Class (Target)</label>
                        <select name="to_class_id" class="form-select">
                            <option value="">-- Same Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-warning" onclick="return confirm('This will promote ALL students in the selected class. Are you sure?')">
                            <i class="fas fa-arrow-up"></i> Run Promotion
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
