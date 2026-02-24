@extends('layouts.app')
@section('title', 'Fee Analytics')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">💰 Fee Analytics</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('analytics.index') }}">Analytics</a></li>
                <li class="breadcrumb-item active">Fees</li>
            </ul>
        </div>
        <div class="col-auto"><a href="{{ route('analytics.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a></div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="year" class="form-select form-select-sm" style="width:auto">
                @foreach(range(date('Y'), date('Y')-3) as $y)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
            <select name="class_id" class="form-select form-select-sm" style="width:auto">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ request('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">🔍 Apply</button>
            <a href="{{ route('analytics.fees') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        </form>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Collected', '₹'.number_format($stats['total_collected']),  '#28a745','fas fa-check-circle'],
        ['Pending',   '₹'.number_format($stats['total_pending']),    '#dc3545','fas fa-clock'],
        ['Defaulters', $stats['total_defaulters'].' students',       '#fd7e14','fas fa-exclamation-triangle'],
        ['Collection Rate', $stats['collection_rate'].'%',           '#3D5EE1','fas fa-percent'],
    ] as [$lbl,$val,$clr,$ico])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-left:4px solid {{ $clr }} !important;border-radius:12px">
            <i class="{{ $ico }}" style="color:{{ $clr }};font-size:1.2rem" class="mb-1 d-block"></i>
            <div class="fs-4 fw-bold mt-1">{{ $val }}</div>
            <div class="text-muted small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    {{-- MONTHLY COLLECTION CHART --}}
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">📈 Monthly Fee Collection — {{ $year }}</div>
            <div class="card-body">
                @php $maxM = collect($monthlyChart)->max('amount') ?: 1; @endphp
                <div class="d-flex align-items-flex-end justify-content-between" style="height:120px;gap:4px">
                    @foreach($monthlyChart as $m)
                    @php $h = max(4, round(($m['amount']/$maxM)*110)); @endphp
                    <div class="d-flex flex-column align-items-center justify-content-end" style="flex:1;height:100%;gap:3px">
                        @if($m['amount']>0)<div style="font-size:.55rem;color:#999">₹{{ number_format($m['amount']/1000,0) }}K</div>@endif
                        <div style="height:{{ $h }}px;background:linear-gradient(180deg,#28a745,#43c464);border-radius:4px 4px 0 0;width:80%;transition:.5s" title="{{ $m['month'] }}: ₹{{ number_format($m['amount']) }}"></div>
                        <div style="font-size:.6rem;color:#777">{{ $m['month'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- PAYMENT MODES --}}
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">💳 Payment Modes</div>
            <div class="card-body">
                @php
                    $modeColors = ['cash'=>'#28a745','online'=>'#3D5EE1','cheque'=>'#fd7e14','bank_transfer'=>'#6f42c1','upi'=>'#dc3545'];
                    $totalPay = $paymentModes->sum('total') ?: 1;
                @endphp
                @forelse($paymentModes as $pm)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-capitalize fw-semibold">{{ str_replace('_',' ', $pm->payment_mode ?? 'Other') }}</span>
                        <span>₹{{ number_format($pm->total) }} ({{ round(($pm->total/$totalPay)*100,1) }}%)</span>
                    </div>
                    <div style="height:8px;border-radius:4px;background:#e9ecef">
                        <div style="width:{{ round(($pm->total/$totalPay)*100,1) }}%;height:100%;border-radius:4px;background:{{ $modeColors[strtolower($pm->payment_mode??'')] ?? '#3D5EE1' }}"></div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-3 small">No payment data</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- CLASS-WISE COLLECTION --}}
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">🏫 Class-wise Collection</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.8rem">
                    <thead style="background:#f8f9ff">
                        <tr><th>Class</th><th>Students</th><th>Collected</th><th>Pending</th><th>Rate</th></tr>
                    </thead>
                    <tbody>
                        @forelse($classWise as $cw)
                        @php $total = $cw->collected + $cw->pending; $rate = $total>0?round(($cw->collected/$total)*100):0; @endphp
                        <tr>
                            <td class="fw-semibold">{{ $cw->class_name }}</td>
                            <td>{{ $cw->students }}</td>
                            <td class="text-success">₹{{ number_format($cw->collected) }}</td>
                            <td class="text-danger">₹{{ number_format($cw->pending) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <div style="width:40px;height:6px;border-radius:3px;background:#e9ecef">
                                        <div style="width:{{ $rate }}%;height:100%;border-radius:3px;background:{{ $rate>=80?'#28a745':($rate>=60?'#fd7e14':'#dc3545') }}"></div>
                                    </div>
                                    <span style="font-size:.7rem">{{ $rate }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No fee data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TOP DEFAULTERS --}}
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold d-flex justify-content-between">
                <span>⚠️ Top Defaulters</span>
                <span class="badge bg-danger">{{ $stats['total_defaulters'] }} total</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:.8rem">
                    <thead style="background:#fff5f5"><tr><th>Student</th><th>Class</th><th>Due Amount</th><th>Since</th></tr></thead>
                    <tbody>
                        @forelse($defaulters as $def)
                        <tr>
                            <td class="fw-semibold">{{ $def->student_name }}</td>
                            <td>{{ $def->class_name }}</td>
                            <td class="fw-bold text-danger">₹{{ number_format($def->due_amount) }}</td>
                            <td class="text-muted" style="font-size:.7rem">{{ $def->oldest_due ? \Carbon\Carbon::parse($def->oldest_due)->format('d M Y') : '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-success py-3">✅ No defaulters!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- FEE TYPE BREAKDOWN --}}
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">📋 Fee Type Breakdown</div>
            <div class="card-body">
                @php $maxFT = $feeTypeBreakdown->max('total') ?: 1; @endphp
                <div class="row g-2">
                    @forelse($feeTypeBreakdown as $ft)
                    <div class="col-md-3 col-6">
                        <div class="border rounded p-2">
                            <div class="small text-muted">{{ $ft->name }}</div>
                            <div class="fw-bold text-primary">₹{{ number_format($ft->total) }}</div>
                            <div style="height:4px;border-radius:2px;background:#e9ecef;margin-top:4px">
                                <div style="width:{{ round(($ft->total/$maxFT)*100) }}%;height:100%;border-radius:2px;background:#3D5EE1"></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-muted py-3">No fee type data</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
