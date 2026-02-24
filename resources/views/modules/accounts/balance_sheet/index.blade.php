@extends('layouts.app')
@section('title', 'Balance Sheet')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-clipboard-list text-dark me-2"></i>Balance Sheet / P&amp;L Statement</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Balance Sheet</li>
                </ol></nav>
            </div>
        </div>

        @include('layouts.partials._alerts')

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Academic Year</label>
                        <select name="academic_year_id" class="form-select form-select-sm">
                            <option value="">Custom Date</option>
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ $yearId == $ay->id ? 'selected' : '' }}>
                                {{ $ay->name ?? $ay->year }}{{ $ay->is_active ? ' (Current)' : '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">From</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">To</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm"><i class="fas fa-sync me-1"></i>Generate</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- P&L Header --}}
        <div class="alert {{ $balanceSheet['is_profit'] ? 'alert-success' : 'alert-danger' }} d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-{{ $balanceSheet['is_profit'] ? 'arrow-up' : 'arrow-down' }} me-2"></i>
                    {{ $balanceSheet['is_profit'] ? 'Net Profit' : 'Net Loss' }}:
                    ₹{{ number_format($balanceSheet['is_profit'] ? $balanceSheet['net_profit'] : $balanceSheet['net_loss'], 2) }}
                </h5>
                <small>Period: {{ $balanceSheet['period']['from'] }} to {{ $balanceSheet['period']['to'] }}</small>
            </div>
            <div class="text-end">
                <div class="small">Total Income: <strong>₹{{ number_format($balanceSheet['income']['total'], 2) }}</strong></div>
                <div class="small">Total Expenses: <strong>₹{{ number_format($balanceSheet['expenses']['total'], 2) }}</strong></div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Income Side --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold"><i class="fas fa-arrow-up me-2"></i>Income</h6>
                        <span class="fw-bold fs-5">₹{{ number_format($balanceSheet['income']['total'], 2) }}</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Account Head</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">GST</th>
                                    <th class="text-end">Share%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($balanceSheet['income']['rows'] as $row)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ $row['head'] }}</span>
                                        <small class="text-muted d-block">[{{ $row['code'] }}]</small>
                                    </td>
                                    <td class="text-end fw-bold text-success">₹{{ number_format($row['amount'], 2) }}</td>
                                    <td class="text-end text-muted small">₹{{ number_format($row['gst'], 2) }}</td>
                                    <td class="text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            <div class="progress" style="width:50px;height:6px">
                                                <div class="progress-bar bg-success" style="width:{{ $row['percentage'] }}%"></div>
                                            </div>
                                            <small>{{ $row['percentage'] }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No income recorded for this period.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-success fw-bold">
                                <tr>
                                    <td>Total Income</td>
                                    <td class="text-end">₹{{ number_format($balanceSheet['income']['total'], 2) }}</td>
                                    <td class="text-end">₹{{ number_format($balanceSheet['income']['total_gst'], 2) }}</td>
                                    <td class="text-end">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Expense Side --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold"><i class="fas fa-arrow-down me-2"></i>Expenses</h6>
                        <span class="fw-bold fs-5">₹{{ number_format($balanceSheet['expenses']['total'], 2) }}</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Account Head</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">GST</th>
                                    <th class="text-end">Share%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($balanceSheet['expenses']['rows'] as $row)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ $row['head'] }}</span>
                                        <small class="text-muted d-block">[{{ $row['code'] }}]</small>
                                    </td>
                                    <td class="text-end fw-bold text-danger">₹{{ number_format($row['amount'], 2) }}</td>
                                    <td class="text-end text-muted small">₹{{ number_format($row['gst'], 2) }}</td>
                                    <td class="text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            <div class="progress" style="width:50px;height:6px">
                                                <div class="progress-bar bg-danger" style="width:{{ $row['percentage'] }}%"></div>
                                            </div>
                                            <small>{{ $row['percentage'] }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No expenses recorded for this period.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-danger fw-bold">
                                <tr>
                                    <td>Total Expenses</td>
                                    <td class="text-end">₹{{ number_format($balanceSheet['expenses']['total'], 2) }}</td>
                                    <td class="text-end">₹{{ number_format($balanceSheet['expenses']['total_gst'], 2) }}</td>
                                    <td class="text-end">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Net Result Row --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="h6 fw-bold">Summary</div>
                        <p class="text-muted small mb-0">Period: {{ $balanceSheet['period']['from'] }} — {{ $balanceSheet['period']['to'] }}</p>
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex gap-4 justify-content-end flex-wrap">
                            <div class="text-center">
                                <div class="small text-muted">Total Income</div>
                                <div class="fw-bold text-success fs-5">₹{{ number_format($balanceSheet['income']['total'], 2) }}</div>
                            </div>
                            <div class="text-center align-self-center">
                                <i class="fas fa-minus fa-lg text-muted"></i>
                            </div>
                            <div class="text-center">
                                <div class="small text-muted">Total Expenses</div>
                                <div class="fw-bold text-danger fs-5">₹{{ number_format($balanceSheet['expenses']['total'], 2) }}</div>
                            </div>
                            <div class="text-center align-self-center">
                                <i class="fas fa-equals fa-lg text-muted"></i>
                            </div>
                            <div class="text-center">
                                <div class="small text-muted">{{ $balanceSheet['is_profit'] ? 'Net Profit' : 'Net Loss' }}</div>
                                <div class="fw-bold fs-4 text-{{ $balanceSheet['is_profit'] ? 'success' : 'danger' }}">
                                    ₹{{ number_format($balanceSheet['is_profit'] ? $balanceSheet['net_profit'] : $balanceSheet['net_loss'], 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
