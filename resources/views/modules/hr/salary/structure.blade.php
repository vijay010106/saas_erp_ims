@extends('layouts.app')
@section('title', 'Salary Structure — {{ $staff->full_name }}')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Salary Structure</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">Staff</a></li>
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.show', $staff->id) }}">{{ $staff->full_name }}</a></li>
                <li class="breadcrumb-item active">Salary Structure</li>
            </ul>
        </div>
        <div class="col-auto">
            <a href="{{ route('hr.salary.components') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-cogs me-1"></i> Manage Components</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STAFF INFO --}}
<div class="card mb-3 border-primary">
    <div class="card-body d-flex align-items-center gap-3">
        <img src="{{ $staff->photo ? asset('storage/'.$staff->photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="rounded-circle" style="width:50px;height:50px;object-fit:cover">
        <div>
            <div class="fw-bold fs-6">{{ $staff->full_name }}</div>
            <div class="text-muted small">{{ $staff->designation }} · {{ $staff->department }} · {{ $staff->employee_id }}</div>
        </div>
        <div class="ms-auto text-end">
            <div class="text-muted small">Basic Salary</div>
            <div class="fs-5 fw-bold text-primary">₹{{ number_format($staff->basic_salary, 0) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- FORM --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header fw-semibold">💰 Assign Components</div>
            <form action="{{ route('hr.salary.structure.save', $staff->id) }}" method="POST">
                @csrf
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table border-0 mb-0">
                            <thead class="student-thread">
                                <tr>
                                    <th>Component</th>
                                    <th class="text-center">Type</th>
                                    <th>Default Value</th>
                                    <th>Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($components as $c)
                                @php $existing = $structure->firstWhere('component_id', $c->id); @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold small">{{ $c->name }}</div>
                                        @if($c->description)<div class="text-muted" style="font-size:.7rem">{{ $c->description }}</div>@endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $c->type === 'earning' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $c->type === 'earning' ? '+' : '−' }} {{ ucfirst($c->type) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $c->is_percentage ? $c->value.'% of ₹'.number_format($staff->basic_salary,0) : '₹'.number_format($c->value,0) }}
                                        @if($c->is_percentage)
                                            <br><span class="text-primary small fw-bold">= ₹{{ number_format($staff->basic_salary * $c->value / 100, 0) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width:130px">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="components[{{ $c->id }}]"
                                                   class="form-control"
                                                   value="{{ $existing ? $existing->amount : ($c->is_percentage ? round($staff->basic_salary * $c->value / 100, 0) : $c->value) }}"
                                                   min="0" step="1" placeholder="0">
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">
                                    No components found. <a href="{{ route('hr.salary.components') }}">Add components first →</a>
                                </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($components->count())
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Structure</button>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- SUMMARY --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header fw-semibold">📊 Salary Summary</div>
            <div class="card-body">
                <table class="table table-sm border-0">
                    <tbody>
                        <tr>
                            <td class="fw-semibold">Basic Salary</td>
                            <td class="text-end text-primary fw-bold">₹{{ number_format($staff->basic_salary, 0) }}</td>
                        </tr>
                        @php $totalEarnings = 0; $totalDeductions = 0; @endphp
                        @foreach($structure as $ss)
                        @php
                            $t = optional($ss->component)->type;
                            $amt = $ss->amount;
                            if ($t === 'earning') $totalEarnings += $amt;
                            else $totalDeductions += $amt;
                        @endphp
                        <tr>
                            <td class="small">{{ optional($ss->component)->name }}</td>
                            <td class="text-end small {{ $t==='earning'?'text-success':'text-danger' }}">
                                {{ $t==='earning' ? '+' : '−' }}₹{{ number_format($amt, 0) }}
                            </td>
                        </tr>
                        @endforeach
                        @if($structure->count())
                        <tr class="border-top">
                            <td class="fw-semibold">Total Earnings (incl. basic)</td>
                            <td class="text-end text-success fw-bold">₹{{ number_format($staff->basic_salary + $totalEarnings, 0) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Total Deductions</td>
                            <td class="text-end text-danger fw-bold">−₹{{ number_format($totalDeductions, 0) }}</td>
                        </tr>
                        <tr class="bg-primary-subtle border-top border-2">
                            <td class="fw-bold">Net Salary</td>
                            <td class="text-end fw-bold text-primary fs-5">₹{{ number_format($staff->basic_salary + $totalEarnings - $totalDeductions, 0) }}</td>
                        </tr>
                        @else
                        <tr><td colspan="2" class="text-center text-muted small">No components assigned yet.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
