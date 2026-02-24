@extends('layouts.app')
@section('title', 'Staff Management')

@push('styles')
<style>
.staff-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
.dept-badge { font-size: .7rem; padding: 2px 8px; border-radius: 20px; background: #e8eeff; color: #3D5EE1; }
.stat-box { border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; gap: 12px; }
.stat-icon { width: 44px; height: 44px; border-radius: 10px; background: rgba(255,255,255,.25); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">HR — Staff Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Staff</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2 flex-wrap">
            <a href="{{ route('hr.salary.components') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-coins me-1"></i> Salary Components</a>
            <a href="{{ route('hr.payroll') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-money-check-alt me-1"></i> Payroll</a>
            <a href="{{ route('hr.leaves') }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-calendar-alt me-1"></i> Leave Approval</a>
            <a href="{{ route('hr.attendance') }}" class="btn btn-outline-success btn-sm"><i class="fas fa-clock me-1"></i> Attendance</a>
            <a href="{{ route('hr.performance') }}" class="btn btn-outline-danger btn-sm"><i class="fas fa-star me-1"></i> Performance</a>
            <a href="{{ route('hr.staff.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Add Staff</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-box text-white" style="background: linear-gradient(135deg,#3D5EE1,#5e7df8)">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stats['total'] }}</div><div class="small">Total Staff</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box text-white" style="background: linear-gradient(135deg,#28a745,#4fd679)">
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stats['active'] }}</div><div class="small">Active</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box text-white" style="background: linear-gradient(135deg,#17a2b8,#5ec5d6)">
            <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stats['teaching'] }}</div><div class="small">Teaching</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box text-white" style="background: linear-gradient(135deg,#fd7e14,#ffaa5b)">
            <div class="stat-icon"><i class="fas fa-cogs"></i></div>
            <div><div class="fs-4 fw-bold">{{ $stats['non_teaching'] }}</div><div class="small">Non-Teaching</div></div>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="department" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department')==$dept?'selected':'' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
                    <option value="resigned" {{ request('status')=='resigned'?'selected':'' }}>Resigned</option>
                    <option value="terminated" {{ request('status')=='terminated'?'selected':'' }}>Terminated</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, ID, designation..." value="{{ request('search') }}" onchange="this.form.submit()">
            </div>
            @if(request()->hasAny(['department','status','search']))
            <div class="col-md-2"><a href="{{ route('hr.staff.index') }}" class="btn btn-outline-secondary btn-sm">Clear ✕</a></div>
            @endif
        </form>
    </div>
</div>

{{-- STAFF TABLE --}}
<div class="card">
    <div class="card-header fw-semibold">👥 Staff Directory
        <span class="badge bg-primary ms-2">{{ $staff->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0" id="staffTable">
                <thead class="student-thread">
                    <tr>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Joining Date</th>
                        <th>Basic Salary</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $s)
                    <tr>
                        <td class="small text-muted fw-bold">{{ $s->employee_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $s->photo ? asset('storage/'.$s->photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="staff-avatar">
                                <div>
                                    <div class="fw-semibold">{{ $s->full_name }}</div>
                                    <div class="small text-muted">{{ $s->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $s->designation }}</td>
                        <td><span class="dept-badge">{{ $s->department }}</span></td>
                        <td class="small">{{ $s->phone ?? '—' }}</td>
                        <td class="small">{{ $s->joining_date->format('d M Y') }}</td>
                        <td class="fw-semibold">₹{{ number_format($s->basic_salary, 0) }}</td>
                        <td>
                            @php
                                $statusMap = ['active'=>'bg-success','inactive'=>'bg-secondary','resigned'=>'bg-warning text-dark','terminated'=>'bg-danger'];
                            @endphp
                            <span class="badge {{ $statusMap[$s->status] ?? 'bg-secondary' }}">{{ ucfirst($s->status) }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('hr.staff.show', $s->id) }}" class="btn btn-xs btn-sm bg-info-light" title="View"><i class="feather-eye"></i></a>
                                <a href="{{ route('hr.staff.edit', $s->id) }}" class="btn btn-xs btn-sm bg-success-light" title="Edit"><i class="feather-edit"></i></a>
                                <a href="{{ route('hr.salary.structure', $s->id) }}" class="btn btn-xs btn-sm bg-warning-light" title="Salary Structure"><i class="fas fa-coins"></i></a>
                                <form action="{{ route('hr.staff.destroy', $s->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete staff?')"><i class="feather-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>
                        No staff found. <a href="{{ route('hr.staff.create') }}">Add your first staff member →</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
