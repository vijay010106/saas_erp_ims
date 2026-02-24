@extends('layouts.app')
@section('title', 'New Student Admission')

@push('styles')
<style>
.wizard-steps { display: flex; gap: 0; margin-bottom: 28px; }
.wizard-step { flex: 1; text-align: center; padding: 12px 8px; background: #f0f3ff; border: 1px solid #dee2e6; position: relative; cursor: pointer; transition: .2s; }
.wizard-step:not(:last-child)::after { content:''; position:absolute; right:-1px; top:50%; transform:translateY(-50%); border-top:24px solid transparent; border-bottom:24px solid transparent; border-left:14px solid #dee2e6; z-index:2; }
.wizard-step:not(:last-child)::before { content:''; position:absolute; right:0; top:50%; transform:translateY(-50%); border-top:22px solid transparent; border-bottom:22px solid transparent; border-left:12px solid #f0f3ff; z-index:3; }
.wizard-step.active { background: #3D5EE1; color: white; border-color:#3D5EE1; }
.wizard-step.active::before { border-left-color:#3D5EE1 !important; }
.wizard-step.done { background:#28a745; color:white; border-color:#28a745; }
.wizard-step.done::before { border-left-color:#28a745 !important; }
.wizard-step .step-num { width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,.3);display:inline-flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:4px;font-size:.85rem; }
.wizard-step.active .step-num { background:rgba(255,255,255,.25); }
.step-title { font-size:.75rem; font-weight:600; display:block; }
.section-label { font-size:.8rem; font-weight:700; text-transform:uppercase; color:#3D5EE1; letter-spacing:.5px; margin-bottom:12px; padding-bottom:6px; border-bottom:2px solid #e8ecff; }
.required-star { color:#dc3545; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">New Student Admission</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                <li class="breadcrumb-item active">New Admission</li>
            </ul>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" id="admissionForm">
@csrf

{{-- WIZARD PROGRESS --}}
<div class="wizard-steps">
    <div class="wizard-step active" id="step-btn-1" onclick="gotoStep(1)">
        <div class="step-num">1</div><span class="step-title">📋 Basic Info</span>
    </div>
    <div class="wizard-step" id="step-btn-2" onclick="gotoStep(2)">
        <div class="step-num">2</div><span class="step-title">🏫 Academic</span>
    </div>
    <div class="wizard-step" id="step-btn-3" onclick="gotoStep(3)">
        <div class="step-num">3</div><span class="step-title">👨‍👩‍👦 Parents</span>
    </div>
    <div class="wizard-step" id="step-btn-4" onclick="gotoStep(4)">
        <div class="step-num">4</div><span class="step-title">🏥 Medical</span>
    </div>
    <div class="wizard-step" id="step-btn-5" onclick="gotoStep(5)">
        <div class="step-num">5</div><span class="step-title">🏫 Prev School</span>
    </div>
    <div class="wizard-step" id="step-btn-6" onclick="gotoStep(6)">
        <div class="step-num">6</div><span class="step-title">📎 Documents</span>
    </div>
</div>

{{-- STEP 1 — BASIC PERSONAL INFO --}}
<div class="card step-panel" id="step-1">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-user-circle text-primary"></i> <strong>Personal Information</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3 text-center">
                <div class="section-label">Student Photo</div>
                <div class="mb-2">
                    <img id="photoPreview" src="{{ asset('assets/img/profiles/avatar-01.jpg') }}" class="rounded-circle" style="width:100px;height:100px;object-fit:cover;border:3px solid #3D5EE1;">
                </div>
                <input type="file" name="student_photo" id="photoInput" class="form-control form-control-sm" accept="image/*" onchange="previewPhoto(this)">
                <small class="text-muted">Max 2MB. JPG/PNG</small>
            </div>
            <div class="col-md-9">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">First Name <span class="required-star">*</span></label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required placeholder="First name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Last name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date of Birth <span class="required-star">*</span></label>
                        <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender <span class="required-star">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select</option>
                            <option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option>
                            <option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option>
                            <option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category <span class="required-star">*</span></label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach(['GEN'=>'General (GEN)','OBC'=>'OBC','SC'=>'Scheduled Caste (SC)','ST'=>'Scheduled Tribe (ST)','EWS'=>'EWS'] as $k=>$v)
                                <option value="{{ $k }}" {{ old('category')==$k?'selected':'' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Religion</label>
                        <select name="religion" class="form-select">
                            <option value="">Select</option>
                            @foreach(['Hindu','Muslim','Christian','Sikh','Jain','Buddhist','Others'] as $r)
                                <option value="{{ $r }}" {{ old('religion')==$r?'selected':'' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select">
                            <option value="">Unknown</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                <option value="{{ $bg }}" {{ old('blood_group')==$bg?'selected':'' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nationality</label>
                        <input type="text" name="nationality" class="form-control" value="{{ old('nationality','Indian') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mother Tongue</label>
                        <input type="text" name="mother_tongue" class="form-control" value="{{ old('mother_tongue') }}" placeholder="e.g. Hindi">
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Aadhaar Number</label>
                <input type="text" name="adhaar_no" class="form-control" value="{{ old('adhaar_no') }}" placeholder="12-digit Aadhaar (optional)" maxlength="12" pattern="\d{12}">
                <div class="form-text">Optional — stored securely</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mobile / Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Student's own number">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Optional">
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Full residential address">{{ old('address') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}" placeholder="Alternate emergency phone">
            </div>
        </div>
    </div>
    <div class="card-footer text-end"><button type="button" class="btn btn-primary" onclick="gotoStep(2)">Next: Academic Info →</button></div>
</div>

{{-- STEP 2 — ACADEMIC INFO --}}
<div class="card step-panel d-none" id="step-2">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-graduation-cap text-success"></i> <strong>Academic Information</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Admission Number <span class="required-star">*</span></label>
                <input type="text" name="admission_number" class="form-control" value="{{ old('admission_number') }}" required placeholder="e.g. 2024-001">
            </div>
            <div class="col-md-4">
                <label class="form-label">Admission Date <span class="required-star">*</span></label>
                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Roll Number</label>
                <input type="text" name="roll_number" class="form-control" value="{{ old('roll_number') }}" placeholder="Class roll number">
            </div>
            <div class="col-md-4">
                <label class="form-label">Academic Year <span class="required-star">*</span></label>
                <select name="academic_year_id" class="form-select" required>
                    <option value="">Select Year</option>
                    @foreach($academicYears as $yr)
                        <option value="{{ $yr->id }}" {{ (old('academic_year_id', optional($activeYear)->id)) == $yr->id ? 'selected' : '' }}>
                            {{ $yr->name }} {{ $yr->is_active ? '(Active)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Class <span class="required-star">*</span></label>
                <select name="class_id" class="form-select" required id="classSelect" onchange="loadSections(this.value)">
                    <option value="">Select Class</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ old('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Section <span class="required-star">*</span></label>
                <select name="section_id" class="form-select" required id="sectionSelect">
                    <option value="">Select Section</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">UDISE Code</label>
                <input type="text" name="udise_code" class="form-control" value="{{ old('udise_code') }}" placeholder="11-digit UDISE code">
                <div class="form-text">Unique District Information System for Education</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Disability Status</label>
                <select name="disability_status" class="form-select">
                    <option value="none">None</option>
                    <option value="visual" {{ old('disability_status')=='visual'?'selected':'' }}>Visual Impairment</option>
                    <option value="hearing" {{ old('disability_status')=='hearing'?'selected':'' }}>Hearing Impairment</option>
                    <option value="physical" {{ old('disability_status')=='physical'?'selected':'' }}>Physical Disability</option>
                    <option value="learning" {{ old('disability_status')=='learning'?'selected':'' }}>Learning Disability</option>
                    <option value="other" {{ old('disability_status')=='other'?'selected':'' }}>Other</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">RTE Student?</label>
                <select name="is_rte" class="form-select">
                    <option value="0" {{ old('is_rte')=='0'?'selected':'' }}>No</option>
                    <option value="1" {{ old('is_rte')=='1'?'selected':'' }}>Yes (Right to Education)</option>
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="gotoStep(1)">← Back</button>
        <button type="button" class="btn btn-primary" onclick="gotoStep(3)">Next: Parent Details →</button>
    </div>
</div>

{{-- STEP 3 — PARENT / GUARDIAN --}}
<div class="card step-panel d-none" id="step-3">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-users text-warning"></i> <strong>Parent / Guardian Details</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12"><div class="section-label">Father's Information</div></div>
            <div class="col-md-4">
                <label class="form-label">Father's Name <span class="required-star">*</span></label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" required placeholder="Full name">
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Qualification</label>
                <input type="text" name="father_qualification" class="form-control" value="{{ old('father_qualification') }}" placeholder="e.g. Graduate">
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Occupation</label>
                <input type="text" name="father_occupation" class="form-control" value="{{ old('father_occupation') }}" placeholder="e.g. Farmer, Teacher">
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Phone <span class="required-star">*</span></label>
                <input type="text" name="father_phone" class="form-control" value="{{ old('father_phone') }}" required placeholder="10-digit mobile">
            </div>
            <div class="col-md-4">
                <label class="form-label">Father's Annual Income</label>
                <input type="number" name="father_annual_income" class="form-control" value="{{ old('father_annual_income') }}" placeholder="₹ Annual income">
            </div>

            <div class="col-12 mt-2"><div class="section-label">Mother's Information</div></div>
            <div class="col-md-4">
                <label class="form-label">Mother's Name</label>
                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}" placeholder="Full name">
            </div>
            <div class="col-md-4">
                <label class="form-label">Mother's Qualification</label>
                <input type="text" name="mother_qualification" class="form-control" value="{{ old('mother_qualification') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Mother's Phone</label>
                <input type="text" name="mother_phone" class="form-control" value="{{ old('mother_phone') }}" placeholder="10-digit mobile">
            </div>

            <div class="col-12 mt-2"><div class="section-label">Guardian (If different from parents)</div></div>
            <div class="col-md-4">
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}" placeholder="Only if different">
            </div>
            <div class="col-md-4">
                <label class="form-label">Guardian Relation</label>
                <select name="guardian_relation" class="form-select">
                    <option value="">Select</option>
                    @foreach(['Uncle','Aunt','Grandparent','Brother','Sister','Other'] as $rel)
                        <option value="{{ $rel }}" {{ old('guardian_relation')==$rel?'selected':'' }}>{{ $rel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone') }}">
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="gotoStep(2)">← Back</button>
        <button type="button" class="btn btn-primary" onclick="gotoStep(4)">Next: Medical Info →</button>
    </div>
</div>

{{-- STEP 4 — MEDICAL --}}
<div class="card step-panel d-none" id="step-4">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-heartbeat text-danger"></i> <strong>Medical Information</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Medical Conditions</label>
                <textarea name="medical_condition" class="form-control" rows="3" placeholder="e.g. Asthma, Diabetes, Epilepsy — or leave blank if none">{{ old('medical_condition') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Known Allergies</label>
                <textarea name="allergies" class="form-control" rows="3" placeholder="e.g. Peanuts, Penicillin, Dust — or leave blank if none">{{ old('allergies') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Family Doctor Name</label>
                <input type="text" name="doctor_name" class="form-control" value="{{ old('doctor_name') }}" placeholder="Dr. name">
            </div>
            <div class="col-md-4">
                <label class="form-label">Doctor Phone</label>
                <input type="text" name="doctor_phone" class="form-control" value="{{ old('doctor_phone') }}" placeholder="Emergency doctor number">
            </div>
            <div class="col-md-4">
                <label class="form-label">Vaccination Status</label>
                <select name="vaccination_status" class="form-select">
                    <option value="complete">Fully Vaccinated</option>
                    <option value="partial" {{ old('vaccination_status')=='partial'?'selected':'' }}>Partially Vaccinated</option>
                    <option value="unknown" {{ old('vaccination_status')=='unknown'?'selected':'' }}>Unknown</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Height (cm)</label>
                <input type="number" name="height_cm" class="form-control" value="{{ old('height_cm') }}" placeholder="Optional">
            </div>
            <div class="col-md-6">
                <label class="form-label">Weight (kg)</label>
                <input type="number" name="weight_kg" class="form-control" value="{{ old('weight_kg') }}" placeholder="Optional">
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="gotoStep(3)">← Back</button>
        <button type="button" class="btn btn-primary" onclick="gotoStep(5)">Next: Previous School →</button>
    </div>
</div>

{{-- STEP 5 — PREVIOUS SCHOOL --}}
<div class="card step-panel d-none" id="step-5">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-school text-info"></i> <strong>Previous School Data</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Previous School Name</label>
                <input type="text" name="prev_school_name" class="form-control" value="{{ old('prev_school_name') }}" placeholder="Name of last school attended">
            </div>
            <div class="col-md-3">
                <label class="form-label">Last Class Studied</label>
                <input type="text" name="prev_school_class" class="form-control" value="{{ old('prev_school_class') }}" placeholder="e.g. Class 5">
            </div>
            <div class="col-md-3">
                <label class="form-label">Last % / Grade</label>
                <input type="text" name="prev_school_percentage" class="form-control" value="{{ old('prev_school_percentage') }}" placeholder="e.g. 85% or A+">
            </div>
            <div class="col-md-4">
                <label class="form-label">TC Number</label>
                <input type="text" name="tc_number" class="form-control" value="{{ old('tc_number') }}" placeholder="Transfer Certificate No.">
            </div>
            <div class="col-md-4">
                <label class="form-label">TC Date</label>
                <input type="date" name="tc_date" class="form-control" value="{{ old('tc_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Reason for Leaving</label>
                <select name="leaving_reason" class="form-select">
                    <option value="">Select</option>
                    @foreach(['Passed Out','Family Relocation','Fee Issues','School Closed','Better Opportunity','Other'] as $reason)
                        <option value="{{ $reason }}" {{ old('leaving_reason')==$reason?'selected':'' }}>{{ $reason }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Remarks</label>
                <textarea name="prev_school_remarks" class="form-control" rows="2" placeholder="Any additional notes about previous school">{{ old('prev_school_remarks') }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" onclick="gotoStep(4)">← Back</button>
        <button type="button" class="btn btn-primary" onclick="gotoStep(6)">Next: Documents →</button>
    </div>
</div>

{{-- STEP 6 — DOCUMENTS & SUBMIT --}}
<div class="card step-panel d-none" id="step-6">
    <div class="card-header d-flex align-items-center gap-2"><i class="fas fa-paperclip text-secondary"></i> <strong>Documents & Confirmation</strong></div>
    <div class="card-body">
        <div class="alert alert-info d-flex align-items-center gap-2 mb-3">
            <i class="fas fa-info-circle"></i>
            You can upload documents now or later from the student's profile page.
        </div>
        <div class="row g-3">
            <div class="col-12"><div class="section-label">Required Documents Checklist</div></div>
            @php
                $docList = [
                    ['Birth Certificate','birth_certificate'],
                    ['Transfer Certificate (TC)','tc_document'],
                    ['Aadhaar Card Copy','aadhaar_document'],
                    ['Caste Certificate (if applicable)','caste_certificate'],
                    ['Medical Certificate','medical_certificate'],
                ];
            @endphp
            @foreach($docList as [$label, $name])
            <div class="col-md-6">
                <label class="form-label">{{ $label }}</label>
                <input type="file" name="{{ $name }}" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            @endforeach
            <div class="col-12 mt-3">
                <label class="form-label">Additional Notes / Remarks</label>
                <textarea name="admission_remarks" class="form-control" rows="3" placeholder="Any special notes for this admission">{{ old('admission_remarks') }}</textarea>
            </div>
        </div>

        {{-- REVIEW SUMMARY --}}
        <div class="row g-3 mt-2">
            <div class="col-12"><div class="section-label">⚠️ Before Submitting — Quick Review</div></div>
            <div class="col-12">
                <div class="alert alert-warning">
                    Please review all information before submission. Once saved, the student will be enrolled and an admission record will be created.
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="confirmCheck" required>
                    <label class="form-check-label" for="confirmCheck">I confirm that all information provided is correct.</label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-outline-secondary" onclick="gotoStep(5)">← Back</button>
        <button type="submit" class="btn btn-success px-4" id="submitBtn">
            <i class="fas fa-user-plus me-1"></i> Complete Admission
        </button>
    </div>
</div>

</form>
@endsection

@push('scripts')
<script>
let currentStep = 1;
const totalSteps = 6;

function gotoStep(n) {
    document.querySelectorAll('.step-panel').forEach(p => p.classList.add('d-none'));
    document.getElementById('step-' + n).classList.remove('d-none');

    document.querySelectorAll('.wizard-step').forEach((btn, i) => {
        btn.classList.remove('active','done');
        if (i + 1 < n) btn.classList.add('done');
        else if (i + 1 === n) btn.classList.add('active');
    });

    currentStep = n;
    window.scrollTo({top: 0, behavior: 'smooth'});
}

function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('photoPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function loadSections(classId) {
    const sel = document.getElementById('sectionSelect');
    sel.innerHTML = '<option value="">Loading...</option>';
    if (!classId) { sel.innerHTML = '<option value="">Select Section</option>'; return; }
    fetch('{{ route("students.sections_by_class", ":id") }}'.replace(':id', classId))
        .then(r => r.json())
        .then(data => {
            sel.innerHTML = '<option value="">Select Section</option>';
            data.forEach(s => sel.innerHTML += `<option value="${s.id}">${s.name} (Cap: ${s.capacity})</option>`);
        });
}

// Auto-load sections if class is pre-selected (validation error)
const preselectedClass = document.getElementById('classSelect').value;
if (preselectedClass) loadSections(preselectedClass);

// Show first step with errors
@if($errors->any())
    gotoStep(1);
@endif
</script>
@endpush
