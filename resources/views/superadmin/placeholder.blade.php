@extends('layouts.app')

@section('title', 'Feature Under Development')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ $featureName ?? 'Feature Under Development' }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard.index') }}">Control Tower</a></li>
                <li class="breadcrumb-item active">Coming Soon</li>
            </ul>
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row w-100 justify-content-center align-items-center mt-5">
    <div class="col-8 text-center text-muted mt-5">
        <i class="feather-tool fa-5x mb-4 text-primary opacity-50"></i>
        <h2>Under Construction</h2>
        <p class="lead">The <strong>{{ $featureName ?? 'requested' }}</strong> module is currently being built and will be available in an upcoming release.</p>
        <a href="{{ route('superadmin.dashboard.index') }}" class="btn btn-primary mt-3"><i class="fas fa-arrow-left me-2"></i> Return to Dashboard</a>
    </div>
</div>

@endsection
