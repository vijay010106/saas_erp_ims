@extends('layouts.app')
@section('title', 'Student Profile — ' . $student->first_name . ' ' . $student->last_name)

@push('styles')
<style>
.profile-banner { background: linear-gradient(135deg,#3D5EE1 0%,#6f42c1 100%); padding: 24px 28px; color: white; border-radius: 14px 14px 0 0; }
.profile-avatar { width: 90px; height: 90px; border: 4px solid rgba(255,255,255,.8); border-radius: 50%; object-fit: cover; }
.stat-pill { background: rgba(255,255,255,.15); border-radius: 10px; padding: 10px 16px; text-align: center; }
.stat-pill .num { font-size: 1.4rem; font-weight: 700; }
.stat-pill .lbl { font-size: .72rem; opacity: .8; }
.nav-profile .nav-link { color: #555; border-bottom: 3px solid transparent; border-radius: 0; padding: 10px 16px; font-weight: 500; }
.nav-profile .nav-link.active { color: #3D5EE1; border-bottom-color: #3D5EE1; }
.info-label { font-weight: 600; color: #666; min-width: 160px; display: inline-block; font-size: .85rem; }
.info-value { font-size: .88rem; }
.info-row { padding: 7px 0; border-bottom: 1px solid #f0f0f0; }
.info-row:last-child { border-bottom: none; }
.section-hdr { font-size: .78rem; font-weight: 700; text-transform: uppercase; color: #3D5EE1; letter-spacing: .5px; padding: 8px 0 4px; border-bottom: 2px solid #e8eeff; margin-bottom: 12px; }
.badge-cat { padding: 4px 10px; border-radius: 20px; font-size: .75rem; }
.doc-card { border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 12px; transition: .2s; }
.doc-card:hover { border-color: #3D5EE1; box-shadow: 0 2px 8px rgba(61,94,225,.1); }
.doc-icon { width: 40px; height: 40px; border-radius: 8px; background: #f0f3ff; display: flex; align-items: center; justify-content: center; color: #3D5EE1; font-size: 1.2rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Student Profile</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                <li class="breadcrumb-item active">{{ $student->first_name }} {{ $student->last_name }}</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2 flex-wrap">
            <a href="{{ route('students.id_card', $student->id) }}" class="btn btn-outline-primary btn-sm" target="_blank"><i class="fas fa-id-card me-1"></i> ID Card</a>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-success btn-sm"><i class="feather-edit me-1"></i> Edit</a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="card" style="border-radius:14px;overflow:hidden;">
    {{-- PROFILE BANNER --}}
    <div class="profile-banner">
        <div class="d-flex align-items-start gap-4 flex-wrap">
            <div class="position-relative">
                <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}"
                     class="profile-avatar" alt="Photo" id="profileAvatarImg">
                <label for="quickPhotoUpload" class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1 cursor-pointer" style="cursor:pointer;" title="Change Photo">
                    <i class="fas fa-camera text-primary" style="font-size:.8rem;"></i>
                </label>
            </div>
            <div class="flex-grow-1">
                <h4 class="mb-1 fw-bold">{{ $student->first_name }} {{ $student->last_name }}</h4>
                <div class="d-flex gap-2 flex-wrap mb-1">
                    <span class="badge bg-white text-primary">{{ $student->admission_number }}</span>
                    <span class="badge bg-white text-dark">{{ optional($student->schoolClass)->name }} — {{ optional($student->section)->name }}</span>
                    @php $sColor = ['active'=>'success','inactive'=>'secondary','graduated'=>'info','left'=>'warning'][$student->status] ?? 'secondary'; @endphp
                    <span class="badge bg-{{ $sColor }}">{{ ucfirst($student->status) }}</span>
                    <span class="badge bg-light text-dark">{{ $student->gender == 'male' ? '♂ Male' : ($student->gender == 'female' ? '♀ Female' : '⚧ Other') }}</span>
                </div>
                <div class="small opacity-75">{{ optional($student->academicYear)->name }} · Admitted: {{ $student->admission_date ? $student->admission_date->format('d M Y') : 'N/A' }}</div>
            </div>
            <div class="d-flex gap-3 ms-auto flex-wrap">
                <div class="stat-pill"><div class="num">{{ $student->documents->count() }}</div><div class="lbl">Documents</div></div>
                <div class="stat-pill"><div class="num">{{ $student->promotions->count() }}</div><div class="lbl">Promotions</div></div>
                <div class="stat-pill"><div class="num">{{ strtoupper($student->category ?? 'GEN') }}</div><div class="lbl">Category</div></div>
                @if($student->blood_group)
                <div class="stat-pill"><div class="num">{{ $student->blood_group }}</div><div class="lbl">Blood</div></div>
                @endif
            </div>
        </div>
    </div>

    {{-- TABS --}}
    <div class="card-body p-0">
        <ul class="nav nav-profile border-bottom px-2" id="profileTabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#pane-personal">👤 Personal</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-academic">🎓 Academic</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-parent">👨‍👩‍👦 Parents</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-medical">🏥 Medical</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-attendance">📅 Attendance</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-fees">💰 Fees</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-documents">📎 Documents</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pane-promotions">📈 Promotions</a></li>
        </ul>

        <div class="tab-content p-4">

            {{-- TAB: PERSONAL --}}
            <div class="tab-pane fade show active" id="pane-personal">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-hdr">Basic Details</div>
                        @php $personal = [
                            'Full Name' => $student->first_name . ' ' . $student->last_name,
                            'Date of Birth' => $student->dob ? $student->dob->format('d M Y') . ' (Age: ' . $student->dob->age . ' yrs)' : 'N/A',
                            'Gender' => ucfirst($student->gender ?? 'N/A'),
                            'Blood Group' => $student->blood_group ?? 'Unknown',
                            'Nationality' => $student->nationality ?? 'Indian',
                            'Mother Tongue' => $student->mother_tongue ?? 'N/A',
                            'Religion' => $student->religion ?? 'N/A',
                            'Category' => $student->category ?? 'GEN',
                        ]; @endphp
                        @foreach($personal as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <div class="section-hdr">Contact Information</div>
                        @php $contact = [
                            'Phone' => $student->phone ?? 'N/A',
                            'Email' => $student->email ?? 'N/A',
                            'Address' => $student->address ?? 'N/A',
                            'Emergency Contact' => $student->emergency_contact ?? 'N/A',
                            'Aadhaar No.' => $student->adhaar_no ? '••••-••••-' . substr($student->adhaar_no,-4) : 'Not Provided',
                        ]; @endphp
                        @foreach($contact as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- TAB: ACADEMIC --}}
            <div class="tab-pane fade" id="pane-academic">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-hdr">Enrollment Details</div>
                        @php $academic = [
                            'Admission No.' => $student->admission_number,
                            'Roll Number' => $student->roll_number ?? 'Not Assigned',
                            'Class' => optional($student->schoolClass)->name ?? 'N/A',
                            'Section' => optional($student->section)->name ?? 'N/A',
                            'Academic Year' => optional($student->academicYear)->name ?? 'N/A',
                            'Admission Date' => $student->admission_date ? $student->admission_date->format('d M Y') : 'N/A',
                            'Student Status' => ucfirst($student->status),
                        ]; @endphp
                        @foreach($academic as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <div class="section-hdr">Government IDs & Scheme</div>
                        @php $ids = [
                            'UDISE Code' => $student->udise_code ?? 'Not Provided',
                            'RTE Student' => ($student->is_rte ?? false) ? '✅ Yes' : 'No',
                            'Disability' => ucfirst($student->disability_status ?? 'None'),
                        ]; @endphp
                        @foreach($ids as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach

                        @if($student->prev_school_name)
                        <div class="section-hdr mt-3">Previous School</div>
                        @php $prev = [
                            'School Name' => $student->prev_school_name,
                            'Last Class' => $student->prev_school_class ?? 'N/A',
                            'TC Number' => $student->tc_number ?? 'N/A',
                            'TC Date' => $student->tc_date ? $student->tc_date->format('d M Y') : 'N/A',
                        ]; @endphp
                        @foreach($prev as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB: PARENTS --}}
            <div class="tab-pane fade" id="pane-parent">
                @if($student->parent)
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-hdr">Father's Details</div>
                        @php $father = [
                            'Name' => $student->parent->father_name ?? 'N/A',
                            'Phone' => $student->parent->father_phone ?? 'N/A',
                            'Occupation' => $student->parent->father_occupation ?? 'N/A',
                            'Qualification' => $student->parent->father_qualification ?? 'N/A',
                        ]; @endphp
                        @foreach($father as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <div class="section-hdr">Mother's Details</div>
                        @php $mother = [
                            'Name' => $student->parent->mother_name ?? 'N/A',
                            'Phone' => $student->parent->mother_phone ?? 'N/A',
                        ]; @endphp
                        @foreach($mother as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="text-center text-muted py-4"><i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>No parent details found.</div>
                @endif
            </div>

            {{-- TAB: MEDICAL --}}
            <div class="tab-pane fade" id="pane-medical">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-hdr">Health Information</div>
                        @php $med = [
                            'Medical Conditions' => $student->medical_condition ?? 'None',
                            'Known Allergies' => $student->allergies ?? 'None',
                            'Vaccination Status' => ucfirst($student->vaccination_status ?? 'Unknown'),
                            'Height' => $student->height_cm ? $student->height_cm.' cm' : 'N/A',
                            'Weight' => $student->weight_kg ? $student->weight_kg.' kg' : 'N/A',
                            'Blood Group' => $student->blood_group ?? 'Unknown',
                        ]; @endphp
                        @foreach($med as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <div class="section-hdr">Emergency Medical Contact</div>
                        @php $doc = [
                            'Doctor Name' => $student->doctor_name ?? 'N/A',
                            'Doctor Phone' => $student->doctor_phone ?? 'N/A',
                            'Emergency Contact' => $student->emergency_contact ?? 'N/A',
                        ]; @endphp
                        @foreach($doc as $lbl => $val)
                        <div class="info-row d-flex">
                            <span class="info-label">{{ $lbl }}</span>
                            <span class="info-value">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- TAB: ATTENDANCE --}}
            <div class="tab-pane fade" id="pane-attendance">
                @php
                    $attRecords = \App\Models\Attendance::where('student_id', $student->id)
                        ->whereYear('date', date('Y'))->get();
                    $present = $attRecords->where('status','present')->count();
                    $absent  = $attRecords->where('status','absent')->count();
                    $late    = $attRecords->where('status','late')->count();
                    $total   = $attRecords->count();
                    $pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                @endphp
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="card border-0 bg-success-light text-center p-3">
                            <div class="fs-3 fw-bold text-success">{{ $present }}</div>
                            <div class="small text-muted">Present</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 bg-danger-light text-center p-3">
                            <div class="fs-3 fw-bold text-danger">{{ $absent }}</div>
                            <div class="small text-muted">Absent</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 bg-warning-light text-center p-3">
                            <div class="fs-3 fw-bold text-warning">{{ $late }}</div>
                            <div class="small text-muted">Late</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 {{ $pct >= 75 ? 'bg-success-light' : 'bg-danger-light' }} text-center p-3">
                            <div class="fs-3 fw-bold {{ $pct >= 75 ? 'text-success' : 'text-danger' }}">{{ $pct }}%</div>
                            <div class="small text-muted">Attendance %</div>
                        </div>
                    </div>
                </div>
                @if($pct < 75)
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Low Attendance!</strong> This student has less than 75% attendance this year.
                </div>
                @endif
                <div class="text-center">
                    <a href="{{ route('attendance.report') }}?student_id={{ $student->id }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-calendar-alt me-1"></i> View Monthly Attendance Report
                    </a>
                </div>
            </div>

            {{-- TAB: FEES --}}
            <div class="tab-pane fade" id="pane-fees">
                @php
                    $feeAllocations = \App\Models\FeeAllocation::where('student_id', $student->id)->with('feeMaster.feeType')->get();
                    $totalFees   = $feeAllocations->sum('amount');
                    $totalPaid   = $feeAllocations->sum('paid_amount');
                    $totalPending = $totalFees - $totalPaid;
                @endphp
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="card border-0 bg-info-light text-center p-3">
                            <div class="fs-4 fw-bold text-info">₹{{ number_format($totalFees, 2) }}</div>
                            <div class="small text-muted">Total Fees Assigned</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 bg-success-light text-center p-3">
                            <div class="fs-4 fw-bold text-success">₹{{ number_format($totalPaid, 2) }}</div>
                            <div class="small text-muted">Amount Paid</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 {{ $totalPending > 0 ? 'bg-danger-light' : 'bg-success-light' }} text-center p-3">
                            <div class="fs-4 fw-bold {{ $totalPending > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($totalPending, 2) }}</div>
                            <div class="small text-muted">Balance Pending</div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="student-thread">
                            <tr><th>Fee Type</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($feeAllocations as $alloc)
                            <tr>
                                <td>{{ optional(optional($alloc->feeMaster)->feeType)->name ?? 'N/A' }}</td>
                                <td>₹{{ number_format($alloc->amount, 2) }}</td>
                                <td>₹{{ number_format($alloc->paid_amount, 2) }}</td>
                                <td class="{{ $alloc->balance > 0 ? 'text-danger fw-bold' : 'text-success' }}">₹{{ number_format($alloc->balance, 2) }}</td>
                                <td><span class="badge bg-{{ ['pending'=>'warning','partial'=>'info','paid'=>'success'][$alloc->status] ?? 'secondary' }}">{{ ucfirst($alloc->status) }}</span></td>
                                <td>
                                    @if($alloc->balance > 0)
                                    <a href="{{ route('fees.collections.index') }}?student_id={{ $student->id }}" class="btn btn-xs btn-outline-success btn-sm">Collect</a>
                                    @else
                                    <span class="text-success small"><i class="fas fa-check"></i> Paid</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted">No fees assigned. <a href="{{ route('fees.allocations.create') }}">Assign Fees →</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB: DOCUMENTS --}}
            <div class="tab-pane fade" id="pane-documents">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">{{ $student->documents->count() }} Document(s) on file</h6>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                        <i class="fas fa-upload me-1"></i> Upload Document
                    </button>
                </div>
                <div class="row g-3">
                    @forelse($student->documents as $doc)
                    <div class="col-md-6">
                        <div class="doc-card">
                            <div class="doc-icon">
                                <i class="fas fa-{{ str_contains($doc->file_path, '.pdf') ? 'file-pdf' : 'file-image' }}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $doc->name }}</div>
                                <div class="small text-muted">{{ ucfirst($doc->type) }}</div>
                                <div class="small text-muted">{{ $doc->created_at->format('d M Y') }}</div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm bg-info-light" title="View"><i class="fas fa-eye"></i></a>
                                <form action="{{ route('students.delete_document', $doc->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm bg-danger-light" onclick="return confirm('Delete document?')"><i class="feather-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-muted py-4">
                        <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-25"></i>No documents uploaded yet.
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- TAB: PROMOTIONS --}}
            <div class="tab-pane fade" id="pane-promotions">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Promotion History</h6>
                    <a href="{{ route('students.promote', $student->id) }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-level-up-alt me-1"></i> Add Promotion Record</a>
                </div>
                @if($student->promotions->count())
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="student-thread">
                            <tr><th>From Year</th><th>To Year</th><th>From Class</th><th>To Class</th><th>Result</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @foreach($student->promotions as $promo)
                            <tr>
                                <td>{{ optional($promo->fromAcademicYear)->name ?? '—' }}</td>
                                <td>{{ optional($promo->toAcademicYear)->name ?? '—' }}</td>
                                <td>{{ optional($promo->fromClass)->name ?? '—' }}</td>
                                <td>{{ optional($promo->toClass)->name ?? '—' }}</td>
                                <td>
                                    @php $rColor = ['pass'=>'success','detained'=>'warning','fail'=>'danger'][$promo->status] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $rColor }}">{{ ucfirst($promo->status) }}</span>
                                </td>
                                <td>{{ $promo->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-4"><i class="fas fa-chart-line fa-2x mb-2 d-block opacity-25"></i>No promotion records yet.</div>
                @endif
            </div>

        </div>{{-- end tab-content --}}
    </div>
</div>

{{-- DOCUMENT UPLOAD MODAL --}}
<div class="modal fade" id="uploadDocModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Upload Document</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('students.upload_document', $student->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Document Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Birth Certificate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Document Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="">Select Type</option>
                            @foreach(['Birth Certificate','Transfer Certificate','Aadhaar Card','Caste Certificate','Income Certificate','Medical Certificate','Address Proof','Photo ID','Academic Record','Other'] as $dt)
                                <option value="{{ $dt }}">{{ $dt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" required accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        <div class="form-text">Max 5MB. PDF, JPG, PNG, DOC supported.</div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary ms-2">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
