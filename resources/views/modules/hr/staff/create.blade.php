@extends('layouts.app')
@section('title', 'Add Staff')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Add New Staff Member</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">HR</a></li>
                <li class="breadcrumb-item active">Add Staff</li>
            </ul>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ route('hr.staff.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- TAB NAVIGATION --}}
    <ul class="nav nav-tabs mb-3" id="staffTabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-basic">👤 Basic Info</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-employment">💼 Employment</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-bank">🏦 Bank & Documents</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-emergency">🆘 Emergency</a></li>
    </ul>

    <div class="tab-content">
        {{-- TAB 1: BASIC INFO --}}
        <div class="tab-pane fade show active" id="tab-basic">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2 text-center">
                            <label class="form-label">Photo</label>
                            <div class="mb-2">
                                <img id="photoPreview" src="{{ asset('assets/img/profiles/avatar-01.jpg') }}" class="rounded-circle" style="width:80px;height:80px;object-fit:cover">
                            </div>
                            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*" onchange="previewPhoto(this)">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required value="{{ old('first_name') }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required value="{{ old('last_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-select">
                                <option value="">Select</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                <option value="{{ $bg }}">{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification" class="form-control" value="{{ old('qualification') }}" placeholder="e.g. B.Ed, M.Sc, MBA">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: EMPLOYMENT --}}
        <div class="tab-pane fade" id="tab-employment">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Designation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" class="form-control" required value="{{ old('designation') }}" placeholder="e.g. Senior Teacher, Principal, Accountant">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department <span class="text-danger">*</span></label>
                            <input type="text" name="department" class="form-control" required value="{{ old('department') }}" placeholder="e.g. Teaching, Admin, Library">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Employment Type <span class="text-danger">*</span></label>
                            <select name="employment_type" class="form-select" required>
                                <option value="permanent">Permanent</option>
                                <option value="contract">Contract</option>
                                <option value="part-time">Part-Time</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                            <input type="date" name="joining_date" class="form-control" required value="{{ old('joining_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Basic Salary (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="basic_salary" class="form-control" required min="0" step="100" value="{{ old('basic_salary') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="resigned">Resigned</option>
                                <option value="terminated">Terminated</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: BANK & DOCUMENTS --}}
        <div class="tab-pane fade" id="tab-bank">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}" placeholder="e.g. SBI, HDFC">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Account No.</label>
                            <input type="text" name="bank_account_no" class="form-control" value="{{ old('bank_account_no') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" name="ifsc_code" class="form-control" value="{{ old('ifsc_code') }}" placeholder="e.g. SBIN0001234" style="text-transform:uppercase">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">PAN No.</label>
                            <input type="text" name="pan_no" class="form-control" value="{{ old('pan_no') }}" placeholder="e.g. ABCDE1234F" style="text-transform:uppercase">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aadhaar No.</label>
                            <input type="text" name="aadhar_no" class="form-control" value="{{ old('aadhar_no') }}" placeholder="XXXX-XXXX-XXXX">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 4: EMERGENCY --}}
        <div class="tab-pane fade" id="tab-emergency">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Name</label>
                            <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Phone</label>
                            <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mt-3">
        <a href="{{ route('hr.staff.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Save Staff</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('photoPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
