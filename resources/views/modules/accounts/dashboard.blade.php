@extends('layouts.app')

@section('title', 'Accounts Management')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-calculator text-primary me-2"></i>Accounts Dashboard</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Accounts</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('accounts.income.index') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Add Income
                </a>
                <a href="{{ route('accounts.expense.index') }}" class="btn btn-danger btn-sm">
                    <i class="fas fa-minus me-1"></i>Add Expense
                </a>
            </div>
        </div>

        @include('layouts.partials._alerts')

        {{-- ─── Today's Widgets ─────────────────────────────────────────────────── --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #28a745 !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Today Income</p>
                                <h5 class="fw-bold text-success mb-0">₹{{ number_format($todayIncome, 2) }}</h5>
                            </div>
                            <div class="bg-success bg-opacity-10 rounded p-2">
                                <i class="fas fa-arrow-up text-success fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #dc3545 !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Today Expense</p>
                                <h5 class="fw-bold text-danger mb-0">₹{{ number_format($todayExpense, 2) }}</h5>
                            </div>
                            <div class="bg-danger bg-opacity-10 rounded p-2">
                                <i class="fas fa-arrow-down text-danger fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #0d6efd !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Month Income</p>
                                <h5 class="fw-bold text-primary mb-0">₹{{ number_format($monthIncome, 2) }}</h5>
                            </div>
                            <div class="bg-primary bg-opacity-10 rounded p-2">
                                <i class="fas fa-wallet text-primary fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #fd7e14 !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Month Expense</p>
                                <h5 class="fw-bold text-warning mb-0">₹{{ number_format($monthExpense, 2) }}</h5>
                            </div>
                            <div class="bg-warning bg-opacity-10 rounded p-2">
                                <i class="fas fa-receipt text-warning fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #20c997 !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Year Income</p>
                                <h5 class="fw-bold text-success mb-0">₹{{ number_format($yearIncome, 2) }}</h5>
                            </div>
                            <div class="bg-success bg-opacity-10 rounded p-2">
                                <i class="fas fa-chart-bar text-success fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #6f42c1 !important">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">Net Balance</p>
                                @php $net = $yearIncome - $yearExpense; @endphp
                                <h5 class="fw-bold {{ $net >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                                    ₹{{ number_format(abs($net), 2) }}
                                    <small class="fs-6">{{ $net >= 0 ? '▲' : '▼' }}</small>
                                </h5>
                            </div>
                            <div class="bg-purple bg-opacity-10 rounded p-2" style="background:rgba(111,66,193,.1)">
                                <i class="fas fa-balance-scale" style="color:#6f42c1;font-size:1.2rem"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Chart ────────────────────────────────────────────────────────────── --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pb-0">
                        <h6 class="fw-semibold mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Income vs Expense (Last 6 Months)</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="incomeExpenseChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pb-0">
                        <h6 class="fw-semibold mb-0"><i class="fas fa-chart-pie text-warning me-2"></i>This Month Split</h6>
                    </div>
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <canvas id="splitChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Quick Links ──────────────────────────────────────────────────────── --}}
        <div class="row g-3 mb-4">
            @foreach([
                ['route' => 'accounts.income.index',  'icon' => 'fa-arrow-circle-up',   'color' => 'success', 'label' => 'Income Register'],
                ['route' => 'accounts.expense.index',  'icon' => 'fa-arrow-circle-down', 'color' => 'danger',  'label' => 'Expense Register'],
                ['route' => 'accounts.ledger',         'icon' => 'fa-book',              'color' => 'primary', 'label' => 'General Ledger'],
                ['route' => 'accounts.heads.index',    'icon' => 'fa-sitemap',           'color' => 'info',    'label' => 'Chart of Accounts'],
                ['route' => 'accounts.budget.index',   'icon' => 'fa-bullseye',          'color' => 'warning', 'label' => 'Budget vs Actual'],
                ['route' => 'accounts.gst_report',     'icon' => 'fa-percent',           'color' => 'secondary','label' => 'GST Report'],
                ['route' => 'accounts.balance_sheet',  'icon' => 'fa-clipboard-list',    'color' => 'dark',    'label' => 'Balance Sheet'],
            ] as $link)
            <div class="col-xl col-md-3 col-6">
                <a href="{{ route($link['route']) }}" class="card border-0 shadow-sm text-decoration-none quick-link-card">
                    <div class="card-body text-center py-3">
                        <i class="fas {{ $link['icon'] }} text-{{ $link['color'] }} fa-2x mb-2"></i>
                        <p class="small mb-0 text-dark fw-medium">{{ $link['label'] }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- ─── Recent Transactions ─────────────────────────────────────────────── --}}
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="fw-semibold mb-0 text-success"><i class="fas fa-arrow-up me-2"></i>Recent Income</h6>
                        <a href="{{ route('accounts.income.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>Date</th><th>Head</th><th>Mode</th><th class="text-end">Amount</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($recentIncome as $inc)
                                    <tr>
                                        <td class="small">{{ $inc->date->format('d M') }}</td>
                                        <td class="small text-truncate" style="max-width:120px" title="{{ $inc->accountHead?->name }}">{{ $inc->accountHead?->name ?? '-' }}</td>
                                        <td><span class="badge bg-light text-dark text-uppercase fs-xs">{{ $inc->payment_mode }}</span></td>
                                        <td class="text-end text-success fw-bold small">₹{{ number_format($inc->amount, 2) }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">No recent income records.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="fw-semibold mb-0 text-danger"><i class="fas fa-arrow-down me-2"></i>Recent Expenses</h6>
                        <a href="{{ route('accounts.expense.index') }}" class="btn btn-sm btn-outline-danger">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>Date</th><th>Head</th><th>Vendor</th><th class="text-end">Amount</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($recentExpense as $exp)
                                    <tr>
                                        <td class="small">{{ $exp->date->format('d M') }}</td>
                                        <td class="small text-truncate" style="max-width:100px" title="{{ $exp->accountHead?->name }}">{{ $exp->accountHead?->name ?? '-' }}</td>
                                        <td class="small text-truncate" style="max-width:100px">{{ $exp->vendor_name ?? '-' }}</td>
                                        <td class="text-end text-danger fw-bold small">₹{{ number_format($exp->amount, 2) }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">No recent expense records.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function(){
    // Build chart data from PHP
    const incomeData  = @json($incomeMonthly);
    const expenseData = @json($expenseMonthly);

    // Generate last 6 month labels
    const labels = [];
    for(let i = 5; i >= 0; i--) {
        const d = new Date();
        d.setDate(1);
        d.setMonth(d.getMonth() - i);
        labels.push(d.toLocaleString('default',{month:'short',year:'2-digit'}));
    }

    function getMonthVal(data, monthsAgo) {
        const d = new Date();
        d.setDate(1);
        d.setMonth(d.getMonth() - monthsAgo);
        const m = d.getMonth() + 1;
        const y = d.getFullYear();
        const found = data.find(r => parseInt(r.month) === m && parseInt(r.year) === y);
        return found ? parseFloat(found.total) : 0;
    }

    const incomeVals  = Array.from({length:6},(_, i) => getMonthVal(incomeData,  5 - i));
    const expenseVals = Array.from({length:6},(_, i) => getMonthVal(expenseData, 5 - i));

    // Line Chart
    const ctx = document.getElementById('incomeExpenseChart');
    if(ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {label:'Income',  data: incomeVals,  backgroundColor:'rgba(40,167,69,.7)',   borderRadius:4},
                    {label:'Expense', data: expenseVals, backgroundColor:'rgba(220,53,69,.7)',   borderRadius:4},
                ]
            },
            options:{responsive:true, plugins:{legend:{position:'top'}}, scales:{y:{beginAtZero:true}}}
        });
    }

    // Donut - this month
    const ctxD = document.getElementById('splitChart');
    if(ctxD) {
        new Chart(ctxD, {
            type: 'doughnut',
            data: {
                labels: ['Income','Expense'],
                datasets:[{
                    data: [{{ $monthIncome }}, {{ $monthExpense }}],
                    backgroundColor:['rgba(40,167,69,.8)','rgba(220,53,69,.8)'],
                    borderWidth:2
                }]
            },
            options:{responsive:true, cutout:'65%', plugins:{legend:{position:'bottom'}}}
        });
    }
})();
</script>
@endpush
