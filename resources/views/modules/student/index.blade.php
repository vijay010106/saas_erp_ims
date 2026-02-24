@extends('layouts.app')
@section('title', 'Students Management')

@push('styles')
<style>
.stat-card { border-radius: 12px; padding: 18px 20px; color: #fff; display: flex; align-items: center; gap: 16px; }
.stat-card .stat-icon { width: 52px; height: 52px; border-radius: 12px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 22px; }
.stat-card .stat-num { font-size: 1.8rem; font-weight: 700; line-height: 1; }
.stat-card .stat-lbl { font-size: .82rem; opacity: .85; }
.category-badge { font-size: .72rem; padding: 2px 7px; border-radius: 20px; }
.student-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e7ff; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Student Management</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Students</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2 flex-wrap">
            <a href="{{ route('students.promotion') }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-level-up-alt me-1"></i> Promotion</a>
            <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i> New Admission</a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#3D5EE1,#5e7df8)">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div><div class="stat-num">{{ $students->count() }}</div><div class="stat-lbl">Total Students</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#28a745,#4fd679)">
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            <div><div class="stat-num">{{ $students->where('status','active')->count() }}</div><div class="stat-lbl">Active</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#fd7e14,#ffa94d)">
            <div class="stat-icon"><i class="fas fa-mars"></i></div>
            <div><div class="stat-num">{{ $students->where('gender','male')->count() }}</div><div class="stat-lbl">Boys</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#e83e8c,#f77db7)">
            <div class="stat-icon"><i class="fas fa-venus"></i></div>
            <div><div class="stat-num">{{ $students->where('gender','female')->count() }}</div><div class="stat-lbl">Girls</div></div>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ request('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Sections</option>
                    @foreach($sections as $sec)
                        <option value="{{ $sec->id }}" {{ request('section_id')==$sec->id?'selected':'' }}>{{ optional($sec->schoolClass)->name }} – {{ $sec->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Gender</label>
                <select name="gender" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="male" {{ request('gender')=='male'?'selected':'' }}>Male</option>
                    <option value="female" {{ request('gender')=='female'?'selected':'' }}>Female</option>
                    <option value="other" {{ request('gender')=='other'?'selected':'' }}>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Category</label>
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach(['GEN','OBC','SC','ST','EWS'] as $cat)
                        <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Search</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Name / Admission No." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    @if(request()->hasAny(['class_id','section_id','search','gender','category']))
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                </div>
            </div>
            <div class="col-md-1 text-end">
                <span class="badge bg-primary rounded-pill">{{ $students->count() }}</span>
            </div>
        </form>
    </div>
</div>

{{-- STUDENT TABLE --}}
<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Adm. No. / Roll</th>
                        <th>Class / Section</th>
                        <th>Father Name</th>
                        <th>Contact</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                    <tr>
                        <td class="text-muted small">{{ $i + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $student->student_photo ? asset('storage/'.$student->student_photo) : asset('assets/img/profiles/avatar-01.jpg') }}" class="student-avatar" alt="">
                                <div>
                                    <a href="{{ route('students.show', $student->id) }}" class="fw-semibold text-dark">{{ $student->first_name }} {{ $student->last_name }}</a>
                                    <div class="small text-muted">{{ $student->gender == 'male' ? '♂ Male' : ($student->gender == 'female' ? '♀ Female' : '⚧ Other') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $student->admission_number }}</span>
                            @if($student->roll_number)<div class="small text-muted">Roll: {{ $student->roll_number }}</div>@endif
                        </td>
                        <td>
                            <span class="badge bg-info-light text-info">{{ optional($student->schoolClass)->name }}</span>
                            <span class="text-muted small">– {{ optional($student->section)->name }}</span>
                        </td>
                        <td>{{ optional($student->parent)->father_name ?? '—' }}
                            @if(optional($student->parent)->father_phone)
                                <div class="small text-muted">{{ $student->parent->father_phone }}</div>
                            @endif
                        </td>
                        <td>{{ $student->phone ?? '—' }}</td>
                        <td>
                            @php
                                $catColor = ['GEN'=>'secondary','OBC'=>'info','SC'=>'warning','ST'=>'danger','EWS'=>'success'][$student->category ?? 'GEN'] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $catColor }}-light text-{{ $catColor }} category-badge">{{ $student->category ?? 'GEN' }}</span>
                        </td>
                        <td>
                            @php
                                $sColor = ['active'=>'success','inactive'=>'secondary','graduated'=>'primary','left'=>'warning'][$student->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $sColor }}-light text-{{ $sColor }}">{{ ucfirst($student->status) }}</span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm bg-info-light" title="View Profile"><i class="feather-eye"></i></a>
                                <a href="{{ route('students.id_card', $student->id) }}" class="btn btn-sm btn-outline-primary" title="ID Card" target="_blank"><i class="fas fa-id-card"></i></a>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm bg-success-light" title="Edit"><i class="feather-edit"></i></a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm bg-danger-light" title="Delete" onclick="return confirm('Delete {{ $student->first_name }}?')"><i class="feather-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-user-graduate fa-2x mb-2 d-block opacity-25"></i>
                        No students found. <a href="{{ route('students.create') }}">Add first student →</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
