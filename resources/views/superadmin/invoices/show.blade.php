@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Invoice Overview</h4>
            <div class="page-title-right">
                <a href="{{ route('superadmin.invoices.index') }}" class="btn btn-secondary">Back to List</a>
                <a href="{{ route('superadmin.invoices.download', $invoice->id) }}" class="btn btn-primary"><i class="mdi mdi-download me-1"></i> Download PDF</a>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger mt-3">{{ session('error') }}</div>
@endif

<div class="row mt-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="invoice-title">
                    <h4 class="float-end font-size-16">Invoice #{{ $invoice->invoice_number }}</h4>
                    <div class="mb-4">
                        <img src="{{ asset('assets/images/logo-dark.png') }}" alt="logo" height="20"/>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-6 text-sm-start mb-4">
                        <h5 class="font-size-15">Billed To:</h5>
                        <strong>{{ $invoice->school->name ?? 'N/A' }}</strong><br>
                        {{ $invoice->school->email ?? 'No email provided' }}<br>
                        {{ $invoice->school->address['street'] ?? 'No address' }}<br>
                        {{ $invoice->school->address['city'] ?? '' }} {{ $invoice->school->address['state'] ?? '' }}
                    </div>
                    <div class="col-sm-6 text-sm-end mb-4">
                        <h5 class="font-size-15">Invoice Date:</h5>
                        {{ $invoice->created_at->format('F d, Y') }}<br><br>
                        <h5 class="font-size-15">Order Status:</h5>
                        @if($invoice->status === 'paid')
                            <span class="badge bg-success">Paid</span>
                        @elseif($invoice->status === 'unpaid')
                            <span class="badge bg-warning text-dark">Unpaid</span>
                        @endif
                    </div>
                </div>
                
                <div class="py-2 mt-3">
                    <h3 class="font-size-15 fw-bold">Order Summary</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-nowrap">
                        <thead>
                            <tr>
                                <th style="width: 70px;">No.</th>
                                <th>Item</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>01</td>
                                <td>{{ $invoice->subscription->plan->name ?? 'Custom Plan Billing' }}</td>
                                <td class="text-end">₹{{ number_format($invoice->subtotal, 2) }}</td>
                            </tr>
                            
                            @if($invoice->discount_amount > 0)
                            <tr>
                                <td colspan="2" class="text-end">Discount ({{ $invoice->coupon->code ?? 'N/A' }})</td>
                                <td class="text-end text-success">-₹{{ number_format($invoice->discount_amount, 2) }}</td>
                            </tr>
                            @endif
                            
                            <tr>
                                <td colspan="2" class="text-end">GST Amount</td>
                                <td class="text-end">₹{{ number_format($invoice->gst_amount, 2) }}</td>
                            </tr>
                            <tr class="fw-bold fs-5">
                                <td colspan="2" class="border-0 text-end">Total</td>
                                <td class="border-0 text-end">₹{{ number_format($invoice->total, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="card-title mb-0">Payment Actions</h5>
            </div>
            <div class="card-body">
                @if($invoice->status === 'unpaid')
                    <div class="alert alert-warning border-0">
                        This invoice is currently <strong>UNPAID</strong>. Waiting for gateway hook or manual confirmation.
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Manual Payment Override</h6>
                    <form action="{{ route('superadmin.invoices.mark-paid', $invoice->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="transaction_id">Transaction/Reference ID</label>
                            <input type="text" class="form-control" name="transaction_id" id="transaction_id" placeholder="e.g. Bank Transfer Ref">
                        </div>
                        <button type="submit" class="btn btn-success w-100" onclick="return confirm('Are you sure you want to mark this as paid?')">
                            <i class="mdi mdi-check-circle-outline me-1"></i> Mark as Paid
                        </button>
                    </form>
                @else
                    <div class="text-center p-3">
                        <i class="mdi mdi-check-circle text-success" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">Paid Successfully</h4>
                        <p class="text-muted">Paid on: {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y, h:i A') : 'N/A' }}</p>
                        @if($invoice->transaction_id)
                        <p class="mb-0 border p-2 rounded bg-light">
                            <strong>Ref:</strong> {{ $invoice->transaction_id }}<br>
                            <strong>Gateway:</strong> {{ ucfirst($invoice->payment_gateway) }}
                        </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
