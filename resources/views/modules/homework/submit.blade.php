@extends('layouts.app')
@section('title', 'Submit Homework')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Submit Homework</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('homework.index') }}">Homework</a></li>
                <li class="breadcrumb-item"><a href="{{ route('homework.show', $homework->id) }}">{{ Str::limit($homework->title, 40) }}</a></li>
                <li class="breadcrumb-item active">Submit</li>
            </ul>
        </div>
    </div>
</div>

{{-- LATE BANNER --}}
@if($isLate && $homework->allow_late_submission)
<div class="alert alert-warning d-flex align-items-start gap-2">
    <i class="fas fa-exclamation-triangle fa-lg mt-1"></i>
    <div>
        <strong>⚠️ Late Submission</strong> — This homework was due on {{ $dueDateTime->format('d M Y H:i') }}.
        You are <strong>{{ $lateDays }} day(s)</strong> late.
        @if($homework->late_penalty_per_day > 0)
        A penalty of <strong>{{ min(100, $lateDays * $homework->late_penalty_per_day) }}%</strong>
        ({{ $homework->late_penalty_per_day }}% × {{ $lateDays }} days) will be applied to marks.
        @endif
    </div>
</div>
@elseif($isLate && !$homework->allow_late_submission)
<div class="alert alert-danger">
    <i class="fas fa-lock me-2"></i>
    <strong>Submissions Closed.</strong> The due date was {{ $dueDateTime->format('d M Y H:i') }} and late submissions are not allowed for this homework.
</div>
@elseif(!$isLate)
<div class="alert alert-success d-flex align-items-center gap-2">
    <i class="fas fa-check-circle fa-lg"></i>
    <div>
        Submission open until <strong>{{ $dueDateTime->format('d M Y H:i') }}</strong>.
        @php $remaining = now()->diffInHours($dueDateTime, false); @endphp
        @if($remaining > 0) <span class="badge bg-success ms-2">{{ $remaining }}h remaining</span> @endif
    </div>
</div>
@endif

<div class="row g-4">
    {{-- HOMEWORK INFO --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">📋 Homework Details</div>
            <div class="card-body">
                <h6 class="fw-bold">{{ $homework->title }}</h6>
                @if($homework->description)
                <p class="small text-muted">{{ $homework->description }}</p>
                @endif
                <div class="mt-2">
                    @foreach([
                        ['Subject', optional($homework->subject)->name],
                        ['Due',     $dueDateTime->format('d M Y H:i')],
                        ['Marks',   $homework->max_marks],
                        ['Type',    ucfirst($homework->submission_type)],
                    ] as [$l,$v])
                    <div class="d-flex justify-content-between border-bottom py-1 small">
                        <span class="text-muted">{{ $l }}</span>
                        <span class="fw-semibold">{{ $v }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- REFERENCE FILES --}}
        @if($homework->attachments->count())
        <div class="card mt-3">
            <div class="card-header fw-semibold small">📎 Reference Files</div>
            <div class="card-body p-2">
                @foreach($homework->attachments as $att)
                <a href="{{ asset('storage/'.$att->file_path) }}" target="_blank" class="d-flex align-items-center gap-2 border rounded p-2 mb-1 text-decoration-none">
                    <i class="fas fa-file-{{ in_array($att->file_type,['pdf']) ? 'pdf text-danger' : 'alt text-primary' }}"></i>
                    <span class="small text-truncate">{{ $att->file_name }}</span>
                    <i class="fas fa-download text-muted ms-auto small"></i>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- STUDENT INFO --}}
        <div class="card mt-3">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:46px;height:46px;font-weight:800;font-size:1.1rem">
                    {{ substr($student->first_name, 0, 1) }}
                </div>
                <div>
                    <div class="fw-bold">{{ $student->first_name }} {{ $student->last_name }}</div>
                    <div class="small text-muted">{{ $student->admission_number }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- SUBMISSION FORM --}}
    <div class="col-md-8">
        @if($existing)
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="fas fa-redo"></i>
            Resubmission — previous submission was on {{ $existing->submitted_at?->format('d M Y H:i') }}.
            @if($existing->status === 'graded') <strong class="ms-2">Already graded: {{ $existing->final_marks }}/{{ $homework->max_marks }} ({{ $existing->grade }})</strong> @endif
        </div>
        @endif

        @if(!$isLate || $homework->allow_late_submission)
        <form action="{{ route('homework.submit', [$homework->id, $student->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-header fw-semibold">📤 Submit Answer</div>
                <div class="card-body">
                    {{-- TEXT ANSWER --}}
                    @if(in_array($homework->submission_type, ['text','both']))
                    <div class="mb-3">
                        <label class="form-label">Text Answer</label>
                        <textarea name="submission_text" class="form-control" rows="6"
                            placeholder="Type your answer here...">{{ old('submission_text', optional($existing)->submission_text) }}</textarea>
                    </div>
                    @endif

                    {{-- FILE UPLOAD --}}
                    @if(in_array($homework->submission_type, ['file','both']))
                    <div class="mb-3">
                        <label class="form-label">Upload File <span class="text-muted small">(Max {{ $homework->max_file_size_mb }}MB)</span></label>
                        @if($existing && $existing->file_path)
                        <div class="alert alert-light border p-2 small mb-2">
                            Current file: <a href="{{ asset('storage/'.$existing->file_path) }}" target="_blank">{{ $existing->file_name }}</a>
                            ({{ $existing->file_size_human }}) — Upload a new file to replace it.
                        </div>
                        @endif
                        <input type="file" name="submission_file" class="form-control"
                            accept="{{ $homework->allowed_file_types ? implode(',', array_map(fn($t)=>'.'.$t, $homework->allowed_file_types)) : '*' }}">
                        @if($homework->allowed_file_types)
                        <div class="form-text">Accepted: {{ implode(', ', array_map('strtoupper', $homework->allowed_file_types)) }}</div>
                        @endif
                    </div>
                    @endif

                    @if($isLate && $homework->late_penalty_per_day > 0)
                    <div class="alert alert-warning p-2 small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        By submitting, you acknowledge a <strong>{{ min(100, $lateDays * $homework->late_penalty_per_day) }}% late penalty</strong> will be applied to your marks.
                    </div>
                    @endif
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('homework.show', $homework->id) }}" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-{{ $isLate ? 'warning' : 'primary' }} px-4">
                        <i class="fas fa-{{ $isLate ? 'clock' : 'paper-plane' }} me-1"></i>
                        {{ $isLate ? '⚠️ Submit (Late)' : '✅ Submit' }}
                    </button>
                </div>
            </div>
        </form>
        @else
        <div class="card border-danger">
            <div class="card-body text-center py-5 text-danger">
                <i class="fas fa-lock fa-3x mb-3 d-block"></i>
                <h5>Submission Closed</h5>
                <p class="text-muted">Late submissions are not allowed for this assignment.</p>
                <a href="{{ route('homework.show', $homework->id) }}" class="btn btn-outline-secondary mt-2">← Back</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
