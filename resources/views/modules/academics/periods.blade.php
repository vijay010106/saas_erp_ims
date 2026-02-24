@extends('layouts.app')

@section('title', 'Period Setup')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Period Setup</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('school.academics.timetable.index') }}">Timetable</a></li>
                <li class="breadcrumb-item active">Periods</li>
            </ul>
        </div>
        <div class="col-auto text-end">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_period"><i class="fas fa-plus"></i> Add Period</a>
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
                                <th>Order</th>
                                <th>Period Name</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Type</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periods as $period)
                            <tr>
                                <td>{{ $period->sort_order }}</td>
                                <td><strong>{{ $period->name }}</strong></td>
                                <td>{{ $period->start_time }}</td>
                                <td>{{ $period->end_time }}</td>
                                <td>
                                    <span class="badge {{ $period->is_break ? 'bg-warning-light text-warning' : 'bg-primary-light text-primary' }}">
                                        {{ $period->is_break ? 'Break' : 'Class' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('school.academics.periods.destroy', $period->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this period?')">
                                            <i class="feather-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No periods found. Add your first period!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Period Modal --}}
<div class="modal fade" id="add_period" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Period</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('school.academics.periods.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Period Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Period 1 or Lunch Break" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">End Time <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $periods->count() + 1 }}" min="1">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_break" name="is_break" value="1">
                            <label class="form-check-label" for="is_break">Is this a Break/Lunch period?</label>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Add Period</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
