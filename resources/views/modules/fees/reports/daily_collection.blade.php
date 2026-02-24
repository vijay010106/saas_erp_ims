@extends('layouts.app')

@section('title', 'Daily Collection Report')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Daily Collection Report</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Daily Collection</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print"><i class="fas fa-print me-1"></i> Print</button>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('fees.reports.daily') }}" class="d-flex align-items-end gap-2">
            <div>
                <label class="form-label small mb-1">Select Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
            </div>
            <button class="btn btn-primary btn-sm">View</button>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row mb-3">
    <div class="col-md-2">
        <div class="card bg-success text-white text-center p-3">
            <div class="fw-bold fs-4">₹{{ number_format($summary['total'], 2) }}</div>
            <small>Total Collected</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-primary text-white text-center p-3">
            <div class="fw-bold fs-4">₹{{ number_format($summary['cash'], 2) }}</div>
            <small>Cash</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-info text-white text-center p-3">
            <div class="fw-bold fs-4">₹{{ number_format($summary['cheque'], 2) }}</div>
            <small>Cheque</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-purple text-white text-center p-3" style="background:#6f42c1!important">
            <div class="fw-bold fs-4">₹{{ number_format($summary['online'], 2) }}</div>
            <small>Online/UPI</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-danger text-white text-center p-3">
            <div class="fw-bold fs-4">₹{{ number_format($summary['total_fine'], 2) }}</div>
            <small>Late Fines</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-dark text-center p-3">
            <div class="fw-bold fs-4">₹{{ number_format($summary['total_gst'], 2) }}</div>
            <small>GST Collected</small>
        </div>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="student-thread">
                    <tr>
                        <th>Receipt No.</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Fee Type</th>
                        <th>Amount</th>
                        <th>Fine</th>
                        <th>GST</th>
                        <th>Mode</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                    <tr>
                        <td class="fw-bold text-primary">{{ $pay->receipt_number }}</td>
                        <td>
                            <div>{{ optional($pay->feeAllocation?->student)->first_name }} {{ optional($pay->feeAllocation?->student)->last_name }}</div>
                            <small class="text-muted">{{ optional($pay->feeAllocation?->student)->admission_number }}</small>
                        </td>
                        <td>{{ optional($pay->feeAllocation?->student?->schoolClass)->name }}</td>
                        <td>{{ optional($pay->feeAllocation?->feeMaster?->feeType)->name }}</td>
                        <td class="fw-bold text-success">₹{{ number_format($pay->amount, 2) }}</td>
                        <td class="text-danger">{{ $pay->fine_amount > 0 ? '₹'.number_format($pay->fine_amount,2) : '—' }}</td>
                        <td class="text-warning">{{ $pay->gst_amount > 0 ? '₹'.number_format($pay->gst_amount,2) : '—' }}</td>
                        <td><span class="badge bg-secondary">{{ strtoupper(str_replace('_',' ',$pay->payment_mode)) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('fees.collections.receipt', $pay->id) }}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="fas fa-file-alt"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No collections on {{ \Carbon\Carbon::parse($date)->format('d M Y') }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
