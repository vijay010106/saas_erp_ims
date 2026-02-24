@extends('layouts.app')

@section('title', 'Edit School - ' . $school->name)

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Edit School: {{ $school->name }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.schools.index') }}">Schools</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp">
            <a href="{{ route('superadmin.schools.index') }}" class="btn btn-outline-primary"><i class="fas fa-arrow-left"></i> Back to List</a>
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('superadmin.schools.update', $school) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="form-title"><span>Update Profile & Billing</span></h5>
                        </div>

                        <div class="col-12 col-sm-4">
                            <div class="form-group local-forms">
                                <label>School Name <span class="login-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $school->name) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-4">
                            <div class="form-group local-forms">
                                <label>Account Status</label>
                                <select name="status" class="form-control select">
                                    <option value="active" {{ $school->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="trial" {{ $school->status === 'trial' ? 'selected' : '' }}>Trial</option>
                                    <option value="suspended" {{ $school->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="inactive" {{ $school->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-sm-4">
                            <div class="form-group local-forms">
                                <label>Subscription Plan <span class="login-danger">*</span></label>
                                <select name="plan_id" class="form-control select" required>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}" {{ $school->plan_id == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <h5 class="form-title"><span>Module Assignment (Add-ons)</span></h5>
                            <p class="text-muted text-sm mb-4">Select which feature modules should be enabled for this specific school.</p>
                            
                            <div class="row">
                                @forelse($modules as $module)
                                <div class="col-md-3 col-sm-4 col-6 mb-3">
                                    <div class="form-check form-switch custom-switch">
                                        <input class="form-check-input" type="checkbox" id="module_{{ $module->id }}" name="module_ids[]" value="{{ $module->id }}" {{ in_array($module->id, $schoolModuleIds) ? 'checked' : '' }}>
                                        <label class="form-check-label ms-2" for="module_{{ $module->id }}">
                                            {{ $module->name }}
                                            @if($module->is_beta)
                                                <span class="badge bg-warning ms-1" style="font-size: 0.6rem;">BETA</span>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <p class="text-danger">No active modules found in the system. Go to Module Management to enable them.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary">Update School Details</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
