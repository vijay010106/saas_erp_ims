@extends('layouts.app')
@section('title', 'Staff Profile — {{ $staff->full_name }}')

@push('styles')
<style>
.profile-card { border-radius: 16px; overflow: hidden; }
.profile-header { background: linear-gradient(135deg, #3D5EE1, #6f42c1); padding: 30px 24px; color: white; text-align: center; }
.profile-avatar { width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(255,255,255,.4); }
.info-row { padding: 8px 0; border-bottom: 1px solid #f0f0f0; }
.info-row:last-child { border-bottom: 0; }
.info-label { font-size: .75rem; color: #888; text-transform: uppercase; font-weight: 600; }
.att-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; }
.leave-bal-item { text-align: center; padding: 10px; border-radius: 8px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ $staff->full_name }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.staff.index') }}">Staff</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('hr.salary.structure', $staff->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-coins me-1"></i> Salary Structure</a>
            <a href="{{ route('hr.staff.edit', $staff->id) }}" class="btn btn-primary btn-sm"><i class="feather-edit me-1"></i> Edit</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-4">
    {{-- LEFT PROFILE CARD --}}
    <div class="col-md-4">
        <div class="card profile-card">
            <div class="profile-header">
                <img src="{{ $staff->photo ? asset('storage/'.$staff->photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="profile-avatar mb-2">
                <h5 class="mb-0">{{ $staff->full_name }}</h5>
                <div class="small opacity-85">{{ $staff->designation }}</div>
                <span class="badge {{ $staff->status==='active'?'bg-success':'bg-secondary' }} mt-1">{{ ucfirst($staff->status) }}</span>
            </div>
            <div class="card-body">
                @foreach([
                    ['Employee ID', $staff->employee_id, 'fas fa-id-badge'],
                    ['Department',  $staff->department,  'fas fa-building'],
                    ['Employment',  ucfirst($staff->employment_type), 'fas fa-briefcase'],
                    ['Joining Date',$staff->joining_date->format('d M Y'), 'fas fa-calendar'],
                    ['Phone',       $staff->phone ?? '—', 'fas fa-phone'],
                    ['Email',       $staff->email ?? '—', 'fas fa-envelope'],
                    ['Blood Group', $staff->blood_group ?? '—', 'fas fa-heartbeat'],
                    ['Qualification',$staff->qualification ?? '—', 'fas fa-graduation-cap'],
                ] as [$lbl, $val, $icon])
                <div class="info-row d-flex gap-2 align-items-start">
                    <i class="{{ $icon }} text-muted mt-1" style="width:16px"></i>
                    <div>
                        <div class="info-label">{{ $lbl }}</div>
                        <div class="fw-semibold small">{{ $val }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- EMERGENCY CONTACT --}}
        @if($staff->emergency_contact_name)
        <div class="card mt-3 border-danger">
            <div class="card-header bg-danger text-white small fw-bold">🆘 Emergency Contact</div>
            <div class="card-body small">
                <div><strong>Name:</strong> {{ $staff->emergency_contact_name }}</div>
                <div><strong>Phone:</strong> {{ $staff->emergency_contact_phone }}</div>
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT PANELS --}}
    <div class="col-md-8">

        {{-- MONTHLY ATTENDANCE --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">📅 This Month's Attendance</div>
            <div class="card-body">
                <div class="row text-center g-3">
                    @foreach([
                        ['present','Present','bg-success','#28a745'],
                        ['absent','Absent','bg-danger','#dc3545'],
                        ['half_day','Half Day','bg-warning','#ffc107'],
                        ['on_leave','On Leave','','#6f42c1'],
                    ] as [$key,$label,$badge,$color])
                    <div class="col-3">
                        <div class="att-circle mx-auto" style="background:{{ $color }}; color:white">{{ $attStats[$key] }}</div>
                        <div class="small mt-1 text-muted">{{ $label }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- LEAVE BALANCE --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">🗓 Leave Balance ({{ date('Y') }})</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-4">
                        <div class="leave-bal-item bg-success-light">
                            <div class="fs-4 fw-bold text-success">{{ $leaveBalance['sick'] }}</div>
                            <div class="small text-muted">Sick Leave Remaining</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="leave-bal-item bg-info-light">
                            <div class="fs-4 fw-bold text-info">{{ $leaveBalance['casual'] }}</div>
                            <div class="small text-muted">Casual Leave Remaining</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="leave-bal-item bg-warning-light">
                            <div class="fs-4 fw-bold text-warning">{{ $leaveBalance['earned'] }}</div>
                            <div class="small text-muted">Earned Leave Remaining</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- LATEST PERFORMANCE --}}
        @if($latestReview)
        <div class="card mb-3">
            <div class="card-header fw-semibold">⭐ Latest Performance Review — {{ $latestReview->review_period }}</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        @foreach(['punctuality'=>'Punctuality','subject_knowledge'=>'Knowledge','communication'=>'Communication','discipline'=>'Discipline','teamwork'=>'Teamwork'] as $field => $lbl)
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="small" style="width:120px">{{ $lbl }}</span>
                            <div class="flex-grow-1" style="height:8px;border-radius:4px;background:#eee;overflow:hidden">
                                <div style="height:100%;border-radius:4px;width:{{ ($latestReview->$field/10)*100 }}%;background:{{ $latestReview->$field>=7?'#28a745':($latestReview->$field>=5?'#ffc107':'#dc3545') }}"></div>
                            </div>
                            <span class="small fw-bold">{{ $latestReview->$field }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-4 text-center">
                        @php
                            $gc = ['A+'=>'#28a745','A'=>'#5cb85c','B+'=>'#17a2b8','B'=>'#4bc8e0','C'=>'#ffc107','D'=>'#fd7e14','F'=>'#dc3545'];
                            $color = $gc[$latestReview->rating_grade] ?? '#6c757d';
                        @endphp
                        <div style="width:70px;height:70px;border-radius:50%;background:{{ $color }};display:flex;align-items:center;justify-content:center;color:white;font-size:1.4rem;font-weight:900;margin:0 auto;">{{ $latestReview->rating_grade }}</div>
                        <div class="fs-5 fw-bold mt-2">{{ $latestReview->overall_rating }}/10</div>
                        <div class="small text-muted">Overall</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- SALARY STRUCTURE --}}
        @if($salaryStructure->count())
        <div class="card">
            <div class="card-header fw-semibold d-flex justify-content-between">
                <span>💰 Salary Structure</span>
                <a href="{{ route('hr.salary.structure', $staff->id) }}" class="btn btn-xs btn-sm bg-info-light">Manage</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="student-thread">
                        <tr><th>Component</th><th>Type</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Basic Salary</td>
                            <td><span class="badge bg-success">Earning</span></td>
                            <td class="text-end fw-bold">₹{{ number_format($staff->basic_salary,0) }}</td>
                        </tr>
                        @foreach($salaryStructure as $ss)
                        <tr>
                            <td>{{ optional($ss->component)->name }}</td>
                            <td><span class="badge {{ optional($ss->component)->type==='earning'?'bg-success':'bg-danger' }}">{{ ucfirst(optional($ss->component)->type) }}</span></td>
                            <td class="text-end">₹{{ number_format($ss->amount,0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
