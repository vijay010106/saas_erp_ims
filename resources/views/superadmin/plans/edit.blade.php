@extends('layouts.app')

@section('title', 'Edit Plan: ' . $plan->name)

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Edit Plan: {{ $plan->name }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.plans.index') }}">Plans</a></li>
                <li class="breadcrumb-item active">Edit Plan</li>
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
                <form action="{{ route('superadmin.plans.update', $plan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="form-title"><span>Plan Details</span></h5>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Plan Name <span class="login-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Status <span class="login-danger">*</span></label>
                                <select name="status" class="form-control select">
                                    <option value="active" {{ old('status', $plan->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $plan->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group local-forms">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description) }}</textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Pricing & Billing</span></h5>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Price (₹) <span class="login-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $plan->price / 100) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Billing Interval <span class="login-danger">*</span></label>
                                <select name="duration_type" class="form-control select">
                                    <option value="monthly" {{ old('duration_type', $plan->duration_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="yearly" {{ old('duration_type', $plan->duration_type) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Feature Limits</span></h5>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Maximum Students <span class="login-danger">*</span></label>
                                <input type="number" name="student_limit" class="form-control" value="{{ old('student_limit', $plan->student_limit) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Maximum Teachers <span class="login-danger">*</span></label>
                                <input type="number" name="teacher_limit" class="form-control" value="{{ old('teacher_limit', $plan->teacher_limit) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Storage Limit (MB) <span class="login-danger">*</span></label>
                                <input type="number" name="storage_limit" class="form-control" value="{{ old('storage_limit', $plan->storage_limit) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>SMS Credits <span class="login-danger">*</span></label>
                                <input type="number" name="sms_credits" class="form-control" value="{{ old('sms_credits', $plan->sms_credits) }}" required>
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Update Plan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
