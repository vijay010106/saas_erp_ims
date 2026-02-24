@extends('layouts.app')

@section('title', 'Schools Management')

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Schools</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.admin') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Schools</li>
                </ul>
            </div>
            <div class="col-auto text-end float-end ms-auto">
                <a href="{{ route('super-admin.schools.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters and Search -->
    <div class="student-group-form">
        <form action="{{ route('super-admin.schools.index') }}" method="GET">
            <input type="hidden" name="view" value="{{ $viewType }}">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by School Name / Code" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="form-group">
                        <select class="form-control" name="status">
                            <option value="">Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="trial" {{ request('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="blacklisted" {{ request('status') == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="form-group">
                        <select class="form-control" name="plan_id">
                            <option value="">All Plans</option>
                            <!-- Typically, you'd pass $plans to the view from controller to populate this -->
                            @if(isset($plans))
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="form-group">
                        <input type="text" name="state" class="form-control" placeholder="State" value="{{ request('state') }}">
                    </div>
                </div>
                <!-- View Toggle Buttons -->
                <div class="col-lg-1 col-md-6">
                    <div class="form-group text-center">
                        <div class="btn-group" role="group">
                            <button type="submit" name="view" value="list" class="btn {{ $viewType == 'list' ? 'btn-primary' : 'btn-outline-primary' }}"><i class="fas fa-list"></i></button>
                            <button type="submit" name="view" value="grid" class="btn {{ $viewType == 'grid' ? 'btn-primary' : 'btn-outline-primary' }}"><i class="fas fa-th"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="search-student-btn">
                        <button type="btn" class="btn btn-primary">Search</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bulk Actions (Placeholder for JS logic) -->
    <div class="row align-items-center mb-4">
        <div class="col">
            <select class="form-select form-control d-inline-block w-auto" id="bulk-action-select">
                <option value="">Bulk Actions</option>
                <option value="suspend">Suspend Selected</option>
                <option value="activate">Activate Selected</option>
                <option value="delete">Delete Selected</option>
            </select>
            <button class="btn btn-primary" id="apply-bulk-action">Apply</button>
        </div>
    </div>

    @if($viewType == 'grid')
        <!-- Grid View -->
        <div class="row">
            @forelse($schools as $school)
                <div class="col-md-4 col-sm-6 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <a href="{{ route('super-admin.schools.show', $school->id) }}">{{ $school->name }}</a>
                            </h5>
                            <span class="badge {{ match($school->status) { 'active' => 'bg-success', 'suspended' => 'bg-warning', 'blacklisted' => 'bg-dark', 'expired' => 'bg-danger', default => 'bg-info' } }}">{{ ucfirst($school->status) }}</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Code: <strong>{{ $school->udise_code ?? 'N/A' }}</strong></p>
                            <p class="card-text">Plan: <strong>{{ $school->plan?->name ?? 'No Plan' }}</strong></p>
                            <p class="card-text">Valid Till: <strong>{{ $school->subscription_end_date ? $school->subscription_end_date->format('d M Y') : 'N/A' }}</strong></p>
                            <a href="{{ route('super-admin.schools.show', $school->id) }}" class="btn btn-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">No schools found.</div></div>
            @endforelse
        </div>
    @else
        <!-- List View -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                                <thead class="student-thread">
                                    <tr>
                                        <th>
                                            <div class="form-check check-tables">
                                                <input class="form-check-input" type="checkbox" id="selectAll">
                                            </div>
                                        </th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Status</th>
                                        <th>Current Plan</th>
                                        <th>Subscription End</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($schools as $school)
                                        <tr>
                                            <td>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input school-checkbox" type="checkbox" value="{{ $school->id }}">
                                                </div>
                                            </td>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a href="{{ route('super-admin.schools.show', $school->id) }}">{{ $school->name }}</a>
                                                </h2>
                                            </td>
                                            <td>{{ $school->udise_code ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge {{ match($school->status) { 'active' => 'bg-success', 'suspended' => 'bg-warning', 'blacklisted' => 'bg-dark', 'expired' => 'bg-danger', default => 'bg-info' } }}">
                                                    {{ ucfirst($school->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $school->plan?->name ?? 'No Plan' }}</td>
                                            <td>{{ $school->subscription_end_date ? $school->subscription_end_date->format('d M Y') : 'N/A' }}</td>
                                            <td class="text-end">
                                                <div class="actions">
                                                    <a href="{{ route('super-admin.schools.show', $school->id) }}" class="btn btn-sm bg-success-light me-2">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    {{--
                                                    <a href="{{ route('super-admin.schools.edit', $school->id) }}" class="btn btn-sm bg-danger-light">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    --}}
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center">No schools found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $schools->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
