@extends('layouts.app')

@section('title', 'Create School')

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Add New School</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.schools.index') }}">Schools</a></li>
                    <li class="breadcrumb-item active">Add School</li>
                </ul>
            </div>
        </div>
    </div>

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
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('super-admin.schools.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <h5 class="card-title mb-4">School Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Slug (Subdomain) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="slug" value="{{ old('slug') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Board</label>
                                <select class="form-control" name="board">
                                    <option value="">Select Board</option>
                                    <option value="CBSE" {{ old('board') == 'CBSE' ? 'selected' : '' }}>CBSE</option>
                                    <option value="ICSE" {{ old('board') == 'ICSE' ? 'selected' : '' }}>ICSE</option>
                                    <option value="State Board" {{ old('board') == 'State Board' ? 'selected' : '' }}>State Board</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">UDISE Code</label>
                                <input type="text" class="form-control" name="udise_code" value="{{ old('udise_code') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GST Number</label>
                                <input type="text" class="form-control" name="gst_number" value="{{ old('gst_number') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School Logo</label>
                                <input type="file" class="form-control" name="logo" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address Line 1</label>
                                <input type="text" class="form-control" name="address[line1]" value="{{ old('address.line1') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="address[city]" value="{{ old('address.city') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" name="address[state]" value="{{ old('address.state') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">PIN Code</label>
                                <input type="text" class="form-control" name="address[pincode]" value="{{ old('address.pincode') }}">
                            </div>
                        </div>

                        <hr>
                        <h5 class="card-title my-4">Admin User Data</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Admin First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="admin_first_name" value="{{ old('admin_first_name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Admin Last Name</label>
                                <input type="text" class="form-control" name="admin_last_name" value="{{ old('admin_last_name') }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Admin Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="admin_email" value="{{ old('admin_email') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="admin_password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="admin_password_confirmation" required>
                            </div>
                        </div>

                        <hr>
                        <h5 class="card-title my-4">Subscription & Settings</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Plan</label>
                                <select class="form-control" name="plan_id">
                                    <option value="">Free / Trial</option>
                                    <!-- Typically populated via controller -->
                                    @foreach(\App\Models\Plan::all() as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }} ({{ $plan->duration_in_months }} months)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Initial Status</label>
                                <select class="form-control" name="status">
                                    <option value="trial" {{ old('status') == 'trial' ? 'selected' : '' }}>Trial</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                </select>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Create School</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
