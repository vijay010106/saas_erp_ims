@extends('layouts.app')
@section('title', 'Exam Schedule — {{ $exam->name }}')

@push('styles')
<style>
.sch-row { border-radius: 10px; border: 1px solid #e0e7ff; padding: 10px 14px; margin-bottom: 8px; transition:.2s; }
.sch-row:hover { border-color: #3D5EE1; box-shadow: 0 2px 8px rgba(61,94,225,.08); }
.sch-num { width: 28px; height: 28px; background: #3D5EE1; color: white; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Exam Schedule</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('school.exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Schedule — {{ $exam->name }}</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('school.exams.marks_entry') }}?exam_id={{ $exam->id }}" class="btn btn-warning btn-sm"><i class="fas fa-pen me-1"></i> Enter Marks</a>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addScheduleModal"><i class="fas fa-plus me-1"></i> Add Schedule</button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- EXAM INFO BANNER --}}
<div class="alert alert-primary d-flex gap-3 align-items-center mb-3">
    <i class="fas fa-info-circle fa-lg"></i>
    <div>
        <strong>{{ $exam->name }}</strong> &nbsp;·&nbsp; Type: {{ optional($exam->examType)->name }}
        &nbsp;·&nbsp; Year: {{ optional($exam->academicYear)->name }}
        &nbsp;·&nbsp; {{ $exam->start_date->format('d M Y') }} → {{ $exam->end_date->format('d M Y') }}
        &nbsp;·&nbsp; <span class="badge bg-{{ $exam->status=='ongoing'?'info':($exam->status=='completed'?'success':'warning text-dark') }}">{{ ucfirst($exam->status) }}</span>
    </div>
</div>

<div class="row g-4">
    {{-- SCHEDULE LIST --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-semibold">
                📅 Subject Schedules <span class="badge bg-primary ms-2">{{ $exam->schedules->count() }}</span>
            </div>
            <div class="card-body">
                @forelse($exam->schedules->sortBy('exam_date') as $i => $sch)
                <div class="sch-row d-flex align-items-center gap-3 flex-wrap">
                    <div class="sch-num">{{ $i+1 }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ optional($sch->subject)->name }}</div>
                        <div class="small text-muted">
                            Class: {{ optional($sch->schoolClass)->name }}
                            &nbsp;·&nbsp; {{ $sch->exam_date->format('d M Y') }}
                            &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($sch->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($sch->end_time)->format('h:i A') }}
                            @if($sch->room_no) &nbsp;·&nbsp; Room: {{ $sch->room_no }} @endif
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="small text-muted">Max</div>
                        <span class="badge bg-primary">{{ $sch->max_marks }}</span>
                    </div>
                    <div class="text-center">
                        <div class="small text-muted">Pass</div>
                        <span class="badge bg-warning text-dark">{{ $sch->min_marks }}</span>
                    </div>
                    <div class="text-center ms-2">
                        <a href="{{ route('school.exams.marks_entry') }}?exam_id={{ $exam->id }}&schedule_id={{ $sch->id }}" class="btn btn-xs btn-sm bg-info-light" title="Enter Marks">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('school.exams.schedule.destroy', $sch->id) }}" method="POST" class="d-inline ms-1">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Remove this schedule?')"><i class="feather-trash"></i></button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-25"></i>
                    No schedule entries yet. Add subject schedules on the right.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ADD SCHEDULE FORM --}}
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white fw-semibold"><i class="fas fa-plus me-2"></i>Add Subject Schedule</div>
            <div class="card-body">
                <form action="{{ route('school.exams.schedule.store', $exam->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select form-select-sm" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select form-select-sm" required>
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subj)
                                <option value="{{ $subj->id }}">{{ $subj->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Exam Date <span class="text-danger">*</span></label>
                        <input type="date" name="exam_date" class="form-control form-control-sm" required
                               min="{{ $exam->start_date->format('Y-m-d') }}" max="{{ $exam->end_date->format('Y-m-d') }}">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Start Time</label>
                            <input type="time" name="start_time" class="form-control form-control-sm" value="09:00">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">End Time</label>
                            <input type="time" name="end_time" class="form-control form-control-sm" value="12:00">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label small">Max Marks <span class="text-danger">*</span></label>
                            <input type="number" name="max_marks" class="form-control form-control-sm" required min="1" value="100">
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Pass Marks <span class="text-danger">*</span></label>
                            <input type="number" name="min_marks" class="form-control form-control-sm" required min="0" value="33">
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Room No.</label>
                            <input type="text" name="room_no" class="form-control form-control-sm" placeholder="e.g. R1">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-sm mt-1"><i class="fas fa-plus me-1"></i> Add to Schedule</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
