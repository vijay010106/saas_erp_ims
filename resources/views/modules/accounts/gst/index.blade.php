@extends('layouts.app')
@section('title', 'GST Report')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-percent text-secondary me-2"></i>GST Report</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">GST Report</li>
                </ol></nav>
            </div>
        </div>

        @include('layouts.partials._alerts')

        {{-- Date Filter --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">From Date</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">To Date</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Generate</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Widgets --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Output Tax (GST Collected)</p>
                        <h3 class="fw-bold mb-0">₹{{ number_format($gstData['output_tax']['total'], 2) }}</h3>
                        <small class="opacity-75">GSTR-1 — Tax on Income</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Input Tax Credit (ITC)</p>
                        <h3 class="fw-bold mb-0">₹{{ number_format($gstData['input_tax']['total'], 2) }}</h3>
                        <small class="opacity-75">GSTR-2 — GST Paid on Expenses</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @if($gstData['net_gst_payable'] > 0)
                <div class="card border-0 shadow-sm bg-danger text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Net GST Payable</p>
                        <h3 class="fw-bold mb-0">₹{{ number_format($gstData['net_gst_payable'], 2) }}</h3>
                        <small class="opacity-75">Output - Input Tax Credit</small>
                    </div>
                </div>
                @else
                <div class="card border-0 shadow-sm bg-warning text-dark">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Net GST Refundable</p>
                        <h3 class="fw-bold mb-0">₹{{ number_format($gstData['net_gst_refundable'], 2) }}</h3>
                        <small class="opacity-75">ITC exceeds output tax</small>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- GSTR-1 --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-file-invoice me-2"></i>GSTR-1 — Output Tax (Income with GST)</h6>
                <small class="opacity-75">Period: {{ $gstData['period']['from'] }} to {{ $gstData['period']['to'] }}</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Account Head</th>
                                <th class="text-end">Transactions</th>
                                <th class="text-end">Taxable Amount</th>
                                <th class="text-end">GST Rate (%)</th>
                                <th class="text-end">GST Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gstr1['rows'] as $row)
                            <tr>
                                <td class="fw-medium">{{ $row->accountHead?->name ?? '—' }}</td>
                                <td class="text-end">{{ $row->txn_count }}</td>
                                <td class="text-end">₹{{ number_format($row->taxable_amount, 2) }}</td>
                                <td class="text-end">{{ number_format($row->gst_rate, 2) }}%</td>
                                <td class="text-end fw-bold text-success">₹{{ number_format($row->gst_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No GST income records for this period.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-success fw-bold">
                            <tr>
                                <td>Total</td>
                                <td class="text-end">{{ $gstr1['rows']->sum('txn_count') }}</td>
                                <td class="text-end">₹{{ number_format($gstr1['total_taxable'], 2) }}</td>
                                <td></td>
                                <td class="text-end">₹{{ number_format($gstr1['total_gst'], 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- GSTR-2 --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-file-import me-2"></i>GSTR-2 — Input Tax Credit (ITC Eligible Expenses)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Account Head</th>
                                <th class="text-end">Transactions</th>
                                <th class="text-end">Taxable Amount</th>
                                <th class="text-end">GST Rate (%)</th>
                                <th class="text-end">ITC Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gstr2['rows'] as $row)
                            <tr>
                                <td class="fw-medium">{{ $row->accountHead?->name ?? '—' }}</td>
                                <td class="text-end">{{ $row->txn_count }}</td>
                                <td class="text-end">₹{{ number_format($row->taxable_amount, 2) }}</td>
                                <td class="text-end">{{ number_format($row->gst_rate, 2) }}%</td>
                                <td class="text-end fw-bold text-info">₹{{ number_format($row->gst_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No ITC-eligible expenses for this period.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-info fw-bold">
                            <tr>
                                <td>Total</td>
                                <td class="text-end">{{ $gstr2['rows']->sum('txn_count') }}</td>
                                <td class="text-end">₹{{ number_format($gstr2['total_taxable'], 2) }}</td>
                                <td></td>
                                <td class="text-end">₹{{ number_format($gstr2['total_itc'], 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Net Summary Box --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">GST Reconciliation Summary</h6>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <tr><td>Output Tax (GSTR-1)</td><td class="text-end fw-bold text-success">₹{{ number_format($gstData['output_tax']['total'], 2) }}</td></tr>
                                <tr><td>Input Tax Credit (GSTR-2)</td><td class="text-end fw-bold text-info">(₹{{ number_format($gstData['input_tax']['total'], 2) }})</td></tr>
                                <tr class="table-{{ $gstData['net_gst_payable'] > 0 ? 'danger' : 'success' }}">
                                    <td class="fw-bold">Net GST {{ $gstData['net_gst_payable'] > 0 ? 'Payable' : 'Refundable' }}</td>
                                    <td class="text-end fw-bold">
                                        ₹{{ number_format($gstData['net_gst_payable'] > 0 ? $gstData['net_gst_payable'] : $gstData['net_gst_refundable'], 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
