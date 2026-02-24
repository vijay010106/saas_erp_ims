@extends('layouts.app')
@section('title', 'General Ledger')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-book text-primary me-2"></i>General Ledger</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Ledger</li>
                </ol></nav>
            </div>
        </div>

        @include('layouts.partials._alerts')

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label small mb-1">From Date</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">To Date</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Account Head</label>
                        <select name="account_head_id" class="form-select form-select-sm">
                            <option value="">All Account Heads</option>
                            @foreach($allHeads as $h)
                            <option value="{{ $h->id }}" {{ $headId == $h->id ? 'selected' : '' }}>
                                [{{ $h->code }}] {{ $h->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-1">
                            <button class="btn btn-primary btn-sm px-3"><i class="fas fa-search me-1"></i>Filter</button>
                            <a href="{{ route('accounts.ledger') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Totals --}}
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-danger border-4">
                    <div class="card-body py-2 px-3">
                        <p class="small text-muted mb-0">Total Debit</p>
                        <h5 class="fw-bold text-danger mb-0">₹{{ number_format($totals['total_debit'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-success border-4">
                    <div class="card-body py-2 px-3">
                        <p class="small text-muted mb-0">Total Credit</p>
                        <h5 class="fw-bold text-success mb-0">₹{{ number_format($totals['total_credit'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm border-start border-{{ $totals['net'] >= 0 ? 'success' : 'danger' }} border-4">
                    <div class="card-body py-2 px-3">
                        <p class="small text-muted mb-0">Net Balance (Credit - Debit)</p>
                        <h5 class="fw-bold text-{{ $totals['net'] >= 0 ? 'success' : 'danger' }} mb-0">
                            {{ $totals['net'] >= 0 ? '+' : '' }}₹{{ number_format($totals['net'], 2) }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ledger Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="fw-semibold mb-0">
                    Ledger Entries
                    <span class="text-muted small fw-normal ms-2">
                        {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
                    </span>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Journal No</th>
                                <th>Account Head</th>
                                <th>Narration</th>
                                <th class="text-end">Debit (Dr)</th>
                                <th class="text-end">Credit (Cr)</th>
                                <th>Ref Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entries as $entry)
                            <tr class="{{ $entry->debit > 0 ? 'table-danger-subtle' : 'table-success-subtle' }}" style="{{ $entry->debit > 0 ? 'background:rgba(220,53,69,.04)' : 'background:rgba(40,167,69,.04)' }}">
                                <td class="small">{{ $entry->entry_date->format('d M Y') }}</td>
                                <td><code class="small">{{ $entry->journal_no }}</code></td>
                                <td>
                                    <span class="badge bg-{{ $entry->accountHead?->type_badge_color ?? 'secondary' }}-subtle text-{{ $entry->accountHead?->type_badge_color ?? 'secondary' }}">
                                        {{ $entry->accountHead?->name ?? '—' }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ Str::limit($entry->narration, 60) }}</td>
                                <td class="text-end fw-bold {{ $entry->debit > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ $entry->debit > 0 ? '₹' . number_format($entry->debit, 2) : '—' }}
                                </td>
                                <td class="text-end fw-bold {{ $entry->credit > 0 ? 'text-success' : 'text-muted' }}">
                                    {{ $entry->credit > 0 ? '₹' . number_format($entry->credit, 2) : '—' }}
                                </td>
                                <td class="small text-muted">
                                    @if($entry->reference_type)
                                    <span class="badge bg-light text-dark">
                                        {{ class_basename($entry->reference_type) }}
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-book fa-3x mb-2 d-block text-muted opacity-50"></i>
                                No ledger entries for the selected period.
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($entries->hasPages())
            <div class="card-footer bg-white">{{ $entries->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
