@extends('layouts.app')

@section('title', 'School Details')

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">School Details</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}">Schools</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ul>
            </div>
            <div class="col-auto text-end float-end ms-auto">
                <form action="{{ route('super-admin.schools.suspend', $school->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to suspend this school?');">
                        <i class="feather-pause-circle"></i> Suspend School
                    </button>
                </form>
                <form action="{{ route('super-admin.schools.force-logout', $school->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-info text-white" onclick="return confirm('Disconnect all connected users for this school?');">
                        <i class="feather-log-out"></i> Force Logout All Users
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Overview: {{ $school->name }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><strong>Tenant ID:</strong> {{ $school->tenant_id }}</li>
                                <li class="mb-2"><strong>Subdomain/Slug:</strong> {{ $school->slug }}</li>
                                <li class="mb-2"><strong>Status:</strong> 
                                    <span class="badge {{ match($school->status) { 'active' => 'bg-success', 'suspended' => 'bg-warning', 'blacklisted' => 'bg-dark', 'expired' => 'bg-danger', default => 'bg-info' } }}">
                                        {{ ucfirst($school->status) }}
                                    </span>
                                </li>
                                <li class="mb-2"><strong>Board:</strong> {{ $school->board ?? 'N/A' }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><strong>UDISE Code:</strong> {{ $school->udise_code ?? 'N/A' }}</li>
                                <li class="mb-2"><strong>GST Number:</strong> {{ $school->gst_number ?? 'N/A' }}</li>
                                <li class="mb-2"><strong>City:</strong> {{ $school->address['city'] ?? 'N/A' }}</li>
                                <li class="mb-2"><strong>State:</strong> {{ $school->address['state'] ?? 'N/A' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Reset Admin Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('super-admin.schools.reset-password', $school->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label>New Password</label>
                                <input type="password" name="password" class="form-control" required minlength="8">
                            </div>
                            <div class="col-md-4">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Subscription Details</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Plan:</strong> {{ $school->plan?->name ?? 'Free/Trial' }}</li>
                        <li class="mb-2"><strong>End Date:</strong> {{ $school->subscription_end_date ? $school->subscription_end_date->format('d M Y') : 'N/A' }}</li>
                        <li class="mb-2"><strong>Active Users Count:</strong> {{ \App\Models\User::where('tenant_id', $school->tenant_id)->count() }}</li>
                        <li class="mb-2"><strong>Storage Usage:</strong> N/A (Feature pending)</li>
                        <li class="mb-2"><strong>Database Size:</strong> Shared DB</li>
                    </ul>
                    <hr>
                    <a href="#" class="btn btn-outline-primary w-100">
                        <i class="feather-user-check"></i> Login as School Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
