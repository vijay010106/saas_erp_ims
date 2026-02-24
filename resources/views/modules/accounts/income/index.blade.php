@extends('layouts.app')
@section('title', 'Income Register')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-arrow-circle-up text-success me-2"></i>Income Register</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Income</li>
                </ol></nav>
            </div>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                <i class="fas fa-plus me-1"></i>Record Income
            </button>
        </div>

        @include('layouts.partials._alerts')

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Total Income (Filtered)</p>
                        <h4 class="fw-bold mb-0">₹{{ number_format($summary['total'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">GST Collected</p>
                        <h4 class="fw-bold mb-0">₹{{ number_format($summary['gst'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Transactions</p>
                        <h4 class="fw-bold mb-0">{{ number_format($summary['count']) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label small mb-1">From Date</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="{{ $filters['from'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">To Date</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="{{ $filters['to'] ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Account Head</label>
                        <select name="account_head_id" class="form-select form-select-sm">
                            <option value="">All Heads</option>
                            @foreach($incomeHeads as $h)
                            <option value="{{ $h->id }}" {{ ($filters['account_head_id'] ?? '') == $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Payment Mode</label>
                        <select name="payment_mode" class="form-select form-select-sm">
                            <option value="">All Modes</option>
                            @foreach(['cash'=>'Cash','cheque'=>'Cheque','online'=>'Online','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $val=>$lab)
                            <option value="{{ $val }}" {{ ($filters['payment_mode'] ?? '') == $val ? 'selected' : '' }}>{{ $lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Search</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Receipt/Payer" value="{{ $filters['search'] ?? '' }}">
                    </div>
                    <div class="col-md-1">
                        <div class="d-flex gap-1">
                            <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                            <a href="{{ route('accounts.income.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Receipt No</th>
                                <th>Date</th>
                                <th>Account Head</th>
                                <th>Payer</th>
                                <th>Mode</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">GST</th>
                                <th class="text-end">Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($incomes as $inc)
                            <tr>
                                <td><code class="small">{{ $inc->receipt_no }}</code></td>
                                <td class="small">{{ $inc->date->format('d M Y') }}</td>
                                <td><span class="badge bg-success-subtle text-success">{{ $inc->accountHead?->name ?? '—' }}</span></td>
                                <td class="small">{{ $inc->payer_name ?? '—' }}</td>
                                <td><span class="badge bg-light text-dark text-uppercase small">{{ $inc->payment_mode }}</span></td>
                                <td class="text-end fw-medium">₹{{ number_format($inc->amount, 2) }}</td>
                                <td class="text-end text-muted small">₹{{ number_format($inc->gst_amount, 2) }}</td>
                                <td class="text-end text-success fw-bold">₹{{ number_format($inc->total_amount, 2) }}</td>
                                <td>
                                    <button class="btn btn-xs btn-outline-primary" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#editIncomeModal"
                                        onclick="editIncome({{ $inc }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('accounts.income.destroy', $inc->id) }}" class="d-inline"
                                          onsubmit="return confirm('Delete income record {{ $inc->receipt_no }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block text-muted"></i>No income records found.
                            </td></tr>
                            @endforelse
                        </tbody>
                        @if($incomes->count())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="5" class="text-end">Page Total:</td>
                                <td class="text-end">₹{{ number_format($incomes->sum('amount'), 2) }}</td>
                                <td class="text-end text-muted">₹{{ number_format($incomes->sum('gst_amount'), 2) }}</td>
                                <td class="text-end text-success">₹{{ number_format($incomes->sum('total_amount'), 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
            @if($incomes->hasPages())
            <div class="card-footer bg-white">{{ $incomes->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</div>

{{-- Add Income Modal --}}
<div class="modal fade" id="addIncomeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('accounts.income.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Record Income</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" class="form-select" required>
                                <option value="">-- Select Income Head --</option>
                                @foreach($incomeHeads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ today()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Academic Year</label>
                            <select name="academic_year_id" class="form-select">
                                <option value="">None</option>
                                @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ $ay->is_active ? 'selected' : '' }}>{{ $ay->name ?? $ay->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0.01" required id="inc_amount" oninput="calcIncGst()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">GST Rate (%)</label>
                            <input type="number" name="gst_rate" class="form-control" step="0.01" min="0" max="28" value="0" id="inc_gst_rate" oninput="calcIncGst()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">GST Amount</label>
                            <input type="text" class="form-control bg-light" id="inc_gst_display" readonly placeholder="Auto-calculated">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-medium">Payment Mode <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-12">
                            <select name="payment_mode" class="form-select" required>
                                @foreach(['cash'=>'Cash','cheque'=>'Cheque','online'=>'Online/NEFT','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $val=>$lab)
                                <option value="{{ $val }}">{{ $lab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Payer Name</label>
                            <input type="text" name="payer_name" class="form-control" maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Reference / Cheque No</label>
                            <input type="text" name="reference_number" class="form-control" maxlength="100">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description / Narration</label>
                            <textarea name="description" class="form-control" rows="2" maxlength="500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Save Income</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Income Modal --}}
<div class="modal fade" id="editIncomeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="editIncomeForm">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Income Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" id="ei_head" class="form-select" required>
                                @foreach($incomeHeads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="ei_date" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Academic Year</label>
                            <select name="academic_year_id" id="ei_year" class="form-select">
                                <option value="">None</option>
                                @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->name ?? $ay->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="ei_amount" class="form-control" step="0.01" min="0.01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">GST Rate (%)</label>
                            <input type="number" name="gst_rate" id="ei_gst" class="form-control" step="0.01" min="0" max="28">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" id="ei_mode" class="form-select" required>
                                @foreach(['cash'=>'Cash','cheque'=>'Cheque','online'=>'Online/NEFT','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $val=>$lab)
                                <option value="{{ $val }}">{{ $lab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Payer Name</label>
                            <input type="text" name="payer_name" id="ei_payer" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Reference Number</label>
                            <input type="text" name="reference_number" id="ei_ref" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" id="ei_desc" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calcIncGst() {
    const amt = parseFloat(document.getElementById('inc_amount').value) || 0;
    const rate = parseFloat(document.getElementById('inc_gst_rate').value) || 0;
    document.getElementById('inc_gst_display').value = '₹' + (amt * rate / 100).toFixed(2);
}

function editIncome(data) {
    const f = document.getElementById('editIncomeForm');
    f.action = `/accounts/income/${data.id}`;
    document.getElementById('ei_head').value   = data.account_head_id;
    document.getElementById('ei_date').value   = data.date;
    document.getElementById('ei_year').value   = data.academic_year_id || '';
    document.getElementById('ei_amount').value = data.amount;
    document.getElementById('ei_gst').value    = data.gst_rate;
    document.getElementById('ei_mode').value   = data.payment_mode;
    document.getElementById('ei_payer').value  = data.payer_name || '';
    document.getElementById('ei_ref').value    = data.reference_number || '';
    document.getElementById('ei_desc').value   = data.description || '';
}
</script>
@endpush
