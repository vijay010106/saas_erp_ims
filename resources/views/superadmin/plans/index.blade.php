@extends('layouts.app')

@section('title', 'Subscription Plans')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Plans & Pricing</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Control Tower</a></li>
                <li class="breadcrumb-item active">Subscription Plans</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp">
            <a href="{{ route('superadmin.plans.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Create New Plan</a>
        </div>
    </div>
</div>
<!-- /Page Header -->

<!-- Search Filter -->
<div class="card">
    <div class="card-body pb-0">
        <form action="{{ route('superadmin.plans.index') }}" method="GET">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label">Search Plans</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by plan name...">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Plans</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Success!</strong> {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    @forelse($plans as $plan)
    <div class="col-12 col-md-6 col-lg-4 d-flex">
        <div class="card flex-fill {{ $plan->name === 'Premium' ? 'border-primary shadow-sm' : '' }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $plan->name }}</h5>
                @if($plan->status == 'active')
                    <span class="badge badge-success bg-success">Active</span>
                @else
                    <span class="badge badge-danger bg-danger">Inactive</span>
                @endif
            </div>
            <div class="card-body text-center">
                <h3 class="fw-bold mb-1">₹ {{ number_format($plan->price / 100, 2) }}</h3>
                <p class="text-muted mb-4">per {{ $plan->duration_type }}</p>

                <p class="text-start">{{ $plan->description ?? 'No description provided.' }}</p>
                
                <ul class="list-group list-group-flush text-start mb-4">
                    <li class="list-group-item px-0"><i class="fas fa-check text-success me-2"></i> {{ number_format($plan->student_limit) }} Students</li>
                    <li class="list-group-item px-0"><i class="fas fa-check text-success me-2"></i> {{ number_format($plan->teacher_limit) }} Teachers</li>
                    <li class="list-group-item px-0"><i class="fas fa-check text-success me-2"></i> {{ number_format($plan->storage_limit) }} MB Storage</li>
                    <li class="list-group-item px-0"><i class="fas fa-check text-success me-2"></i> {{ number_format($plan->sms_credits) }} SMS Credits</li>
                </ul>

                <a href="{{ route('superadmin.plans.edit', $plan) }}" class="btn btn-outline-primary w-100 mb-2">Edit Plan Settings</a>
                
                @if($plan->schools()->count() == 0)
                <form action="{{ route('superadmin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plan?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Delete Plan</button>
                </form>
                @else
                <button type="button" class="btn btn-outline-secondary w-100 disabled" title="Cannot delete because schools are using this plan." disabled>In Use ({{ $plan->schools()->count() }} Schools)</button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            No subscription plans found. Please <a href="{{ route('superadmin.plans.create') }}">create a new plan</a> to get started.
        </div>
    </div>
    @endforelse
</div>

<div class="row">
    <div class="col-12">
        {{ $plans->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection
