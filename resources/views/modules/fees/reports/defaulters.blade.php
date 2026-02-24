@extends('layouts.app')

@section('title', 'Fee Defaulters List')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Fee Defaulters List</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Defaulters</li>
            </ul>
        </div>
        <div class="col-auto"><button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print"><i class="fas fa-print"></i> Print</button></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('fees.reports.defaulters') }}" class="row g-2 align-items-end">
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
                <label class="form-label small mb-1">Overdue more than</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="min_days" class="form-control" value="{{ $minDays }}" min="1">
                    <span class="input-group-text">days</span>
                    <button class="btn btn-primary" type="submit">Filter</button>
                </div>
            </div>
            <div class="col-md-auto">
                <span class="badge bg-danger fs-6 px-3 py-2">{{ $allocations->count() }} defaulters</span>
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
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th class="text-end no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allocations as $alloc)
                    @php
                        $balance   = $alloc->amount - $alloc->paid_amount - $alloc->discount_amount;
                        $daysLate  = $alloc->feeMaster?->due_date ? max(0, now()->diffInDays($alloc->feeMaster->due_date, false) * -1) : 0;
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ optional($alloc->student)->first_name }} {{ optional($alloc->student)->last_name }}</div>
                            <small class="text-muted">{{ optional($alloc->student)->admission_number }}</small>
                        </td>
                        <td>{{ optional($alloc->student?->schoolClass)->name }}</td>
                        <td>{{ optional($alloc->feeMaster?->feeType)->name }}</td>
                        <td>{{ optional($alloc->feeMaster?->due_date)?->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge bg-danger">{{ $daysLate }} days</span></td>
                        <td>₹{{ number_format($alloc->amount, 2) }}</td>
                        <td class="text-success">₹{{ number_format($alloc->paid_amount, 2) }}</td>
                        <td class="fw-bold text-danger">₹{{ number_format($balance, 2) }}</td>
                        <td class="text-end no-print">
                            <a href="{{ route('fees.collections.index', ['search' => optional($alloc->student)->admission_number]) }}" class="btn btn-sm btn-danger">Collect Now</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">🎉 No defaulters found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
