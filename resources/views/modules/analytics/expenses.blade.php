@extends('layouts.app')
@section('title', 'Expense Report')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">💳 Expense Report</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('analytics.index') }}">Analytics</a></li>
                <li class="breadcrumb-item active">Expenses</li>
            </ul>
        </div>
        <div class="col-auto"><a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a></div>
    </div>
</div>

@if(!$expenseTableExists)
<div class="alert alert-info d-flex gap-3">
    <i class="fas fa-info-circle fa-2x text-info mt-1"></i>
    <div>
        <strong>Expense Tracking Not Yet Configured</strong><br>
        <span class="text-muted">The expense records table isn't set up yet. Showing <strong>Income vs Expense</strong> estimate based on fee collections. You can add expense tracking later.</span>
    </div>
</div>
@endif

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="year" class="form-select form-select-sm" style="width:auto">
                @foreach(range(date('Y'), date('Y')-3) as $y)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
            <select name="month" class="form-select form-select-sm" style="width:auto">
                <option value="">All Months</option>
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ \Carbon\Carbon::create(null,$m)->format('F') }}</option>
                @endforeach
            </select>
            @if($expenseTableExists)
            <select name="category" class="form-select form-select-sm" style="width:auto">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $category==$cat?'selected':'' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @endif
            <button type="submit" class="btn btn-primary btn-sm">🔍 Apply</button>
            <a href="{{ route('analytics.expenses') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </form>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Expense',   '₹'.number_format($stats['total_expense']),  '#dc3545','fas fa-shopping-cart'],
        ['This Month',      '₹'.number_format($stats['this_month']),     '#fd7e14','fas fa-calendar-day'],
        ['Monthly Average', '₹'.number_format($stats['avg_monthly']),   '#3D5EE1','fas fa-chart-line'],
        ['Top Category',    $stats['top_category'],                      '#6f42c1','fas fa-tags'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-left:4px solid {{ $clr }} !important;border-radius:12px">
            <i class="{{ $ico }}" style="color:{{ $clr }};font-size:1.2rem"></i>
            <div class="fs-{{ strlen($val)>10?'5':'3' }} fw-bold mt-1">{{ $val }}</div>
            <div class="text-muted small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- INCOME vs EXPENSE CHART --}}
<div class="card shadow-sm mb-3">
    <div class="card-header fw-semibold">📊 Fee Income vs Expenses — {{ $year }}</div>
    <div class="card-body">
        @php
            $maxIE = collect($feeIncome)->max(fn($d) => max($d['income'], $d['expense'])) ?: 1;
        @endphp
        <div class="d-flex align-items-flex-end justify-content-between" style="height:120px;gap:3px">
            @foreach($feeIncome as $d)
            @php
                $ih = max(2, round(($d['income']/$maxIE)*110));
                $eh = max(2, round(($d['expense']/$maxIE)*110));
            @endphp
            <div class="d-flex flex-column align-items-center justify-content-end" style="flex:1;height:100%;gap:1px">
                <div class="d-flex align-items-flex-end gap-px" style="height:90%;align-items:flex-end;gap:1px">
                    <div style="height:{{ $ih }}px;background:linear-gradient(180deg,#28a745,#43c464);border-radius:3px 3px 0 0;width:45%;min-height:2px" title="{{ $d['month'] }} Income: ₹{{ number_format($d['income']) }}"></div>
                    <div style="height:{{ $eh }}px;background:linear-gradient(180deg,#dc3545,#e56073);border-radius:3px 3px 0 0;width:45%;min-height:2px" title="{{ $d['month'] }} Expense: ₹{{ number_format($d['expense']) }}"></div>
                </div>
                <div style="font-size:.6rem;color:#777">{{ $d['month'] }}</div>
            </div>
            @endforeach
        </div>
        <div class="d-flex gap-4 mt-2 small">
            <span><span style="display:inline-block;width:12px;height:8px;border-radius:2px;background:#28a745;margin-right:4px"></span>Income (Fee)</span>
            <span><span style="display:inline-block;width:12px;height:8px;border-radius:2px;background:#dc3545;margin-right:4px"></span>Expense</span>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- CATEGORY BREAKDOWN --}}
    @if($expenseTableExists && $categoryBreak->count())
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">📂 Expense by Category</div>
            <div class="card-body">
                @php
                    $catTotal = $categoryBreak->sum('total') ?: 1;
                    $catColors = ['#3D5EE1','#28a745','#fd7e14','#dc3545','#6f42c1','#20c997','#ffc107'];
                @endphp
                @foreach($categoryBreak as $i => $cat)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ $cat->category }}</span>
                        <span>₹{{ number_format($cat->total) }} ({{ round(($cat->total/$catTotal)*100,1) }}%)</span>
                    </div>
                    <div style="height:10px;border-radius:5px;background:#e9ecef">
                        <div style="width:{{ round(($cat->total/$catTotal)*100,1) }}%;height:100%;border-radius:5px;background:{{ $catColors[$i%7] }}"></div>
                    </div>
                    <div class="text-muted" style="font-size:.68rem">{{ $cat->count }} transactions</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- EXPENSE TABLE --}}
    <div class="{{ $expenseTableExists && $categoryBreak->count() ? 'col-md-7' : 'col-12' }}">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">🧾 Expense Transactions</div>
            @if($expenseTableExists && $expenses->count())
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.82rem">
                    <thead style="background:#f8f9ff">
                        <tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $exp)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}</td>
                            <td><span class="badge bg-light text-dark border" style="font-size:.7rem">{{ $exp->category }}</span></td>
                            <td class="text-muted">{{ Str::limit($exp->description ?? '—', 50) }}</td>
                            <td class="fw-bold text-danger">₹{{ number_format($exp->amount) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-center py-5">
                <div style="font-size:3rem;margin-bottom:12px">📋</div>
                <div class="fw-semibold text-muted">No expense records for this period</div>
                @if(!$expenseTableExists)
                <div class="text-muted small mt-2">Expense tracking module can be enabled from School Settings</div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
