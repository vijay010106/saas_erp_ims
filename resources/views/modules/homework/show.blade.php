@extends('layouts.app')
@section('title', 'Homework — {{ $homework->title }}')

@push('styles')
<style>
.tracker-row.submitted   { background: #f0fff4; }
.tracker-row.late        { background: #fffdf0; }
.tracker-row.not-sub     { background: #fffafa; }
.tracker-row.graded      { background: #f0f4ff; }
.sub-status { font-size: .72rem; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
.sub-on-time { background:#d4edda; color:#155724; }
.sub-late    { background:#fff3cd; color:#856404; }
.sub-graded  { background:#cce5ff; color:#004085; }
.sub-none    { background:#f8d7da; color:#721c24; }
.late-badge  { font-size: .68rem; background: #fff3cd; color:#856404; padding: 1px 6px; border-radius: 10px; }
.penalty-badge { font-size:.68rem; background:#f8d7da; color:#721c24; padding: 1px 6px; border-radius: 10px; }
.info-chip { font-size:.72rem; padding: 3px 10px; border-radius: 20px; background:#e8eeff; color:#3D5EE1; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ $homework->title }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('homework.index') }}">Homework</a></li>
                <li class="breadcrumb-item active">Submission Tracker</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('homework.edit', $homework->id) }}" class="btn btn-outline-secondary btn-sm"><i class="feather-edit me-1"></i>Edit</a>
            @if($homework->status === 'active')
            <form action="{{ route('homework.status', $homework->id) }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="status" value="closed">
                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Close this homework?')"><i class="fas fa-lock me-1"></i>Close</button>
            </form>
            @endif
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-4">
    {{-- LEFT: HOMEWORK DETAILS --}}
    <div class="col-md-4">
        {{-- DETAILS CARD --}}
        <div class="card mb-3">
            @php
                $dueStatus = $homework->due_status;
                $dueColors = ['upcoming'=>'success','late_allowed'=>'warning','overdue'=>'danger','closed'=>'secondary'];
                $dueLabels = ['upcoming'=>'📅 Active','late_allowed'=>'⚠️ Late Allowed','overdue'=>'❌ Overdue','closed'=>'🔒 Closed'];
                $bc = $dueColors[$dueStatus] ?? 'primary';
            @endphp
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">📋 Homework Info</span>
                <span class="badge bg-{{ $bc }}">{{ $dueLabels[$dueStatus] }}</span>
            </div>
            <div class="card-body">
                @foreach([
                    ['Class',    optional($homework->schoolClass)->name . (optional($homework->section)->name ? ' — '.optional($homework->section)->name : '')],
                    ['Subject',  optional($homework->subject)->name],
                    ['Assigned', $homework->assigned_date->format('d M Y')],
                    ['Due',      $homework->due_date->format('d M Y').' '.substr($homework->due_time,0,5)],
                    ['Max Marks',$homework->max_marks],
                    ['Type',     ucfirst($homework->submission_type).' submission'],
                ] as [$lbl, $val])
                <div class="d-flex justify-content-between border-bottom pb-1 mb-1 small">
                    <span class="text-muted">{{ $lbl }}</span>
                    <span class="fw-semibold">{{ $val }}</span>
                </div>
                @endforeach

                @if($homework->allow_late_submission)
                <div class="d-flex gap-1 flex-wrap mt-2">
                    <span class="late-badge">⏰ Late OK</span>
                    <span class="penalty-badge">−{{ $homework->late_penalty_per_day }}%/day</span>
                    @if($homework->max_late_days)<span class="info-chip">Max {{ $homework->max_late_days }} days</span>@endif
                </div>
                @else
                <div class="text-danger small mt-2"><i class="fas fa-lock me-1"></i>Late submissions blocked</div>
                @endif

                @if($homework->description)
                <div class="mt-2 p-2 bg-light rounded small">{{ $homework->description }}</div>
                @endif
            </div>
        </div>

        {{-- REFERENCE ATTACHMENTS --}}
        @if($homework->attachments->count())
        <div class="card mb-3">
            <div class="card-header fw-semibold">📎 Reference Files ({{ $homework->attachments->count() }})</div>
            <div class="card-body p-2">
                @foreach($homework->attachments as $att)
                <div class="d-flex align-items-center gap-2 border rounded p-2 mb-1">
                    <i class="fas fa-file-{{ in_array($att->file_type,['pdf']) ? 'pdf text-danger' : (in_array($att->file_type,['jpg','jpeg','png']) ? 'image text-success' : 'alt text-primary') }} fa-lg"></i>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="small fw-semibold text-truncate">{{ $att->file_name }}</div>
                        <div class="text-muted" style="font-size:.68rem">{{ $att->file_size_human }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ asset('storage/'.$att->file_path) }}" class="btn btn-xs btn-sm bg-info-light" target="_blank" title="Download"><i class="fas fa-download"></i></a>
                        <form action="{{ route('homework.attachment.delete', $att->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Remove?')"><i class="feather-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- SUBMISSION STATS --}}
        <div class="card">
            <div class="card-header fw-semibold">📊 Submission Stats</div>
            <div class="card-body">
                <div class="row text-center g-2">
                    @foreach([
                        ['total',         $submissionStats['total'],       'primary',   'Total Students'],
                        ['submitted',     $submissionStats['submitted'],    'success',   'Submitted'],
                        ['not_submitted', $submissionStats['not_submitted'],'danger',    'Not Submitted'],
                        ['late',          $submissionStats['late'],         'warning',   'Late'],
                        ['graded',        $submissionStats['graded'],       'info',      'Graded'],
                    ] as [$key,$val,$clr,$lbl])
                    <div class="col-6">
                        <div class="p-2 bg-{{ $clr }}-light rounded">
                            <div class="fs-4 fw-bold text-{{ $clr }}">{{ $val }}</div>
                            <div class="small text-muted">{{ $lbl }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($submissionStats['total'] > 0)
                <div class="mt-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Completion</span>
                        <span class="fw-bold">{{ round(($submissionStats['submitted']/$submissionStats['total'])*100) }}%</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-success" style="width:{{ round(($submissionStats['submitted']/$submissionStats['total'])*100) }}%"></div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: SUBMISSION TRACKER --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">👥 Student Submission Tracker</span>
                @if($submissionStats['submitted'] > 0)
                <form action="{{ route('homework.bulk_grade', $homework->id) }}" method="POST" id="bulkGradeForm">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Save all marks?')"><i class="fas fa-check-double me-1"></i>Save All Marks</button>
                </form>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover border-0 mb-0">
                        <thead class="student-thread">
                            <tr>
                                <th>Student</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Submitted At</th>
                                <th class="text-center">File</th>
                                <th class="text-center">Marks / {{ $homework->max_marks }}</th>
                                <th class="text-center">Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            @php $sub = $submissionMap->get($student->id); @endphp
                            <tr class="tracker-row {{ $sub ? ($sub->is_late ? 'late' : ($sub->status === 'graded' ? 'graded' : 'submitted')) : 'not-sub' }}">
                                <td>
                                    <div class="fw-semibold small">{{ $student->first_name }} {{ $student->last_name }}</div>
                                    <div class="text-muted" style="font-size:.68rem">{{ $student->admission_number }}</div>
                                </td>
                                <td class="text-center">
                                    @if($sub)
                                        @if($sub->status === 'graded')
                                            <span class="sub-status sub-graded">✅ Graded</span>
                                        @elseif($sub->is_late)
                                            <span class="sub-status sub-late">⚠️ Late +{{ $sub->late_days }}d</span>
                                        @else
                                            <span class="sub-status sub-on-time">✅ On Time</span>
                                        @endif
                                    @else
                                        <span class="sub-status sub-none">❌ Pending</span>
                                    @endif
                                </td>
                                <td class="text-center small">
                                    {{ $sub ? $sub->submitted_at->format('d M H:i') : '—' }}
                                </td>
                                <td class="text-center">
                                    @if($sub && $sub->file_path)
                                    <a href="{{ asset('storage/'.$sub->file_path) }}" target="_blank" class="btn btn-xs btn-sm bg-info-light" title="{{ $sub->file_name }}">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    @elseif($sub && $sub->submission_text)
                                    <button class="btn btn-xs btn-sm bg-success-light" onclick="showText('{{ addslashes($sub->submission_text) }}')" title="View text"><i class="fas fa-eye"></i></button>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($sub)
                                    <form action="{{ route('homework.grade', $sub->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <div class="input-group input-group-sm" style="width:120px; margin: 0 auto">
                                            <input type="number" name="marks_obtained" class="form-control form-control-sm text-center"
                                                   value="{{ $sub->marks_obtained }}"
                                                   min="0" max="{{ $homework->max_marks }}" step="0.5"
                                                   placeholder="—">
                                            @if($sub->is_late && $homework->late_penalty_per_day)
                                            <span class="input-group-text bg-warning text-dark p-1" style="font-size:.65rem" title="−{{ $homework->late_penalty_per_day }}%×{{ $sub->late_days }} days late penalty">
                                                −{{ min(100, $sub->late_days * $homework->late_penalty_per_day) }}%
                                            </span>
                                            @endif
                                        </div>
                                        @if($sub->final_marks !== null && $sub->is_late)
                                        <div style="font-size:.65rem; color:#dc3545">Final: {{ $sub->final_marks }}</div>
                                        @endif
                                        <input type="hidden" name="status" value="graded">
                                        <input type="hidden" name="teacher_remarks" value="{{ $sub->teacher_remarks }}">
                                        <button type="submit" class="btn btn-xs btn-sm bg-primary-light mt-1">Save</button>
                                    </form>
                                    @else
                                    <span class="text-muted small">Not submitted</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($sub && $sub->grade)
                                    @php
                                        $gc = ['A+'=>'success','A'=>'success','B+'=>'info','B'=>'info','C'=>'warning','D'=>'warning','F'=>'danger'];
                                    @endphp
                                    <span class="badge bg-{{ $gc[$sub->grade]??'secondary' }}">{{ $sub->grade }}</span>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('homework.submit_form', [$homework->id, $student->id]) }}"
                                       class="btn btn-xs btn-sm {{ $sub ? 'bg-warning-light' : 'bg-primary-light' }}"
                                       title="{{ $sub ? 'Resubmit' : 'Enter Submission' }}">
                                        <i class="fas fa-{{ $sub ? 'redo' : 'upload' }}"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TEXT VIEWER MODAL --}}
<div class="modal fade" id="textModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header fw-semibold">📝 Submission Text</div>
            <div class="modal-body" id="submissionTextBody" style="white-space: pre-wrap; font-family: monospace; font-size:.85rem; max-height:400px; overflow-y:auto"></div>
            <div class="modal-footer py-2"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showText(text) {
    document.getElementById('submissionTextBody').textContent = text;
    new bootstrap.Modal(document.getElementById('textModal')).show();
}
</script>
@endpush
