@extends('layouts.app')

@section('title', 'Scholarships & Discounts')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Scholarships & Discounts</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('fees.structures.index') }}">Fees</a></li>
                <li class="breadcrumb-item active">Scholarships</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newScholarshipModal"><i class="fas fa-plus me-1"></i> New Scholarship</button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row">
    @forelse($scholarships as $s)
    <div class="col-md-4 mb-3">
        <div class="card h-100" style="border-left: 4px solid {{ $s->is_active ? '#28a745' : '#aaa' }};">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h6 class="fw-bold mb-1">{{ $s->name }}</h6>
                    <span class="badge {{ $s->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <div class="fs-3 fw-bold text-primary my-2">
                    @if($s->type === 'percentage')
                        {{ $s->value }}%
                    @else
                        ₹{{ number_format($s->value, 2) }}
                    @endif
                </div>
                <small class="text-muted">{{ ucfirst($s->type) }} discount</small>
                @if($s->description)
                    <p class="small text-muted mt-1 mb-0">{{ $s->description }}</p>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-end border-0 bg-transparent">
                <form action="{{ route('fees.scholarships.destroy', $s->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this scholarship?')"><i class="feather-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">No scholarships defined yet. Click "New Scholarship" to create one.</div></div></div>
    @endforelse
</div>

{{-- New Scholarship Modal --}}
<div class="modal fade" id="newScholarshipModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white"><h5 class="modal-title">New Scholarship / Discount</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form action="{{ route('fees.scholarships.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Merit Scholarship, Staff Concession" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (₹)</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Value <span class="text-danger">*</span></label>
                            <input type="number" name="value" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="text-end"><button class="btn btn-primary">Create Scholarship</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
