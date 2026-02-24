@extends('layouts.app')

@section('title', 'School Settings')

@push('styles')
<style>
    .settings-nav .nav-link {
        color: #666;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 5px;
        font-weight: 500;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .settings-nav .nav-link:hover {
        background: #f8f9fa;
        color: #3D5EE1;
    }
    .settings-nav .nav-link.active {
        background: #3D5EE1;
        color: #fff !important;
        box-shadow: 0 4px 6px rgba(61, 94, 225, 0.2);
    }
    .settings-nav .nav-link i {
        width: 20px;
        margin-right: 10px;
    }
    .card { border: none; box-shadow: 0 0 15px rgba(0,0,0,0.05); border-radius: 12px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">School Settings</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Settings</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body p-3">
                <div class="nav flex-column nav-pills settings-nav" id="settings-tabs" role="tablist" aria-orientation="vertical">
                    <a class="nav-link {{ $tab == 'profile' ? 'active' : '' }}" href="?tab=profile"><i class="fas fa-building"></i> School Profile</a>
                    <a class="nav-link {{ $tab == 'notification' ? 'active' : '' }}" href="?tab=notification"><i class="fas fa-envelope"></i> SMTP & SMS</a>
                    <a class="nav-link {{ $tab == 'finance' ? 'active' : '' }}" href="?tab=finance"><i class="fas fa-file-invoice-dollar"></i> Fee Settings</a>
                    <a class="nav-link {{ $tab == 'academic' ? 'active' : '' }}" href="?tab=academic"><i class="fas fa-graduation-cap"></i> Academic Rules</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                @if($tab == 'profile')
                    <h5 class="card-title fw-bold mb-4">School Profile & Logo</h5>
                    <form action="{{ route('school.settings.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 text-center mb-4">
                                <div class="mb-3">
                                    <img src="{{ $school->logo ? asset('storage/'.$school->logo) : asset('assets/img/logo-small.png') }}" class="img-thumbnail rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                                <div class="input-group">
                                    <input type="file" name="logo" class="form-control form-control-sm" id="logoInput">
                                </div>
                                <small class="text-muted">Max 2MB (JPG/PNG)</small>
                            </div>
                            <div class="col-md-9">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">School Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $school->name }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">UDISE Code</label>
                                        <input type="text" name="udise_code" class="form-control" value="{{ $school->udise_code }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Education Board</label>
                                        <select name="board" class="form-select">
                                            <option value="CBSE" {{ $school->board == 'CBSE' ? 'selected' : '' }}>CBSE</option>
                                            <option value="ICSE" {{ $school->board == 'ICSE' ? 'selected' : '' }}>ICSE</option>
                                            <option value="State Board" {{ $school->board == 'State Board' ? 'selected' : '' }}>State Board</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">GST Number</label>
                                        <input type="text" name="gst_number" class="form-control" value="{{ $school->gst_number }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Contact Email</label>
                                        <input type="email" name="contact_info[email]" class="form-control" value="{{ $school->contact_info['email'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Contact Phone</label>
                                        <input type="text" name="contact_info[phone]" class="form-control" value="{{ $school->contact_info['phone'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="address[street]" class="form-control mb-2" placeholder="Street" value="{{ $school->address['street'] ?? '' }}">
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <input type="text" name="address[city]" class="form-control" placeholder="City" value="{{ $school->address['city'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" name="address[state]" class="form-control" placeholder="State" value="{{ $school->address['state'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" name="address[zip]" class="form-control" placeholder="ZIP" value="{{ $school->address['zip'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">Save Profile Changes</button>
                        </div>
                    </form>

                @elseif($tab == 'notification')
                    <h5 class="card-title fw-bold mb-4">Email (SMTP) & SMS Gateway</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ route('school.settings.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="type" value="smtp">
                                <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-server me-2 text-primary"></i> SMTP Config</h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Mailer</label>
                                        <input type="text" name="mail_mailer" class="form-control" placeholder="smtp" value="{{ $settings['mail_mailer'] ?? 'smtp' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Host</label>
                                        <input type="text" name="mail_host" class="form-control" value="{{ $settings['mail_host'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Port</label>
                                        <input type="text" name="mail_port" class="form-control" value="{{ $settings['mail_port'] ?? '587' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Encryption</label>
                                        <input type="text" name="mail_encryption" class="form-control" value="{{ $settings['mail_encryption'] ?? 'tls' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="mail_username" class="form-control" value="{{ $settings['mail_username'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="mail_password" class="form-control" value="{{ $settings['mail_password'] ?? '' }}">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3 w-100">Update SMTP</button>
                            </form>
                        </div>
                        <div class="col-md-6 border-start">
                            <form action="{{ route('school.settings.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="type" value="sms">
                                <h6 class="fw-bold mb-3 d-flex align-items-center"><i class="fas fa-mobile-alt me-2 text-primary"></i> SMS Gateway</h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Driver</label>
                                        <select name="sms_driver" class="form-select">
                                            <option value="twilio" {{ ($settings['sms_driver'] ?? '') == 'twilio' ? 'selected' : '' }}>Twilio</option>
                                            <option value="msg91" {{ ($settings['sms_driver'] ?? '') == 'msg91' ? 'selected' : '' }}>MSG91</option>
                                            <option value="textlocal" {{ ($settings['sms_driver'] ?? '') == 'textlocal' ? 'selected' : '' }}>TextLocal</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">API Key / SID</label>
                                        <input type="text" name="sms_api_key" class="form-control" value="{{ $settings['sms_api_key'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Token / Password</label>
                                        <input type="text" name="sms_api_token" class="form-control" value="{{ $settings['sms_api_token'] ?? '' }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Sender ID</label>
                                        <input type="text" name="sms_sender_id" class="form-control" value="{{ $settings['sms_sender_id'] ?? '' }}">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3 w-100">Update Gateway</button>
                            </form>
                        </div>
                    </div>

                @elseif($tab == 'finance')
                    <h5 class="card-title fw-bold mb-4">Fee & Finance Settings</h5>
                    <form action="{{ route('school.settings.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="finance">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Fee Collection Mode</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="fee_collection_mode" value="manual" {{ ($settings['fee_collection_mode'] ?? 'manual') == 'manual' ? 'checked' : '' }}>
                                    <label class="form-check-label">Manual Only (Cash/Cheque)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="fee_collection_mode" value="online" {{ ($settings['fee_collection_mode'] ?? '') == 'online' ? 'checked' : '' }}>
                                    <label class="form-check-label">Online & Manual (Hybrid)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Invoice Prefix</label>
                                <input type="text" name="fee_invoice_prefix" class="form-control" value="{{ $settings['fee_invoice_prefix'] ?? 'INV-' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Fine Grace Period (Days)</label>
                                <input type="number" name="fee_fine_grace_days" class="form-control" value="{{ $settings['fee_fine_grace_days'] ?? '5' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tax Percentage (%)</label>
                                <input type="number" name="fee_tax_percentage" class="form-control" value="{{ $settings['fee_tax_percentage'] ?? '0' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4">Save Finance Settings</button>
                    </form>

                @elseif($tab == 'academic')
                    <h5 class="card-title fw-bold mb-4">Academic Rules & Promotions</h5>
                    <form action="{{ route('school.settings.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="academic">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3 border-bottom pb-2">Attendance Settings</h6>
                                <div class="mb-3">
                                    <label class="form-label">Attendance Type</label>
                                    <select name="academic_attendance_type" class="form-select">
                                        <option value="daily" {{ ($settings['academic_attendance_type'] ?? 'daily') == 'daily' ? 'selected' : '' }}>Daily (Once a day)</option>
                                        <option value="period" {{ ($settings['academic_attendance_type'] ?? '') == 'period' ? 'selected' : '' }}>Period Wise</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Low Attendance Threshold (%)</label>
                                    <input type="number" name="academic_attendance_threshold" class="form-control" value="{{ $settings['academic_attendance_threshold'] ?? '75' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3 border-bottom pb-2">Result & Grading</h6>
                                <div class="mb-3">
                                    <label class="form-label">Grading System</label>
                                    <select name="academic_grading_system" class="form-select">
                                        <option value="gpa" {{ ($settings['academic_grading_system'] ?? 'gpa') == 'gpa' ? 'selected' : '' }}>GPA (4.0)</option>
                                        <option value="percentage" {{ ($settings['academic_grading_system'] ?? '') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                        <option value="letter" {{ ($settings['academic_grading_system'] ?? '') == 'letter' ? 'selected' : '' }}>Letter Grades (A, B, C)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Passing Mark (%)</label>
                                    <input type="number" name="academic_passing_mark" class="form-control" value="{{ $settings['academic_passing_mark'] ?? '33' }}">
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold mb-3 border-bottom pb-2">Promotion Rules</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="academic_promote_auto" value="1" {{ ($settings['academic_promote_auto'] ?? '') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label">Automatically promote students based on passing criteria</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="academic_restrict_backlogs" value="1" {{ ($settings['academic_restrict_backlogs'] ?? '') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label">Do not promote students with pending fees</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4">Save Academic Rules</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
