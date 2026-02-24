@extends('layouts.app')
@section('title', 'Salary Components')

@push('styles')
<style>
.comp-card { border-radius: 10px; border: 2px solid #e8eeff; padding: 12px 16px; margin-bottom: 8px; transition:.2s; }
.comp-card:hover { border-color: #3D5EE1; box-shadow: 0 2px 8px rgba(61,94,225,.1); }
.comp-earn { border-left: 4px solid #28a745; }
.comp-ded  { border-left: 4px solid #dc3545; }
.comp-icon { width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Salary Components</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Salary Components</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('hr.payroll') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-money-check-alt me-1"></i> Payroll</a>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addComponentModal">
                <i class="fas fa-plus me-1"></i> Add Component
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="alert alert-info d-flex gap-2 align-items-start mb-3">
    <i class="fas fa-info-circle mt-1"></i>
    <div>
        <strong>Salary Components</strong> define the earnings (HRA, DA, Bonus) and deductions (PF, TDS, ESI) applied to all staff salaries.
        These are then assigned per-staff on the <a href="{{ route('hr.staff.index') }}">Salary Structure</a> page.
    </div>
</div>

<div class="row g-4">
    {{-- EARNINGS --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white fw-semibold">
                <i class="fas fa-plus-circle me-2"></i>Earnings
                <span class="badge bg-white text-success ms-2">{{ $components->where('type','earning')->count() }}</span>
            </div>
            <div class="card-body">
                @forelse($components->where('type','earning') as $c)
                <div class="comp-card comp-earn d-flex align-items-center gap-3">
                    <div class="comp-icon bg-success-light text-success">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $c->name }}</div>
                        <div class="small text-muted">
                            {{ $c->is_percentage ? $c->value.'% of Basic' : '₹'.number_format($c->value,0).' fixed' }}
                        </div>
                        @if($c->description)<div class="small text-muted fst-italic">{{ $c->description }}</div>@endif
                    </div>
                    <span class="badge {{ $c->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $c->is_active ? 'Active' : 'Inactive' }}</span>
                    <form action="{{ route('hr.salary.components.destroy', $c->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete {{ $c->name }}?')">
                            <i class="feather-trash"></i>
                        </button>
                    </form>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-plus-circle fa-2x mb-2 d-block opacity-25"></i>
                    No earning components yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- DEDUCTIONS --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white fw-semibold">
                <i class="fas fa-minus-circle me-2"></i>Deductions
                <span class="badge bg-white text-danger ms-2">{{ $components->where('type','deduction')->count() }}</span>
            </div>
            <div class="card-body">
                @forelse($components->where('type','deduction') as $c)
                <div class="comp-card comp-ded d-flex align-items-center gap-3">
                    <div class="comp-icon bg-danger-light text-danger">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $c->name }}</div>
                        <div class="small text-muted">
                            {{ $c->is_percentage ? $c->value.'% of Basic' : '₹'.number_format($c->value,0).' fixed' }}
                        </div>
                        @if($c->description)<div class="small text-muted fst-italic">{{ $c->description }}</div>@endif
                    </div>
                    <span class="badge {{ $c->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $c->is_active ? 'Active' : 'Inactive' }}</span>
                    <form action="{{ route('hr.salary.components.destroy', $c->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete {{ $c->name }}?')">
                            <i class="feather-trash"></i>
                        </button>
                    </form>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-minus-circle fa-2x mb-2 d-block opacity-25"></i>
                    No deduction components yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- COMMON PRESETS GUIDE --}}
<div class="card mt-3 border-info">
    <div class="card-header bg-info text-white fw-semibold small"><i class="fas fa-lightbulb me-2"></i>Common Salary Components Reference</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <h6 class="text-success">Typical Earnings</h6>
                <div class="table-responsive">
                    <table class="table table-sm border-0">
                        <thead><tr><th>Component</th><th>Typical Value</th></tr></thead>
                        <tbody>
                            <tr><td>HRA (House Rent Allowance)</td><td>40–50% of Basic</td></tr>
                            <tr><td>DA (Dearness Allowance)</td><td>10–30% of Basic</td></tr>
                            <tr><td>TA (Transport Allowance)</td><td>₹800–₹3,200 fixed</td></tr>
                            <tr><td>Medical Allowance</td><td>₹1,250 fixed</td></tr>
                            <tr><td>Special Allowance</td><td>Variable</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="text-danger">Typical Deductions</h6>
                <div class="table-responsive">
                    <table class="table table-sm border-0">
                        <thead><tr><th>Component</th><th>Typical Value</th></tr></thead>
                        <tbody>
                            <tr><td>PF (Provident Fund)</td><td>12% of Basic</td></tr>
                            <tr><td>ESI (Employee State Insurance)</td><td>0.75% of Gross</td></tr>
                            <tr><td>TDS (Income Tax)</td><td>Per slab</td></tr>
                            <tr><td>Professional Tax</td><td>₹200 fixed</td></tr>
                            <tr><td>Loan Recovery</td><td>Variable</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ADD COMPONENT MODAL --}}
<div class="modal fade" id="addComponentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add Salary Component</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.salary.components.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Component Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. HRA, PF, Transport Allowance">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeEarning" value="earning" checked>
                                <label class="form-check-label text-success fw-bold" for="typeEarning">+ Earning</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeDeduction" value="deduction">
                                <label class="form-check-label text-danger fw-bold" for="typeDeduction">− Deduction</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="isPctToggle" name="is_percentage" value="1" onchange="togglePct(this)">
                            <label class="form-check-label" for="isPctToggle">Calculate as % of Basic Salary</label>
                        </div>
                        <div class="input-group">
                            <input type="number" name="value" class="form-control" required min="0" step="0.01" placeholder="Enter amount or percentage">
                            <span class="input-group-text" id="pctSuffix">₹</span>
                        </div>
                        <div class="form-text" id="pctHint">Enter a fixed rupee amount.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-muted small">(optional)</span></label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. Employer's PF contribution at 12%">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Component</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePct(el) {
    const suffix = document.getElementById('pctSuffix');
    const hint   = document.getElementById('pctHint');
    if (el.checked) {
        suffix.textContent = '%';
        hint.textContent   = 'Enter percentage of basic salary (e.g. 12 for 12%).';
    } else {
        suffix.textContent = '₹';
        hint.textContent   = 'Enter a fixed rupee amount.';
    }
}
</script>
@endpush
