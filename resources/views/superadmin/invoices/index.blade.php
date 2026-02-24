@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Invoice Management</h4>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="card mt-3">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-8">
                <form action="{{ route('superadmin.invoices.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search by Invoice # or School Name..." value="{{ request('search') }}">
                    <select name="status" class="form-select w-auto">
                        <option value="">All Statuses</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="mdi mdi-filter"></i> Filter</button>
                    <a href="{{ route('superadmin.invoices.index') }}" class="btn btn-light"><i class="mdi mdi-refresh"></i></a>
                </form>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table align-middle table-nowrap table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>School</th>
                        <th>Plan</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ $invoice->school->name ?? 'N/A' }}</td>
                            <td>{{ $invoice->subscription->plan->name ?? 'Custom Billing' }}</td>
                            <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                            <td>₹{{ number_format($invoice->total, 2) }}</td>
                            <td>
                                @if($invoice->status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($invoice->status === 'unpaid')
                                    <span class="badge bg-warning">Unpaid</span>
                                @elseif($invoice->status === 'refunded')
                                    <span class="badge bg-info">Refunded</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                                
                                @if($invoice->payment_gateway)
                                <br><small class="text-muted">{{ ucfirst($invoice->payment_gateway) }}</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('superadmin.invoices.show', $invoice->id) }}" class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye"></i> View</a>
                                <a href="{{ route('superadmin.invoices.download', $invoice->id) }}" class="btn btn-sm btn-soft-secondary"><i class="mdi mdi-download"></i> PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
