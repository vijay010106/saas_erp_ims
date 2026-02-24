@extends('layouts.app')
@section('title', 'Budget vs Actual')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-bullseye text-warning me-2"></i>Budget vs Actual</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Budget</li>
                </ol></nav>
            </div>
            <button class="btn btn-warning btn-sm text-dark" data-bs-toggle="modal" data-bs-target="#addBudgetModal">
                <i class="fas fa-plus me-1"></i>Set Budget
            </button>
        </div>

        @include('layouts.partials._alerts')

        {{-- Year Filter --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Academic Year</label>
                        <select name="academic_year_id" class="form-select form-select-sm">
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ $yearId == $ay->id ? 'selected' : '' }}>
                                {{ $ay->name ?? $ay->year }} {{ $ay->is_active ? '(Current)' : '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Apply</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Budget Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Account Head</th>
                                <th>Type</th>
                                <th class="text-end">Budget (₹)</th>
                                <th class="text-end">Actual (₹)</th>
                                <th class="text-end">Variance (₹)</th>
                                <th width="180">Usage</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgetsWithActual as $b)
                            @php
                                $pct = $b->usage_percent;
                                $barColor = $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'success');
                                $varColor = $b->variance >= 0 ? 'success' : 'danger';
                            @endphp
                            <tr>
                                <td class="fw-medium">
                                    {{ $b->accountHead?->name ?? '—' }}
                                    <small class="text-muted d-block">[{{ $b->accountHead?->code ?? '?' }}]</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $b->accountHead?->type_badge_color ?? 'secondary' }}-subtle text-{{ $b->accountHead?->type_badge_color ?? 'secondary' }}">
                                        {{ ucfirst($b->accountHead?->type ?? '—') }}
                                    </span>
                                </td>
                                <td class="text-end fw-medium">₹{{ number_format($b->amount, 2) }}</td>
                                <td class="text-end">₹{{ number_format($b->actual, 2) }}</td>
                                <td class="text-end fw-bold text-{{ $varColor }}">
                                    {{ $b->variance >= 0 ? '+' : '' }}₹{{ number_format($b->variance, 2) }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:8px">
                                            <div class="progress-bar bg-{{ $barColor }}" style="width:{{ min($pct, 100) }}%"></div>
                                        </div>
                                        <small class="text-{{ $barColor }} fw-bold" style="min-width:40px">{{ $pct }}%</small>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-outline-warning"
                                        onclick="editBudget('{{ $b->id }}','{{ $b->account_head_id }}','{{ $b->academic_year_id }}','{{ $b->amount }}','{{ addslashes($b->notes) }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('accounts.budget.destroy', $b->id) }}" class="d-inline"
                                          onsubmit="return confirm('Delete this budget entry?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-bullseye fa-3x mb-2 d-block opacity-50 text-muted"></i>
                                No budget entries set for this academic year.
                            </td></tr>
                            @endforelse
                        </tbody>
                        @if($budgetsWithActual->count())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="2">Totals</td>
                                <td class="text-end">₹{{ number_format($budgetsWithActual->sum('amount'), 2) }}</td>
                                <td class="text-end">₹{{ number_format($budgetsWithActual->sum('actual'), 2) }}</td>
                                <td class="text-end">₹{{ number_format($budgetsWithActual->sum('variance'), 2) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Budget Modal --}}
<div class="modal fade" id="addBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('accounts.budget.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-bullseye me-2"></i>Set Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" class="form-select" required>
                                <option value="">-- Select Head --</option>
                                @foreach($heads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }} ({{ ucfirst($h->type) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ $yearId == $ay->id ? 'selected' : '' }}>{{ $ay->name ?? $ay->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Budget Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" maxlength="500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-1"></i>Save Budget</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Budget Modal --}}
<div class="modal fade" id="editBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="editBudgetForm">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Budget</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" id="eb_head" class="form-select" required>
                                @foreach($heads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" id="eb_year" class="form-select" required>
                                @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->name ?? $ay->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Budget Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="eb_amount" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Notes</label>
                            <textarea name="notes" id="eb_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editBudget(id, headId, yearId, amount, notes) {
    document.getElementById('editBudgetForm').action = `/accounts/budget/${id}`;
    document.getElementById('eb_head').value   = headId;
    document.getElementById('eb_year').value   = yearId;
    document.getElementById('eb_amount').value = amount;
    document.getElementById('eb_notes').value  = notes;
    new bootstrap.Modal(document.getElementById('editBudgetModal')).show();
}
</script>
@endpush
