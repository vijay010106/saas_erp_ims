@extends('layouts.app')

@section('title', 'Add New School')

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Register New School</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.schools.index') }}">Schools</a></li>
                <li class="breadcrumb-item active">Add School</li>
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
                <form action="{{ route('superadmin.schools.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-12">
                            <h5 class="form-title"><span>School Primary Information</span></h5>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>School Name <span class="login-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Board</label>
                                <select name="board" class="form-control select">
                                    <option value="CBSE">CBSE</option>
                                    <option value="ICSE">ICSE</option>
                                    <option value="State Board">State Board</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>UDISE Code</label>
                                <input type="text" name="udise_code" class="form-control">
                            </div>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>GST Number</label>
                                <input type="text" name="gst_number" class="form-control">
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group students-up-files">
                                <label>School Logo</label>
                                <div class="uplod">
                                    <label class="file-upload image-upbtn mb-0">
                                        Choose File <input type="file" name="logo" accept="image/*">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Address & Contact Info</span></h5>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Street Address</label>
                                <input type="text" name="address[street]" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>City</label>
                                <input type="text" name="address[city]" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>State</label>
                                <input type="text" name="address[state]" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>ZIP / Postal Code</label>
                                <input type="text" name="address[zip]" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Contact Phone</label>
                                <input type="text" name="contact_info[phone]" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>General Email</label>
                                <input type="email" name="contact_info[email]" class="form-control">
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Platform Deployment</span></h5>
                        </div>
                        
                        <input type="hidden" name="subdomain" value="placeholder">

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Assign Plan <span class="login-danger">*</span></label>
                                <select name="plan_id" class="form-control select" required>
                                    <option value="">Select Plan</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }} (Up to {{ $plan->student_limit }} students)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="form-title mt-4"><span>Master Admin User Config</span></h5>
                        </div>
                        
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Admin First Name <span class="login-danger">*</span></label>
                                <input type="text" name="admin_first_name" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Admin Last Name <span class="login-danger">*</span></label>
                                <input type="text" name="admin_last_name" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Admin Email <span class="login-danger">*</span></label>
                                <input type="email" name="admin_email" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Admin Password <span class="login-danger">*</span></label>
                                <input type="password" name="admin_password" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary">Deploy School Instance</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
