@extends('layouts.app')
@section('title', 'Homework & Assignments')

@push('styles')
<style>
.hw-card { border-radius: 12px; border: 2px solid #e8eeff; transition:.2s; overflow: hidden; }
.hw-card:hover { border-color: #3D5EE1; box-shadow: 0 4px 16px rgba(61,94,225,.12); transform: translateY(-1px); }
.hw-status-bar { height: 4px; }
.stat-card { border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 14px; color: white; }
.stat-icon { width: 46px; height: 46px; border-radius: 10px; background: rgba(255,255,255,.25); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
.hw-meta span { font-size: .72rem; color: #888; }
.due-badge { font-size: .72rem; padding: 3px 10px; border-radius: 20px; font-weight: 700; }
.due-upcoming { background: #d4edda; color: #155724; }
.due-late_allowed { background: #fff3cd; color: #856404; }
.due-overdue { background: #f8d7da; color: #721c24; }
.due-closed { background: #e2e3e5; color: #383d41; }
.sub-progress { height: 6px; border-radius: 3px; background: #e9ecef; overflow: hidden; margin-top: 4px; }
.sub-fill { height: 100%; border-radius: 3px; background: #3D5EE1; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Homework & Assignments</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Homework</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('homework.submissions') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-inbox me-1"></i> All Submissions</a>
            <a href="{{ route('homework.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Assign Homework</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#3D5EE1,#5e7df8)">
            <div class="stat-icon"><i class="fas fa-book-open"></i></div>
            <div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div><div class="small">Total</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#28a745,#4fd679)">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div><div class="fs-3 fw-bold">{{ $stats['active'] }}</div><div class="small">Active</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#dc3545,#f76877)">
            <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div><div class="fs-3 fw-bold">{{ $stats['overdue'] }}</div><div class="small">Overdue</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#fd7e14,#ffaa5b)">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="fs-3 fw-bold">{{ $stats['pending_grade'] }}</div><div class="small">Pending Grade</div></div>
        </div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ request('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}" {{ request('subject_id')==$sub->id?'selected':'' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active"  {{ request('status')=='active'?'selected':''  }}>Active</option>
                    <option value="draft"   {{ request('status')=='draft'?'selected':''   }}>Draft</option>
                    <option value="closed"  {{ request('status')=='closed'?'selected':''  }}>Closed</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title..." value="{{ request('search') }}" onchange="this.form.submit()">
            </div>
            @if(request()->hasAny(['class_id','subject_id','status','search']))
            <div class="col-md-1"><a href="{{ route('homework.index') }}" class="btn btn-outline-secondary btn-sm">✕</a></div>
            @endif
        </form>
    </div>
</div>

{{-- HOMEWORK CARDS --}}
@if($homeworks->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fas fa-book-open fa-3x mb-3 d-block opacity-25"></i>
    <h5>No homework assigned yet.</h5>
    <a href="{{ route('homework.create') }}" class="btn btn-primary mt-2">Assign First Homework →</a>
</div>
@else
<div class="row g-3">
    @foreach($homeworks as $hw)
    @php
        $dueStatus  = $hw->due_status;
        $statusClr  = ['upcoming'=>'#28a745','late_allowed'=>'#ffc107','overdue'=>'#dc3545','closed'=>'#6c757d'];
        $barColor   = $statusClr[$dueStatus] ?? '#3D5EE1';
        $submitted  = $hw->submissions->count();
        $totalStudents = max(1, $submitted); // placeholder; real count from show page
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="hw-card h-100">
            <div class="hw-status-bar" style="background: {{ $barColor }}"></div>
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0" style="max-width:220px">{{ $hw->title }}</h6>
                    <span class="due-badge due-{{ $dueStatus }}">
                        @switch($dueStatus)
                            @case('upcoming') 📅 Active @break
                            @case('late_allowed') ⚠️ Late OK @break
                            @case('overdue') ❌ Overdue @break
                            @case('closed') 🔒 Closed @break
                        @endswitch
                    </span>
                </div>

                <div class="hw-meta d-flex flex-wrap gap-2 mb-2">
                    <span><i class="fas fa-school me-1"></i>{{ optional($hw->schoolClass)->name }}</span>
                    <span><i class="fas fa-book me-1"></i>{{ optional($hw->subject)->name }}</span>
                    <span><i class="fas fa-calendar me-1"></i>Due: <strong>{{ $hw->due_date->format('d M') }}</strong> {{ substr($hw->due_time, 0, 5) }}</span>
                    <span><i class="fas fa-star me-1"></i>{{ $hw->max_marks }} marks</span>
                    @if($hw->attachments->count())
                    <span><i class="fas fa-paperclip me-1"></i>{{ $hw->attachments->count() }} file(s)</span>
                    @endif
                </div>

                @if($hw->description)
                <p class="small text-muted mb-2" style="min-height:32px">{{ Str::limit($hw->description, 80) }}</p>
                @endif

                {{-- SUBMISSION PROGRESS --}}
                <div class="mb-2">
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Submissions</span>
                        <span class="fw-bold text-primary">{{ $submitted }}</span>
                    </div>
                    <div class="sub-progress">
                        <div class="sub-fill" style="width:{{ $submitted>0?min(100,$submitted*10):0 }}%"></div>
                    </div>
                </div>

                {{-- LATE POLICY TAG --}}
                @if($hw->allow_late_submission)
                <div class="small text-warning mb-2">
                    <i class="fas fa-clock me-1"></i>Late: −{{ $hw->late_penalty_per_day }}%/day
                    @if($hw->max_late_days) (max {{ $hw->max_late_days }}d) @endif
                </div>
                @endif

                {{-- ACTIONS --}}
                <div class="d-flex gap-1 mt-2 flex-wrap">
                    <a href="{{ route('homework.show', $hw->id) }}" class="btn btn-sm btn-primary btn-xs flex-grow-1">
                        <i class="fas fa-eye me-1"></i>View Tracker
                    </a>
                    <a href="{{ route('homework.edit', $hw->id) }}" class="btn btn-sm bg-success-light btn-xs"><i class="feather-edit"></i></a>
                    <form action="{{ route('homework.destroy', $hw->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm bg-danger-light btn-xs" onclick="return confirm('Delete this homework?')"><i class="feather-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
