@extends('layouts.app')

@section('title', 'School Status Control')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">School Status Control</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Status Control</li>
            </ul>
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row">
    <div class="col-sm-12">
        <div class="card card-table">
            <div class="card-body">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title">Bulk Status Update</h3>
                        </div>
                    </div>
                </div>
                <!-- /Page Header -->

                <!-- Search Filter -->
                <form action="{{ route('superadmin.schools.status') }}" method="GET" class="mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search by name or UDISE..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="trial" {{ request('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Search</button>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('superadmin.schools.status') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </div>
                </form>
                
                <form action="{{ route('superadmin.schools.status.update') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-4">
                            <label><strong>Change Selected To:</strong></label>
                            <select name="status" class="form-control select" required>
                                <option value="">Select Status Action</option>
                                <option value="active">Activate</option>
                                <option value="suspended">Suspend</option>
                                <option value="inactive">Mark Inactive</option>
                                <option value="trial">Extend Trial</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to change the status of these schools?');">Apply Changes</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                            <thead class="student-thread">
                                <tr>
                                    <th>
                                        <div class="form-check check-tables">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                    </th>
                                    <th>School Name</th>
                                    <th>UDISE Code</th>
                                    <th>Subdomain</th>
                                    <th>Current Plan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schools as $school)
                                <tr>
                                    <td>
                                        <div class="form-check check-tables">
                                            <input class="form-check-input school-checkbox" type="checkbox" name="school_ids[]" value="{{ $school->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a href="{{ route('superadmin.schools.show', $school) }}">{{ $school->name }}</a>
                                        </h2>
                                    </td>
                                    <td>{{ $school->udise_code ?: 'N/A' }}</td>
                                    <td>
                                        @if($school->tenant && $school->tenant->domains->first())
                                            <a href="http://{{ $school->tenant->domains->first()->domain }}" target="_blank" class="text-primary">
                                                {{ $school->tenant->domains->first()->domain }}
                                            </a>
                                        @else
                                            <span class="text-muted">No Domain</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($school->plan)
                                            <span class="badge bg-primary">{{ $school->plan->name }}</span>
                                        @else
                                            <span class="text-muted">No Plan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($school->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                        @elseif($school->status == 'suspended')
                                            <span class="badge badge-danger">Suspended</span>
                                        @elseif($school->status == 'trial')
                                            <span class="badge badge-info">Trial</span>
                                        @else
                                            <span class="badge badge-warning">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No schools found matching your criteria.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <div class="mt-4">
                    {{ $schools->links() }}
                </div>
            </div>
        </div>					
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        let checkboxes = document.querySelectorAll('.school-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>
@endsection
