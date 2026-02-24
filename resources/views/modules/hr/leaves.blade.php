@extends('layouts.app')
@section('title', 'Leave Management')

@push('styles')
<style>
.leave-type-sick    { background:#fff3cd; color:#856404; }
.leave-type-casual  { background:#cce5ff; color:#004085; }
.leave-type-earned  { background:#d4edda; color:#155724; }
.leave-type-maternity { background:#f8d7da; color:#721c24; }
.leave-type-paternity { background:#e9d5ff; color:#4b1d8b; }
.leave-type-other   { background:#e2e3e5; color:#383d41; }
.leave-badge { font-size: .72rem; padding: 2px 8px; border-radius: 20px; }
.stat-mini { border-radius: 8px; padding: 12px 16px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Leave Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Leave Approval</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
                <i class="fas fa-plus me-1"></i> Apply Leave
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-mini bg-warning-light text-center">
            <div class="fs-3 fw-bold text-warning">{{ $stats['pending'] }}</div>
            <div class="small text-muted">Pending Approval</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-mini bg-success-light text-center">
            <div class="fs-3 fw-bold text-success">{{ $stats['approved'] }}</div>
            <div class="small text-muted">Approved</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-mini bg-danger-light text-center">
            <div class="fs-3 fw-bold text-danger">{{ $stats['rejected'] }}</div>
            <div class="small text-muted">Rejected</div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    @foreach(['pending','approved','rejected','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="leave_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Leave Types</option>
                    @foreach(['sick','casual','earned','maternity','paternity','other'] as $lt)
                    <option value="{{ $lt }}" {{ request('leave_type')==$lt?'selected':'' }}>{{ ucfirst($lt) }}</option>
                    @endforeach
                </select>
            </div>
            @if(request()->hasAny(['status','leave_type']))
            <div class="col-md-2"><a href="{{ route('hr.leaves') }}" class="btn btn-outline-secondary btn-sm">Clear ✕</a></div>
            @endif
        </form>
    </div>
</div>

{{-- LEAVE TABLE --}}
<div class="card">
    <div class="card-header fw-semibold">📋 Leave Applications</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Staff Member</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th class="text-center">Days</th>
                        <th>Reason</th>
                        <th class="text-center">Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $leave->staff->full_name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $leave->staff->designation }}</div>
                        </td>
                        <td>
                            <span class="leave-badge leave-type-{{ $leave->leave_type }}">{{ ucfirst($leave->leave_type) }}</span>
                        </td>
                        <td class="small">{{ $leave->from_date->format('d M Y') }}</td>
                        <td class="small">{{ $leave->to_date->format('d M Y') }}</td>
                        <td class="text-center"><span class="badge bg-primary">{{ $leave->days }}</span></td>
                        <td class="small text-muted" style="max-width:180px">{{ Str::limit($leave->reason, 60) }}</td>
                        <td class="text-center">
                            @php
                                $statusClr = ['pending'=>'bg-warning text-dark','approved'=>'bg-success','rejected'=>'bg-danger','cancelled'=>'bg-secondary'];
                            @endphp
                            <span class="badge {{ $statusClr[$leave->status] ?? 'bg-secondary' }}">{{ ucfirst($leave->status) }}</span>
                        </td>
                        <td>
                            @if($leave->status === 'pending')
                            <form action="{{ route('hr.leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-xs btn-sm bg-success-light" title="Approve"><i class="fas fa-check"></i></button>
                            </form>
                            <button class="btn btn-xs btn-sm bg-danger-light" title="Reject"
                                    onclick="rejectLeave('{{ $leave->id }}')"><i class="fas fa-times"></i></button>
                            @else
                            <span class="text-muted small">{{ $leave->approved_at ? $leave->approved_at->format('d M') : '—' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">
                        <i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-25"></i>No leave applications.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- APPLY LEAVE MODAL --}}
<div class="modal fade" id="applyLeaveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Apply / Enter Leave</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.leaves.apply') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Staff Member <span class="text-danger">*</span></label>
                        <select name="staff_id" class="form-select" required>
                            <option value="">Select Staff</option>
                            @foreach($allStaff as $s)
                                <option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->designation }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                            <select name="leave_type" class="form-select" required>
                                @foreach(['sick'=>'Sick Leave','casual'=>'Casual Leave','earned'=>'Earned Leave','maternity'=>'Maternity Leave','paternity'=>'Paternity Leave','other'=>'Other'] as $val => $lbl)
                                <option value="{{ $val }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Half Day?</label>
                            <select name="half_day" class="form-select">
                                <option value="">Full Day</option>
                                <option value="first-half">First Half</option>
                                <option value="second-half">Second Half</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">From Date <span class="text-danger">*</span></label>
                            <input type="date" name="from_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">To Date <span class="text-danger">*</span></label>
                            <input type="date" name="to_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="2" required placeholder="Reason for leave..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- REJECT MODAL --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Reject Leave</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf @method('POST')
                <div class="modal-body">
                    <label class="form-label">Rejection Reason</label>
                    <textarea name="reason" class="form-control" rows="2" required></textarea>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-danger btn-sm">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function rejectLeave(id) {
    document.getElementById('rejectForm').action = '{{ url("hr/leaves") }}/' + id + '/reject';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush
