@extends('layouts.app')

@section('title', 'Fee Management')

@push('styles')
<style>
.fee-badge { font-size: 0.78rem; padding: 4px 10px; }
.stat-block { border-radius: 10px; padding: 15px; text-align: center; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Fee Structure</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Fee Management</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('fees.types.index') }}"        class="btn btn-outline-secondary btn-sm">⚙️ Fee Types</a>
            <a href="{{ route('fees.scholarships.index') }}" class="btn btn-outline-info btn-sm">🎓 Scholarships</a>
            <a href="{{ route('fees.allocations.create') }}" class="btn btn-outline-success btn-sm">📋 Assign Fees</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFeeModal"><i class="fas fa-plus me-1"></i> New Fee</button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- Reports Quick Links --}}
<div class="row mb-3">
    <div class="col-md-4">
        <a href="{{ route('fees.collections.index') }}" class="card text-decoration-none" style="border-left:4px solid #3D5EE1;">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="fs-2">💳</div>
                <div><div class="fw-bold">Fee Collection</div><small class="text-muted">Collect payments, issue receipts</small></div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('fees.reports.pending') }}" class="card text-decoration-none" style="border-left:4px solid #dc3545;">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="fs-2">⏳</div>
                <div><div class="fw-bold">Pending Fees</div><small class="text-muted">Outstanding balances by class</small></div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('fees.reports.defaulters') }}" class="card text-decoration-none" style="border-left:4px solid #fd7e14;">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="fs-2">⚠️</div>
                <div><div class="fw-bold">Defaulters List</div><small class="text-muted">Overdue fee payers</small></div>
            </div>
        </a>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Fee Group</th>
                        <th>Fee Type</th>
                        <th>Academic Year</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Fine Type</th>
                        <th>Fine Amount</th>
                        <th>Grace (Days)</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feeMasters as $fee)
                    <tr>
                        <td>{{ optional($fee->feeGroup)->name }}</td>
                        <td>
                            {{ optional($fee->feeType)->name }}
                            @if(optional($fee->feeType)->is_gst_applicable)
                                <span class="badge bg-info ms-1 fee-badge">GST {{ $fee->feeType->gst_percentage }}%</span>
                            @endif
                        </td>
                        <td>{{ optional($fee->academicYear)->name }}</td>
                        <td class="fw-bold">₹{{ number_format($fee->amount, 2) }}</td>
                        <td>{{ $fee->due_date ? $fee->due_date->format('d M Y') : '—' }}</td>
                        <td>
                            @if($fee->fine_type === 'none')
                                <span class="badge bg-secondary">No Fine</span>
                            @elseif($fee->fine_type === 'fixed')
                                <span class="badge bg-danger">Fixed</span>
                            @else
                                <span class="badge bg-warning text-dark">%</span>
                            @endif
                        </td>
                        <td>{{ $fee->fine_type !== 'none' ? '₹'.$fee->fine_amount : '—' }}</td>
                        <td>{{ $fee->fine_grace_period ?? 0 }} days</td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <button class="btn btn-sm bg-success-light" data-bs-toggle="modal" data-bs-target="#editFeeModal{{ $fee->id }}"><i class="feather-edit"></i></button>
                                <form action="{{ route('fees.structures.destroy', $fee->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm bg-danger-light" onclick="return confirm('Delete this fee structure?')"><i class="feather-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editFeeModal{{ $fee->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Edit Fee</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <form action="{{ route('fees.structures.update', $fee->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label">Amount (₹)</label>
                                            <input type="number" name="amount" class="form-control" value="{{ $fee->amount }}" step="0.01" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Due Date</label>
                                            <input type="date" name="due_date" class="form-control" value="{{ $fee->due_date?->format('Y-m-d') }}">
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col">
                                                <label class="form-label">Fine Type</label>
                                                <select name="fine_type" class="form-select" required>
                                                    <option value="none" {{ $fee->fine_type==='none'?'selected':'' }}>No Fine</option>
                                                    <option value="fixed" {{ $fee->fine_type==='fixed'?'selected':'' }}>Fixed Amount</option>
                                                    <option value="percentage" {{ $fee->fine_type==='percentage'?'selected':'' }}>Percentage</option>
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Fine Amount</label>
                                                <input type="number" name="fine_amount" class="form-control" value="{{ $fee->fine_amount }}" step="0.01">
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Grace (Days)</label>
                                                <input type="number" name="fine_grace_period" class="form-control" value="{{ $fee->fine_grace_period }}" min="0">
                                            </div>
                                        </div>
                                        <div class="text-end"><button class="btn btn-primary">Update</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No fee structures yet. Click "New Fee" to add one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Fee Modal --}}
<div class="modal fade" id="addFeeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white"><h5 class="modal-title">Create Fee Structure</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form action="{{ route('fees.structures.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Fee Group <span class="text-danger">*</span></label>
                            <select name="fee_group_id" class="form-select" required>
                                <option value="">Select Group</option>
                                @foreach($feeGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fee Type <span class="text-danger">*</span></label>
                            <select name="fee_type_id" class="form-select" required>
                                <option value="">Select Type</option>
                                @foreach($feeTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}{{ $type->is_gst_applicable ? ' (GST '.$type->gst_percentage.'%)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ $year->is_active?'selected':'' }}>{{ $year->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fine Type</label>
                            <select name="fine_type" class="form-select" required>
                                <option value="none">No Fine</option>
                                <option value="fixed">Fixed Amount</option>
                                <option value="percentage">Percentage of Fee</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fine Amount</label>
                            <input type="number" name="fine_amount" class="form-control" value="0" step="0.01">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grace Period (Days)</label>
                            <input type="number" name="fine_grace_period" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="text-end mt-3"><button class="btn btn-primary px-4">Create Fee Structure</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
