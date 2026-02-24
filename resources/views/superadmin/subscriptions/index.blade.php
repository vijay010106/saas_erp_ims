@extends('layouts.app')

@section('title', 'Active Subscriptions')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Tenant Subscriptions</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Control Tower</a></li>
                <li class="breadcrumb-item active">Subscriptions</li>
            </ul>
        </div>
    </div>
</div>
<!-- /Page Header -->

<!-- Search & Filter Card -->
<div class="card">
    <div class="card-body pb-0">
        <form action="{{ route('superadmin.subscriptions.index') }}" method="GET">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label">Search School</label>
                    <input type="text" name="school" value="{{ request('school') }}" class="form-control" placeholder="Search by school name...">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Subscription Status</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="trialing" {{ request('status') == 'trialing' ? 'selected' : '' }}>Trialing</option>
                        <option value="past_due" {{ request('status') == 'past_due' ? 'selected' : '' }}>Past Due</option>
                        <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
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

<!-- Subscriptions List Table -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-table">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-center mb-0 datatable">
                        <thead>
                            <tr>
                                <th>School Name</th>
                                <th>Assigned Plan</th>
                                <th>Billing Cycle</th>
                                <th>Renewal Date</th>
                                <th>Status</th>
                                <th class="text-end">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscriptions as $sub)
                            <tr>
                                <td>
                                    <a href="{{ route('superadmin.schools.show', $sub->school_id) }}" class="fw-bold text-primary">
                                        {{ $sub->school->name ?? 'Unknown School' }}
                                    </a>
                                </td>
                                <td>{{ $sub->plan->name ?? 'N/A' }}</td>
                                <td>{{ number_format(($sub->plan->price ?? 0) / 100, 2) }} {{ strtoupper($sub->plan->currency ?? 'INR') }} / {{ ucfirst($sub->plan->interval ?? 'monthly') }}</td>
                                <td>
                                    {{ $sub->ends_at ? \Carbon\Carbon::parse($sub->ends_at)->format('d M Y') : 'N/A' }}
                                    @if($sub->ends_at && \Carbon\Carbon::parse($sub->ends_at)->isPast())
                                        <br><small class="text-danger">Overdue</small>
                                    @endif
                                </td>
                                <td>
                                    @if($sub->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($sub->status == 'trialing')
                                        <span class="badge badge-warning">Trialing</span>
                                    @elseif($sub->status == 'canceled')
                                        <span class="badge badge-danger">Canceled</span>
                                    @elseif($sub->status == 'past_due')
                                        <span class="badge badge-danger">Past Due</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($sub->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('superadmin.subscriptions.show', $sub) }}" class="btn btn-sm bg-success-light me-2">
                                        <i class="feather-eye"></i> Details
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No active subscriptions found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $subscriptions->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
