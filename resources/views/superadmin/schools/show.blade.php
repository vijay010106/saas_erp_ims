@extends('layouts.app')

@section('title', $school->name . ' - School Details')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ $school->name }} Dashboard</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.schools.index') }}">Schools</a></li>
                <li class="breadcrumb-item active">School Details</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp d-flex align-items-center">
            
            <form action="{{ route('superadmin.schools.impersonate', $school) }}" method="POST" class="d-inline me-2">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="feather-log-in"></i> Login as School Admin
                </button>
            </form>
            
            @if($school->status === 'active')
            <form action="{{ route('superadmin.schools.update', $school) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="suspended">
                <button type="submit" class="btn btn-danger">
                  <i class="feather-alert-triangle"></i> Suspend School
                </button>
            </form>
            @else
            <form action="{{ route('superadmin.schools.update', $school) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="active">
                <button type="submit" class="btn btn-success">
                  <i class="feather-check-circle"></i> Reactivate School
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row">
    <div class="col-md-12">
        <div class="profile-header text-center mb-4 bg-white p-4 rounded shadow-sm">
            <div class="row align-items-center">
                <div class="col-auto profile-image">
                    <a href="#">
                        <img class="rounded-circle" alt="User Image" src="https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&color=716AFE&background=EEF2FF&size=100">
                    </a>
                </div>
                <div class="col ms-md-n2 profile-user-info text-start">
                    <h4 class="user-name mb-0">{{ $school->name }}</h4>
                    <h6 class="text-muted">UDISE: {{ $school->udise_code ?: 'N/A' }} | Board: {{ $school->board ?: 'N/A' }}</h6>
                    <div class="user-Location mt-2">
                        <i class="fas fa-map-marker-alt"></i> {{ isset($school->address['city']) ? $school->address['city'] : 'City' }}, {{ isset($school->address['state']) ? $school->address['state'] : 'State' }}
                    </div>
                </div>
                <div class="col-auto profile-btn d-flex align-items-center gap-3">
                    @if($school->status == 'active')
                        <span class="badge bg-success px-3 py-2 fs-6">Active</span>
                    @elseif($school->status == 'trial')
                        <span class="badge bg-info px-3 py-2 fs-6">Trial</span>
                    @elseif($school->status == 'suspended')
                        <span class="badge bg-danger px-3 py-2 fs-6">Suspended</span>
                    @else
                        <span class="badge bg-secondary px-3 py-2 fs-6">{{ ucfirst($school->status) }}</span>
                    @endif
                    <a href="{{ route('superadmin.schools.edit', $school) }}" class="btn btn-primary">
                        Edit Settings
                    </a>
                </div>
            </div>
        </div>
        
        <div class="profile-menu mb-4 bg-white rounded shadow-sm px-3">
            <ul class="nav nav-tabs nav-tabs-solid d-flex border-0" role="tablist">
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link active" data-bs-toggle="tab" href="#overview_tab"><i class="fas fa-home me-2"></i>Overview & Storage</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link" data-bs-toggle="tab" href="#admins_tab"><i class="fas fa-users-cog me-2"></i>Admin Users</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link" data-bs-toggle="tab" href="#subscription_tab"><i class="fas fa-file-invoice-dollar me-2"></i>Subscription</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link" data-bs-toggle="tab" href="#security_tab"><i class="fas fa-shield-alt me-2"></i>Security Controls</a>
                </li>
            </ul>
        </div>
        
        <div class="tab-content profile-tab-cont">
            
            <!-- Dashboard Tab -->
            <div class="tab-pane fade show active" id="overview_tab">
                <div class="row">
                    <div class="col-lg-6 d-flex">
                        <div class="card flex-fill shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0 pb-0">
                                <h5 class="card-title">Instance Details</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted fw-bold">Identification</span>
                                        <span class="text-dark font-monospace">{{ $school->slug }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted fw-bold">Active Students</span>
                                        <span class="text-dark fw-bold">120 <span class="text-muted fw-normal ms-1">/ {{ $school->plan->student_limit ?? 'N/A' }} limit</span></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted fw-bold">Total Staff / Users</span>
                                        <span class="text-dark fw-bold">45</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 d-flex">
                        <div class="card flex-fill shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0 pb-0">
                                <h5 class="card-title">Storage & Infrastructure Usage</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 text-muted">Files & Media Storage</h6>
                                        <span class="text-dark fw-bold">1.2 GB <span class="text-muted fw-normal">/ 50 GB</span></span>
                                    </div>
                                    <div class="progress progress-sm" style="height: 8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 2%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 text-muted">Relational Database Size</h6>
                                        <span class="text-dark fw-bold">24.5 MB <span class="text-muted fw-normal">/ 2 GB</span></span>
                                    </div>
                                    <div class="progress progress-sm" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 1%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Users Tab -->
            <div class="tab-pane fade" id="admins_tab">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Tenant Administrators</h5>
                        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-plus me-1"></i> Provision New Admin</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>User Name</th>
                                        <th>Email Address</th>
                                        <th>Assigned Roles</th>
                                        <th>Last Login</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img class="avatar-img rounded-circle me-3" src="https://ui-avatars.com/api/?name=Admin+User&background=random" width="30">
                                                <span class="fw-bold">Super Admin (System Generated)</span>
                                            </div>
                                        </td>
                                        <td><a href="mailto:admin@example.com">Master Admin</a></td>
                                        <td><span class="badge bg-dark">Tenant Owner</span></td>
                                        <td>2 hours ago</td>
                                        <td class="text-end">
                                            <form action="#" method="POST" class="d-inline">
                                                @csrf
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="alert('Password reset link sent to admin mail!')">
                                                    Reset Password
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscription Tab -->
            <div class="tab-pane fade" id="subscription_tab">
                <div class="row">
                    <div class="col-lg-6 d-flex">
                        <div class="card flex-fill shadow-sm border-0 bg-primary text-white">
                            <div class="card-body">
                                <h6 class="text-white-50 text-uppercase tracking-wide fw-bold mb-3">Current Active Plan</h6>
                                <h2 class="text-white fw-bold mb-1">{{ $school->plan->name ?? 'Free Tier' }}</h2>
                                <p class="mb-4">₹{{ number_format(($school->plan->price ?? 0) / 100) }} / month</p>
                                
                                <div class="row text-center border-top border-white-50 pt-3">
                                    <div class="col-6 border-end border-white-50">
                                        <p class="text-white-50 mb-1 fs-sm">Students Limit</p>
                                        <h5 class="text-white mb-0">{{ $school->plan->student_limit ?? 'Unlimited' }}</h5>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-white-50 mb-1 fs-sm">Renews On</p>
                                        <h5 class="text-white mb-0">{{ $school->subscription_end_date ? \Carbon\Carbon::parse($school->subscription_end_date)->format('F j, Y') : 'N/A' }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div class="tab-pane fade" id="security_tab">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-danger">
                            <div class="card-header bg-danger text-white">
                                <h5 class="card-title mb-0 text-white"><i class="feather-shield text-white me-2"></i>Critical Security Controls</h5>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center border-bottom pb-4 mb-4">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold text-dark mb-1">Force Logout All Users</h6>
                                        <p class="text-muted fs-sm mb-0">Immediately invalidates all active sessions for parents, teachers, and admins on this tenant.</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button class="btn btn-outline-secondary w-100" onclick="alert('All sessions invalidated!')">
                                            <i class="feather-log-out"></i> Force Logout
                                        </button>
                                    </div>
                                </div>

                                <div class="row align-items-center border-bottom pb-4 mb-4">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold text-dark mb-1">Purge Tenant Cache</h6>
                                        <p class="text-muted fs-sm mb-0">Clears Redis/File cache specific to this tenant database only.</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button class="btn btn-outline-warning text-dark w-100" onclick="alert('Cache purged!')">
                                            <i class="feather-trash-2"></i> Purge Cache
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="row align-items-center pb-2">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold text-danger mb-1">Blacklist School Domain</h6>
                                        <p class="text-muted fs-sm mb-0">Completely block HTTP access to the school domain. Returns 403 Forbidden to all users.</p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <form action="{{ route('superadmin.schools.update', $school) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="blacklisted">
                                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to blacklist this school network?');">
                                                <i class="feather-x-octagon"></i> Blacklist School
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
