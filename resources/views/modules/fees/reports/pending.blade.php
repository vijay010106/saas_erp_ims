@extends('layouts.app')

@section('title', 'Pending Fees')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Pending Fees Report</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Pending Fees</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i> Print</button>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('fees.reports.pending') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId==$class->id?'selected':'' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Sections</option>
                    @if($classId)
                        @foreach($classes->find($classId)?->sections ?? [] as $sec)
                            <option value="{{ $sec->id }}" {{ $sectionId==$sec->id?'selected':'' }}>{{ $sec->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-auto">
                <div class="alert alert-danger mb-0 py-1 px-3 small">
                    Total Pending: <strong>₹{{ number_format($totalPending, 2) }}</strong>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Fee Type</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Discount</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allocations as $alloc)
                    @php $balance = $alloc->amount - $alloc->paid_amount - $alloc->discount_amount; @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ optional($alloc->student)->first_name }} {{ optional($alloc->student)->last_name }}</div>
                            <small class="text-muted">{{ optional($alloc->student)->admission_number }}</small>
                        </td>
                        <td>{{ optional($alloc->student?->schoolClass)->name }}</td>
                        <td>{{ optional($alloc->feeMaster?->feeType)->name }}</td>
                        <td>₹{{ number_format($alloc->amount, 2) }}</td>
                        <td class="text-success">₹{{ number_format($alloc->paid_amount, 2) }}</td>
                        <td class="text-info">₹{{ number_format($alloc->discount_amount, 2) }}</td>
                        <td class="fw-bold text-danger">₹{{ number_format($balance, 2) }}</td>
                        <td><span class="badge {{ $alloc->status==='partial'?'bg-warning text-dark':'bg-danger' }}">{{ ucfirst($alloc->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('fees.collections.index', ['search' => optional($alloc->student)->admission_number]) }}" class="btn btn-sm btn-primary">Collect</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">🎉 All fees collected! No pending fees.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
