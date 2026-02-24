@extends('layouts.app')
@section('title', 'Expense Register')
@section('content')
<div class="content-wrapper">
    <div class="container-fluid">

        <div class="page-header d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-arrow-circle-down text-danger me-2"></i>Expense Register</h4>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('accounts.dashboard') }}">Accounts</a></li>
                    <li class="breadcrumb-item active">Expenses</li>
                </ol></nav>
            </div>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                <i class="fas fa-plus me-1"></i>Record Expense
            </button>
        </div>

        @include('layouts.partials._alerts')

        {{-- Summary --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-danger text-white">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">Total Expenses (Filtered)</p>
                        <h4 class="fw-bold mb-0">₹{{ number_format($summary['total'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-warning text-dark">
                    <div class="card-body">
                        <p class="small mb-1 opacity-75">GST Paid</p>
                        <h4 class="fw-bold mb-0">₹{{ number_format($summary['gst'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-secondary text-white">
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
                            @foreach($expenseHeads as $h)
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
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Voucher/Vendor" value="{{ $filters['search'] ?? '' }}">
                    </div>
                    <div class="col-md-1">
                        <div class="d-flex gap-1">
                            <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                            <a href="{{ route('accounts.expense.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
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
                                <th>Voucher No</th>
                                <th>Date</th>
                                <th>Account Head</th>
                                <th>Vendor</th>
                                <th>Invoice #</th>
                                <th>Mode</th>
                                <th class="text-center">ITC</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">GST</th>
                                <th class="text-end">Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenses as $exp)
                            <tr>
                                <td><code class="small">{{ $exp->voucher_no }}</code></td>
                                <td class="small">{{ $exp->date->format('d M Y') }}</td>
                                <td><span class="badge bg-danger-subtle text-danger">{{ $exp->accountHead?->name ?? '—' }}</span></td>
                                <td class="small">{{ $exp->vendor_name ?? '—' }}</td>
                                <td class="small text-muted">{{ $exp->invoice_number ?? '—' }}</td>
                                <td><span class="badge bg-light text-dark text-uppercase small">{{ $exp->payment_mode }}</span></td>
                                <td class="text-center">
                                    @if($exp->is_gst_eligible)
                                    <span class="badge bg-success-subtle text-success"><i class="fas fa-check"></i></span>
                                    @else
                                    <span class="badge bg-light text-muted"><i class="fas fa-times"></i></span>
                                    @endif
                                </td>
                                <td class="text-end fw-medium">₹{{ number_format($exp->amount, 2) }}</td>
                                <td class="text-end text-muted small">₹{{ number_format($exp->gst_amount, 2) }}</td>
                                <td class="text-end text-danger fw-bold">₹{{ number_format($exp->total_amount, 2) }}</td>
                                <td>
                                    <button class="btn btn-xs btn-outline-primary" title="Edit"
                                        onclick="editExpense({{ $exp }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('accounts.expense.destroy', $exp->id) }}" class="d-inline"
                                          onsubmit="return confirm('Delete expense {{ $exp->voucher_no }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="11" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block text-muted"></i>No expense records found.
                            </td></tr>
                            @endforelse
                        </tbody>
                        @if($expenses->count())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="7" class="text-end">Page Total:</td>
                                <td class="text-end">₹{{ number_format($expenses->sum('amount'), 2) }}</td>
                                <td class="text-end text-muted">₹{{ number_format($expenses->sum('gst_amount'), 2) }}</td>
                                <td class="text-end text-danger">₹{{ number_format($expenses->sum('total_amount'), 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
            @if($expenses->hasPages())
            <div class="card-footer bg-white">{{ $expenses->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</div>

{{-- Add Expense Modal --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('accounts.expense.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-minus me-2"></i>Record Expense</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" class="form-select" required>
                                <option value="">-- Select Expense Head --</option>
                                @foreach($expenseHeads as $h)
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
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0.01" required id="exp_amount" oninput="calcExpGst()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">GST Rate (%)</label>
                            <input type="number" name="gst_rate" class="form-control" step="0.01" min="0" max="28" value="0" id="exp_gst_rate" oninput="calcExpGst()">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">GST Amount</label>
                            <input type="text" id="exp_gst_display" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" class="form-select" required>
                                @foreach(['cash'=>'Cash','cheque'=>'Cheque','online'=>'Online/NEFT','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $val=>$lab)
                                <option value="{{ $val }}">{{ $lab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Vendor Name</label>
                            <input type="text" name="vendor_name" class="form-control" maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Invoice Number</label>
                            <input type="text" name="invoice_number" class="form-control" maxlength="100">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_gst_eligible" value="1" id="gst_eligible">
                                <label class="form-check-label fw-medium" for="gst_eligible">
                                    Eligible for Input Tax Credit (ITC)
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description / Narration</label>
                            <textarea name="description" class="form-control" rows="2" maxlength="500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-save me-1"></i>Save Expense</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Edit Expense Modal --}}
<div class="modal fade" id="editExpenseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="editExpenseForm">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Expense Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Account Head <span class="text-danger">*</span></label>
                            <select name="account_head_id" id="ee_head" class="form-select" required>
                                @foreach($expenseHeads as $h)
                                <option value="{{ $h->id }}">[{{ $h->code }}] {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="ee_date" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Academic Year</label>
                            <select name="academic_year_id" id="ee_year" class="form-select">
                                <option value="">None</option>
                                @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->name ?? $ay->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" id="ee_amount" class="form-control" step="0.01" min="0.01" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">GST Rate (%)</label>
                            <input type="number" name="gst_rate" id="ee_gst" class="form-control" step="0.01" min="0" max="28">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" id="ee_mode" class="form-select" required>
                                @foreach(['cash'=>'Cash','cheque'=>'Cheque','online'=>'Online/NEFT','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $val=>$lab)
                                <option value="{{ $val }}">{{ $lab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Vendor Name</label>
                            <input type="text" name="vendor_name" id="ee_vendor" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Invoice Number</label>
                            <input type="text" name="invoice_number" id="ee_invoice" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-4">
                                <input type="checkbox" class="form-check-input" name="is_gst_eligible" value="1" id="ee_eligible">
                                <label class="form-check-label" for="ee_eligible">ITC Eligible</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" id="ee_desc" class="form-control" rows="2"></textarea>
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
function calcExpGst() {
    const amt = parseFloat(document.getElementById('exp_amount').value) || 0;
    const rate = parseFloat(document.getElementById('exp_gst_rate').value) || 0;
    document.getElementById('exp_gst_display').value = '₹' + (amt * rate / 100).toFixed(2);
}
function editExpense(data) {
    const f = document.getElementById('editExpenseForm');
    f.action = `/accounts/expense/${data.id}`;
    document.getElementById('ee_head').value    = data.account_head_id;
    document.getElementById('ee_date').value    = data.date;
    document.getElementById('ee_year').value    = data.academic_year_id || '';
    document.getElementById('ee_amount').value  = data.amount;
    document.getElementById('ee_gst').value     = data.gst_rate;
    document.getElementById('ee_mode').value    = data.payment_mode;
    document.getElementById('ee_vendor').value  = data.vendor_name || '';
    document.getElementById('ee_invoice').value = data.invoice_number || '';
    document.getElementById('ee_eligible').checked = data.is_gst_eligible == 1;
    document.getElementById('ee_desc').value    = data.description || '';
    new bootstrap.Modal(document.getElementById('editExpenseModal')).show();
}
</script>
@endpush
