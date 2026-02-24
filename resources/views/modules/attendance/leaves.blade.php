@extends('layouts.app')

@section('title', 'Leave Applications')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Leave Applications</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}">Attendance</a></li>
                <li class="breadcrumb-item active">Leave Applications</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newLeaveModal">
                <i class="fas fa-plus me-1"></i> New Leave Application
            </button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- Status filter tabs --}}
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ !request('status') ? 'active' : '' }}" href="{{ route('attendance.leaves') }}">All ({{ $leaves->count() }})</a></li>
    <li class="nav-item"><a class="nav-link {{ request('status')=='pending' ? 'active' : '' }}" href="?status=pending">⏳ Pending ({{ $leaves->where('status','pending')->count() }})</a></li>
    <li class="nav-item"><a class="nav-link {{ request('status')=='approved' ? 'active' : '' }}" href="?status=approved">✅ Approved ({{ $leaves->where('status','approved')->count() }})</a></li>
    <li class="nav-item"><a class="nav-link {{ request('status')=='rejected' ? 'active' : '' }}" href="?status=rejected">❌ Rejected ({{ $leaves->where('status','rejected')->count() }})</a></li>
</ul>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ optional($leave->student)->first_name }} {{ optional($leave->student)->last_name }}</div>
                            <small class="text-muted">{{ optional($leave->student)->admission_number }}</small>
                        </td>
                        <td>{{ optional($leave->student?->schoolClass)->name }} - {{ optional($leave->student?->section)->name }}</td>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td><span class="badge bg-secondary">{{ $leave->days }} day(s)</span></td>
                        <td>{{ $leave->reason }}</td>
                        <td>
                            @if($leave->status === 'pending')
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @elseif($leave->status === 'approved')
                                <span class="badge bg-success">✅ Approved</span>
                            @else
                                <span class="badge bg-danger">❌ Rejected</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($leave->status === 'pending')
                            <div class="d-flex justify-content-end gap-1">
                                <form action="{{ route('attendance.leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Approve this leave?')">✅ Approve</button>
                                </form>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">❌ Reject</button>
                            </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Reject Modal --}}
                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Reject Leave</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <form action="{{ route('attendance.leaves.reject', $leave->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Reason for Rejection</label>
                                            <textarea name="remarks" class="form-control" rows="3" required></textarea>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-danger">Reject Leave</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No leave applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- New Leave Modal --}}
<div class="modal fade" id="newLeaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">New Leave Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('attendance.leaves.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Student <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Search / Select Student...</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->first_name }} {{ $s->last_name }} — {{ $s->admission_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">From Date <span class="text-danger">*</span></label>
                            <input type="date" name="from_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">To Date <span class="text-danger">*</span></label>
                            <input type="date" name="to_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                        <input type="text" name="reason" class="form-control" placeholder="e.g. Fever, Family function" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
