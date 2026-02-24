@extends('layouts.app')

@section('title', 'All Schools')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Schools</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Control Tower</a></li>
                <li class="breadcrumb-item active">Schools</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp">
            <a href="{{ route('superadmin.schools.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New School</a>
        </div>
    </div>
</div>
<!-- /Page Header -->

<!-- Search & Filter Card -->
<div class="card bg-white mt-4 border-0 shadow-sm">
    <div class="card-body pb-0">
        <form action="{{ route('superadmin.schools.index') }}" method="GET">
            <input type="hidden" name="view" value="{{ request('view', 'list') }}">
            <div class="row align-items-end">
                <div class="col-md-3 mb-3">
                    <label class="form-label text-muted fs-sm">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0" placeholder="School Name or UDISE...">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label text-muted fs-sm">Status</label>
                    <select name="status" class="form-select bg-light border-0">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="trial" {{ request('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="blacklisted" {{ request('status') == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label text-muted fs-sm">Subscription Plan</label>
                    <select name="plan_id" class="form-select bg-light border-0">
                        <option value="all">All Plans</option>
                        @foreach($plans ?? [] as $plan)
                            <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label text-muted fs-sm">State</label>
                    <input type="text" name="state" value="{{ request('state') }}" class="form-control bg-light border-0" placeholder="e.g. Maharashtra">
                </div>
                <div class="col-md-3 d-flex align-items-end mb-3 gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-filter"></i> Apply</button>
                    <a href="{{ route('superadmin.schools.index', ['view' => request('view')]) }}" class="btn btn-outline-secondary"><i class="fas fa-sync"></i> Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- View Toggles -->
<div class="d-flex justify-content-end mb-3">
    <div class="btn-group shadow-sm">
        <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}" class="btn btn-{{ request('view', 'list') == 'list' ? 'primary' : 'white' }}"><i class="fas fa-list"></i> List View</a>
        <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" class="btn btn-{{ request('view') == 'grid' ? 'primary' : 'white' }}"><i class="fas fa-th-large"></i> Grid View</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
  <strong>Success!</strong> {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<form action="{{ route('superadmin.schools.status.update') }}" method="POST" id="bulkActionForm">
    @csrf
    
    @if(request('view', 'list') == 'list')
    <!-- LIST VIEW -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card card-table shadow-sm border-0">
                <div class="card-body">
                    <!-- Bulk Actions Toolbar -->
                    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-sm fw-bold text-muted">Bulk Actions:</span>
                            <select name="status" class="form-select form-select-sm w-auto border-0 shadow-sm" required>
                                <option value="">Select Action</option>
                                <option value="active">Activate</option>
                                <option value="suspended">Suspend</option>
                                <option value="blacklisted">Blacklist</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-dark" onclick="return confirm('Apply bulk action?');">Apply</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-center mb-0 datatable">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>School Details</th>
                                    <th>Domain</th>
                                    <th>Plan</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schools as $school)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="school_ids[]" value="{{ $school->id }}" class="form-check-input school-cb">
                                    </td>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a href="{{ route('superadmin.schools.show', $school) }}" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&color=7F9CF5&background=EBF4FF" alt="User Image"></a>
                                            <a href="{{ route('superadmin.schools.show', $school) }}">{{ $school->name }} <span class="d-block text-muted fs-xs mt-1">UDISE: {{ $school->udise_code ?: 'N/A' }}</span></a>
                                        </h2>
                                    </td>
                                    <td>
                                        <a href="http://{{ $school->tenant?->domains->first()?->domain ?? '' }}" target="_blank" class="text-primary fs-sm text-decoration-none">
                                            {{ $school->tenant?->domains->first()?->domain ?? 'Unmapped' }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark shadow-sm">{{ $school->plan?->name ?? 'Free Tier' }}</span>
                                    </td>
                                    <td>
                                        @if($school->status == 'active')
                                            <span class="badge bg-success-light text-success shadow-sm">Active</span>
                                        @elseif($school->status == 'trial')
                                            <span class="badge bg-info-light text-info shadow-sm">Trial</span>
                                        @elseif($school->status == 'suspended')
                                            <span class="badge bg-danger-light text-danger shadow-sm">Suspended</span>
                                        @else
                                            <span class="badge bg-secondary-light text-secondary shadow-sm">{{ ucfirst($school->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('superadmin.schools.show', $school) }}" class="btn btn-sm text-primary bg-light me-2 rounded-circle shadow-sm" data-bs-toggle="tooltip" title="View Details">
                                            <i class="feather-eye"></i>
                                        </a>
                                        <a href="{{ route('superadmin.schools.edit', $school) }}" class="btn btn-sm text-danger bg-light rounded-circle shadow-sm" data-bs-toggle="tooltip" title="Edit School">
                                            <i class="feather-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No schools match your search parameters.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- GRID VIEW -->
    <div class="row">
        @forelse($schools as $school)
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 d-flex">
            <div class="card flex-fill shadow-sm border-0 position-relative hover-shadow transition-all mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 text-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&color=716AFE&background=EEF2FF&size=80" class="rounded-circle shadow-sm mb-3">
                    <h5 class="card-title mb-1 text-truncate" title="{{ $school->name }}">{{ $school->name }}</h5>
                    <p class="text-muted fs-sm mb-0">UDISE: {{ $school->udise_code ?: 'N/A' }}</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 bg-light p-2 rounded">
                        <span class="text-muted fs-xs fw-bold">PLAN</span>
                        <span class="fs-xs fw-bold text-dark">{{ $school->plan->name ?? 'Free Tier' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 bg-light p-2 rounded">
                        <span class="text-muted fs-xs fw-bold">STATUS</span>
                        <span class="fs-xs fw-bold {{ $school->status == 'active' ? 'text-success' : 'text-danger' }}">{{ strtoupper($school->status) }}</span>
                    </div>
                    <div class="text-center mb-3">
                        <a href="http://{{ $school->tenant->domains->first()?->domain ?? '' }}" target="_blank" class="text-primary fs-sm fw-medium text-decoration-none">
                            <i class="fas fa-external-link-alt me-1"></i> Open Portal
                        </a>
                    </div>
                </div>
                <div class="card-footer bg-white border-top text-center d-flex justify-content-between">
                    <a href="{{ route('superadmin.schools.show', $school) }}" class="btn btn-sm btn-outline-primary w-100 me-2">Profile</a>
                    <a href="{{ route('superadmin.schools.edit', $school) }}" class="btn btn-sm btn-outline-secondary w-100">Settings</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted bg-white shadow-sm rounded">
            <i class="fas fa-university fa-3x mb-3 text-light"></i>
            <h5>No schools match your search parameters.</h5>
        </div>
        @endforelse
    </div>
    @endif
</form>
                <div class="mt-4">
                    {{ $schools->links('pagination::bootstrap-4') }}
                </div>
@endsection
