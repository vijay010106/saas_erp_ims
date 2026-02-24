@extends('layouts.app')

@section('title', 'Fee Collection')

@push('styles')
<style>
.payment-card { border-radius: 10px; border: 1px solid #e8e8e8; transition: all 0.2s; }
.payment-card:hover { border-color: #3D5EE1; box-shadow: 0 4px 12px rgba(61,94,225,0.1); }
.bal-amount { font-size: 1.1rem; font-weight: 700; color: #dc3545; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Fee Collection</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Collection</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('fees.reports.daily') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-chart-line me-1"></i> Today's Collection</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('fees.collections.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Classes --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId==$class->id?'selected':'' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Sections</option>
                    @if($classId)
                        @foreach($classes->find($classId)?->sections ?? [] as $sec)
                            <option value="{{ $sec->id }}" {{ $sectionId==$sec->id?'selected':'' }}>{{ $sec->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Search Student</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Name or Adm No." value="{{ $search }}">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    @if($search || $classId || $sectionId)
                        <a href="{{ route('fees.collections.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                </div>
            </div>
            <div class="col-md-2"><span class="badge bg-primary">{{ $allocations->count() }} pending</span></div>
        </form>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="student-thread">
                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Fee Type</th>
                        <th>Due Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allocations as $alloc)
                    @php
                        $balance = $alloc->amount - $alloc->paid_amount - $alloc->discount_amount;
                        $daysLate = optional($alloc->feeMaster?->due_date) ? max(0, now()->diffInDays($alloc->feeMaster->due_date, false) * -1) : 0;
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ optional($alloc->student)->first_name }} {{ optional($alloc->student)->last_name }}</div>
                            <small class="text-muted">{{ optional($alloc->student)->admission_number }}</small>
                        </td>
                        <td>{{ optional($alloc->student?->schoolClass)->name }}</td>
                        <td>{{ optional($alloc->feeMaster?->feeType)->name }}</td>
                        <td>
                            {{ optional($alloc->feeMaster?->due_date)?->format('d M Y') ?? '—' }}
                            @if($daysLate > 0)
                                <div><span class="badge bg-danger fee-badge">{{ $daysLate }}d overdue</span></div>
                            @endif
                        </td>
                        <td>₹{{ number_format($alloc->amount, 2) }}</td>
                        <td class="text-success">₹{{ number_format($alloc->paid_amount, 2) }}</td>
                        <td><span class="bal-amount">₹{{ number_format($balance, 2) }}</span></td>
                        <td>
                            @if($alloc->status === 'partial')
                                <span class="badge bg-warning text-dark">Partial</span>
                            @else
                                <span class="badge bg-danger">Pending</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#collectModal{{ $alloc->id }}">
                                <i class="fas fa-rupee-sign me-1"></i> Collect
                            </button>
                        </td>
                    </tr>

                    {{-- Collect Payment Modal --}}
                    <div class="modal fade" id="collectModal{{ $alloc->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">Collect Fee — {{ optional($alloc->student)->first_name }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-info small mb-3">
                                        <strong>Fee:</strong> {{ optional($alloc->feeMaster?->feeType)->name }} |
                                        <strong>Balance:</strong> ₹{{ number_format($balance, 2) }}
                                        @if($alloc->discount_amount > 0)
                                            | <strong>Discount:</strong> ₹{{ number_format($alloc->discount_amount, 2) }}
                                        @endif
                                    </div>
                                    <form action="{{ route('fees.collections.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="fee_allocation_id" value="{{ $alloc->id }}">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="form-label">Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="amount" class="form-control" value="{{ $balance }}" step="0.01" max="{{ $balance }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Date <span class="text-danger">*</span></label>
                                                <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                                                <select name="payment_mode" class="form-select" required id="payMode{{ $alloc->id }}" onchange="toggleCheque('{{ $alloc->id }}', this.value)">
                                                    <option value="cash">💵 Cash</option>
                                                    <option value="cheque">🏦 Cheque</option>
                                                    <option value="online">💻 Online / NEFT</option>
                                                    <option value="upi">📱 UPI</option>
                                                    <option value="bank_transfer">🏛️ Bank Transfer</option>
                                                </select>
                                            </div>
                                            <div class="col-12 d-none" id="chequeFields{{ $alloc->id }}">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <label class="form-label">Cheque No.</label>
                                                        <input type="text" name="cheque_number" class="form-control form-control-sm">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Bank Name</label>
                                                        <input type="text" name="bank_name" class="form-control form-control-sm">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12" id="transRef{{ $alloc->id }}">
                                                <label class="form-label">Transaction Ref. (Optional)</label>
                                                <input type="text" name="transaction_reference" class="form-control form-control-sm">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Note</label>
                                                <input type="text" name="note" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                        <div class="mt-3 text-end">
                                            <button type="submit" class="btn btn-success px-4"><i class="fas fa-check me-1"></i> Collect & Generate Receipt</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5">
                        @if($search || $classId)
                            No pending fees found for this filter.
                        @else
                            All fees are collected! ✅
                        @endif
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleCheque(id, mode) {
    const cheque = document.getElementById('chequeFields' + id);
    cheque.classList.toggle('d-none', mode !== 'cheque');
}
</script>
@endpush
