@extends('layouts.app')

@section('title', 'Create Subscription Plan')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">New Subscription Plan</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.plans.index') }}">Plans</a></li>
                <li class="breadcrumb-item active">Create Plan</li>
            </ul>
        </div>
        <div class="col-auto text-end float-end ms-auto download-grp">
            <a href="{{ route('superadmin.plans.index') }}" class="btn btn-outline-primary"><i class="fas fa-arrow-left"></i> Back to Plans</a>
        </div>
    </div>
</div>
<!-- /Page Header -->

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('superadmin.plans.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="form-title"><span>Plan Details</span></h5>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Plan Name <span class="login-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Premium Plan" required>
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Status <span class="login-danger">*</span></label>
                                <select name="status" class="form-control select">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group local-forms">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the plan features...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Pricing & Billing</span></h5>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Price (₹) <span class="login-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', 0) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Billing Interval <span class="login-danger">*</span></label>
                                <select name="duration_type" class="form-control select">
                                    <option value="monthly" {{ old('duration_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="yearly" {{ old('duration_type') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Feature Limits</span></h5>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Maximum Students <span class="login-danger">*</span></label>
                                <input type="number" name="student_limit" class="form-control" value="{{ old('student_limit', 500) }}" required>
                                <small class="text-muted">Set to 0 if not allowed.</small>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Maximum Teachers <span class="login-danger">*</span></label>
                                <input type="number" name="teacher_limit" class="form-control" value="{{ old('teacher_limit', 50) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Storage Limit (MB) <span class="login-danger">*</span></label>
                                <input type="number" name="storage_limit" class="form-control" value="{{ old('storage_limit', 1024) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>SMS Credits <span class="login-danger">*</span></label>
                                <input type="number" name="sms_credits" class="form-control" value="{{ old('sms_credits', 0) }}" required>
                                <small class="text-muted">Total allocated per billing cycle</small>
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Deploy Plan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
