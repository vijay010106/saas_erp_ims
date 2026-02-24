@extends('layouts.app')
@section('title', 'Payroll')

@push('styles')
<style>
.payroll-card { border-radius: 12px; border: 2px solid #e8eeff; padding: 14px; transition:.2s; }
.payroll-card:hover { border-color: #3D5EE1; }
.paid-badge { background: #d4edda; color: #155724; border-radius: 20px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
.pending-badge { background: #fff3cd; color: #856404; border-radius: 20px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
.hold-badge { background: #f8d7da; color: #721c24; border-radius: 20px; padding: 3px 10px; font-size: .75rem; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Payroll Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Payroll</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- MONTH/YEAR PICKER + GENERATE --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">Month</label>
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Year</label>
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach(range(date('Y'), date('Y')-3) as $yr)
                    <option value="{{ $yr }}" {{ $year==$yr?'selected':'' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <form action="{{ route('hr.payroll.generate') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Generate payroll for {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }} for all active staff?')">
                        <i class="fas fa-cogs me-1"></i> Generate Payroll
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 bg-primary text-white text-center p-3">
            <div class="fs-4 fw-bold">{{ $stats['total_staff'] }}</div><div class="small">Active Staff</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success text-white text-center p-3">
            <div class="fs-4 fw-bold">{{ $stats['paid'] }}</div><div class="small">Paid</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning text-dark text-center p-3">
            <div class="fs-4 fw-bold">{{ $stats['pending'] }}</div><div class="small">Pending</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-info text-white text-center p-3">
            <div class="fs-4 fw-bold">₹{{ number_format($stats['total_payable'],0) }}</div><div class="small">Total Payable</div>
        </div>
    </div>
</div>

@if($pending->count())
<div class="alert alert-warning d-flex align-items-center gap-2">
    <i class="fas fa-exclamation-triangle fa-lg"></i>
    <span><strong>{{ $pending->count() }} staff</strong> have not had payroll generated for {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}.</span>
</div>
@endif

{{-- PAYROLL TABLE --}}
<div class="card">
    <div class="card-header fw-semibold">💰 {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }} — Payroll
        <span class="badge bg-primary ms-2">{{ $payrolls->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Employee</th>
                        <th class="text-end">Basic</th>
                        <th class="text-end">Earnings</th>
                        <th class="text-end">Deductions</th>
                        <th class="text-end fw-bold">Net Salary</th>
                        <th class="text-center">Attendance</th>
                        <th class="text-center">Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $p)
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $p->staff->full_name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $p->staff->designation }} · {{ $p->staff->employee_id }}</div>
                        </td>
                        <td class="text-end small">₹{{ number_format($p->basic_salary,0) }}</td>
                        <td class="text-end small text-success">+₹{{ number_format($p->total_earnings,0) }}</td>
                        <td class="text-end small text-danger">-₹{{ number_format($p->total_deductions,0) }}</td>
                        <td class="text-end fw-bold text-primary">₹{{ number_format($p->net_salary,0) }}</td>
                        <td class="text-center">
                            <span class="small">{{ $p->present_days }}/{{ $p->working_days }}d · {{ $p->leave_days }}L</span>
                        </td>
                        <td class="text-center">
                            @if($p->status === 'paid')
                                <span class="paid-badge">✅ Paid</span>
                            @elseif($p->status === 'hold')
                                <span class="hold-badge">🔒 Hold</span>
                            @else
                                <span class="pending-badge">⏳ Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($p->status !== 'paid')
                                <button class="btn btn-xs btn-sm bg-success-light" onclick="markPaid('{{ $p->id }}','{{ $p->staff->full_name }}')" title="Mark Paid">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <a href="{{ route('hr.payroll.payslip', $p->id) }}" class="btn btn-xs btn-sm bg-info-light" title="Payslip" target="_blank">
                                    <i class="fas fa-file-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">
                        <i class="fas fa-money-check-alt fa-2x mb-2 d-block opacity-25"></i>
                        No payroll generated yet for this period. Click <strong>Generate Payroll</strong> above.
                    </td></tr>
                    @endforelse
                </tbody>
                @if($payrolls->count())
                <tfoot class="bg-light">
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Grand Total:</td>
                        <td class="text-end fw-bold text-primary">₹{{ number_format($payrolls->sum('net_salary'),0) }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- MARK PAID MODAL --}}
<div class="modal fade" id="paidModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title">Mark as Paid</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="paidForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p id="paidName" class="fw-bold mb-3"></p>
                    <div class="mb-2">
                        <label class="form-label small">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Payment Mode</label>
                        <select name="payment_mode" class="form-select form-select-sm">
                            <option value="bank">Bank Transfer</option>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control form-control-sm" placeholder="Optional">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Remarks</label>
                        <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-success btn-sm">✅ Mark Paid</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markPaid(id, name) {
    document.getElementById('paidName').textContent = '💰 ' + name;
    document.getElementById('paidForm').action = '{{ url("hr/payroll") }}/' + id + '/paid';
    new bootstrap.Modal(document.getElementById('paidModal')).show();
}
</script>
@endpush
