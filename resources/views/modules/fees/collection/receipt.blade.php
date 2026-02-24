@extends('layouts.app')

@section('title', 'Payment Receipt')

@push('styles')
<style>
@media print { .no-print { display: none !important; } body { background: white; } }
.receipt-box { max-width: 680px; margin: 0 auto; border: 2px solid #3D5EE1; border-radius: 12px; overflow: hidden; }
.receipt-header { background: linear-gradient(135deg, #3D5EE1, #6f42c1); color: white; padding: 20px; text-align: center; }
.receipt-body { padding: 20px; }
.receipt-row td:first-child { font-weight: 600; color: #555; width: 45%; }
.receipt-footer { background: #f8f9fa; padding: 12px 20px; text-align: center; border-top: 1px dashed #ccc; }
</style>
@endpush

@section('content')
<div class="no-print d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('fees.collections.index') }}" class="btn btn-secondary btn-sm">← Back to Collection</a>
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print me-1"></i> Print Receipt</button>
</div>

<div class="receipt-box shadow">
    <div class="receipt-header">
        <h4 class="mb-0 fw-bold">PAYMENT RECEIPT</h4>
        <p class="mb-0 opacity-75">Fee Collection Acknowledgement</p>
    </div>
    <div class="receipt-body">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <div class="fw-bold text-muted small">RECEIPT NO.</div>
                <div class="fw-bold fs-5 text-primary">{{ $payment->receipt_number }}</div>
            </div>
            <div class="text-end">
                <div class="fw-bold text-muted small">DATE</div>
                <div class="fw-bold">{{ $payment->payment_date->format('d M Y') }}</div>
            </div>
        </div>

        <table class="table table-sm receipt-row">
            <tr><td>Student Name</td><td>{{ optional($payment->feeAllocation?->student)->first_name }} {{ optional($payment->feeAllocation?->student)->last_name }}</td></tr>
            <tr><td>Admission No.</td><td>{{ optional($payment->feeAllocation?->student)->admission_number }}</td></tr>
            <tr><td>Class / Section</td><td>{{ optional($payment->feeAllocation?->student?->schoolClass)->name }}</td></tr>
            <tr><td>Fee Type</td><td>{{ optional($payment->feeAllocation?->feeMaster?->feeType)->name }}</td></tr>
            <tr><td>Payment Mode</td><td class="text-uppercase">{{ str_replace('_', ' ', $payment->payment_mode) }}</td></tr>
            @if($payment->cheque_number)
            <tr><td>Cheque No.</td><td>{{ $payment->cheque_number }} ({{ $payment->bank_name }})</td></tr>
            @endif
            @if($payment->transaction_reference)
            <tr><td>Transaction Ref.</td><td>{{ $payment->transaction_reference }}</td></tr>
            @endif
        </table>

        <hr class="border-dashed">

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <table class="table table-sm table-borderless receipt-row">
                    <tr><td>Fee Amount</td><td>₹{{ number_format($payment->amount, 2) }}</td></tr>
                    @if($payment->fine_amount > 0)
                    <tr><td>Late Fine</td><td class="text-danger">₹{{ number_format($payment->fine_amount, 2) }}</td></tr>
                    @endif
                    @if($payment->gst_amount > 0)
                    <tr><td>GST</td><td>₹{{ number_format($payment->gst_amount, 2) }}</td></tr>
                    @endif
                </table>
            </div>
            <div class="text-end">
                <div class="text-muted small">TOTAL PAID</div>
                <div class="fw-bold fs-3 text-success">₹{{ number_format($payment->amount + $payment->fine_amount + $payment->gst_amount, 2) }}</div>
            </div>
        </div>

        @if($payment->note)
        <div class="alert alert-light small">Note: {{ $payment->note }}</div>
        @endif
    </div>
    <div class="receipt-footer">
        <small class="text-muted">This is a computer-generated receipt and is valid without a physical signature.</small>
    </div>
</div>
@endsection
