@extends('layouts.app')

@section('title', 'Subscription Details - ' . ($subscription->school->name ?? 'Unknown'))

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Subscription Details: {{ $subscription->school->name ?? 'Unknown School' }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.subscriptions.index') }}">Subscriptions</a></li>
                <li class="breadcrumb-item active">View Details</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp">
            <a href="{{ route('superadmin.subscriptions.index') }}" class="btn btn-outline-primary"><i class="fas fa-arrow-left"></i> Back to Subscriptions</a>
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row">
    <!-- Payment & Plan Status Column -->
    <div class="col-lg-8 col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Subscription Information</h5>
                @if($subscription->status == 'active')
                    <span class="badge badge-success px-3 py-2">ACTIVE</span>
                @elseif($subscription->status == 'trialing')
                    <span class="badge badge-warning px-3 py-2">TRIALING</span>
                @elseif($subscription->status == 'canceled')
                    <span class="badge badge-danger px-3 py-2">CANCELED</span>
                @elseif($subscription->status == 'past_due')
                    <span class="badge badge-danger px-3 py-2">PAST DUE</span>
                @else
                    <span class="badge badge-secondary px-3 py-2">{{ strtoupper($subscription->status) }}</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted">Assigned Plan</h6>
                        <h4 class="text-primary fw-bold">{{ $subscription->plan->name ?? 'None' }}</h4>
                        <p class="mb-0 text-dark">{{ number_format(($subscription->plan->price ?? 0) / 100, 2) }} {{ strtoupper($subscription->plan->currency ?? 'INR') }} / {{ ucfirst($subscription->plan->interval ?? 'monthly') }}</p>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted">Associated School (Tenant)</h6>
                        <a href="{{ route('superadmin.schools.show', $subscription->school_id) }}" class="h5 fw-bold text-dark text-decoration-none">
                            <i class="feather-external-link text-primary me-2"></i>{{ $subscription->school->name ?? 'Unknown' }}
                        </a>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted">Billing Cycle Start</h6>
                        <p class="h6 mb-0">{{ $subscription->starts_at ? \Carbon\Carbon::parse($subscription->starts_at)->format('d F Y, g:i A') : 'N/A' }}</p>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted">Next Renewal / Expiry</h6>
                        <p class="h6 mb-0">{{ $subscription->ends_at ? \Carbon\Carbon::parse($subscription->ends_at)->format('d F Y, g:i A') : 'N/A' }}</p>
                        @if($subscription->ends_at && \Carbon\Carbon::parse($subscription->ends_at)->isPast())
                            <span class="text-danger small fw-bold"><i class="fas fa-exclamation-circle"></i> Service is currently overdue</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Transaction History Placeholder -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Recent Invoices & Transactions</h5>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-receipt fa-4x text-muted mb-3 opacity-25"></i>
                <h5 class="text-muted">No transactions recorded yet</h5>
                <p class="text-muted small">Once billing processes occur, invoices will appear here.</p>
            </div>
        </div>
    </div>

    <!-- Management Actions Column -->
    <div class="col-lg-4 col-md-12">
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0 text-white"><i class="feather-settings text-white me-2"></i> Subscription Controls</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-4">You can manually override the active status of this tenant's subscription. This immediately affects their access to the control panel.</p>
                
                <form action="{{ route('superadmin.subscriptions.update', $subscription) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group mb-4">
                        <label class="form-label fw-bold">Update Subscription Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ $subscription->status == 'active' ? 'selected' : '' }}>Active (Healthy Billing)</option>
                            <option value="trialing" {{ $subscription->status == 'trialing' ? 'selected' : '' }}>Trialing</option>
                            <option value="past_due" {{ $subscription->status == 'past_due' ? 'selected' : '' }}>Past Due (Grace Period)</option>
                            <option value="canceled" {{ $subscription->status == 'canceled' ? 'selected' : '' }}>Canceled (Restrict Access)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger w-100"><i class="fas fa-save me-2"></i> Confirm Status Change</button>
                    <small class="d-block text-center mt-3 text-muted">Warning: Changing to 'Canceled' will likely lock the school out immediately.</small>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
