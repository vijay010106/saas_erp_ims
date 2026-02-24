@extends('layouts.app')
@section('title', 'All Submissions')

@push('styles')
<style>
.sub-row-late { background: #fffdf0 !important; }
.status-pill { font-size:.72rem; padding: 3px 10px; border-radius: 20px; font-weight: 700; }
.pill-submitted { background:#d4edda; color:#155724; }
.pill-late      { background:#fff3cd; color:#856404; }
.pill-graded    { background:#cce5ff; color:#004085; }
.pill-returned  { background:#d1ecf1; color:#0c5460; }
.pill-resubmit  { background:#f8d7da; color:#721c24; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">All Submissions</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('homework.index') }}">Homework</a></li>
                <li class="breadcrumb-item active">Submissions</li>
            </ul>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total',     $stats['total'],   '#3D5EE1', 'fas fa-inbox'],
        ['On Time',   $stats['on_time'], '#28a745', 'fas fa-clock'],
        ['Late',      $stats['late'],    '#ffc107', 'fas fa-hourglass-end'],
        ['Graded',    $stats['graded'],  '#17a2b8', 'fas fa-star'],
        ['Pending',   $stats['pending'], '#dc3545', 'fas fa-exclamation'],
    ] as [$lbl, $val, $clr, $icon])
    <div class="col-6 col-md">
        <div class="card border-0 text-white text-center p-3" style="background:{{ $clr }}">
            <i class="{{ $icon }} fa-lg mb-1"></i>
            <div class="fs-4 fw-bold">{{ $val }}</div>
            <div class="small">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['submitted','graded','returned','resubmit'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="is_late" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">On Time + Late</option>
                    <option value="1" {{ request('is_late')==='1'?'selected':'' }}>Late Only ⚠️</option>
                </select>
            </div>
            @if(request()->hasAny(['status','is_late']))
            <div class="col-auto"><a href="{{ route('homework.submissions') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a></div>
            @endif
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover border-0 mb-0">
                <thead class="student-thread">
                    <tr>
                        <th>Student</th>
                        <th>Homework</th>
                        <th>Class</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Submitted</th>
                        <th class="text-center">Late</th>
                        <th class="text-center">Marks</th>
                        <th class="text-center">Grade</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $sub)
                    <tr class="{{ $sub->is_late ? 'sub-row-late' : '' }}">
                        <td>
                            <div class="fw-semibold small">{{ optional($sub->student)->first_name }} {{ optional($sub->student)->last_name }}</div>
                            <div class="text-muted" style="font-size:.68rem">{{ optional($sub->student)->admission_number }}</div>
                        </td>
                        <td>
                            <a href="{{ route('homework.show', optional($sub->homework)->id) }}" class="fw-semibold small text-primary">
                                {{ Str::limit(optional($sub->homework)->title, 35) }}
                            </a>
                        </td>
                        <td class="small">{{ optional(optional($sub->homework)->schoolClass)->name }}</td>
                        <td class="text-center">
                            @php $statusClass = ['submitted'=>'pill-submitted','graded'=>'pill-graded','returned'=>'pill-returned','resubmit'=>'pill-resubmit']; @endphp
                            <span class="status-pill {{ $statusClass[$sub->status] ?? 'pill-submitted' }}">{{ ucfirst($sub->status) }}</span>
                        </td>
                        <td class="text-center small">
                            {{ optional($sub->submitted_at)->format('d M Y H:i') ?? '—' }}
                        </td>
                        <td class="text-center">
                            @if($sub->is_late)
                                <span class="badge bg-warning text-dark">+{{ $sub->late_days }}d late</span>
                                @if($sub->late_penalty_applied > 0)
                                <br><span class="badge bg-danger" style="font-size:.65rem">−{{ $sub->late_penalty_applied }}% penalty</span>
                                @endif
                            @else
                                <span class="badge bg-success">✅ On time</span>
                            @endif
                        </td>
                        <td class="text-center small">
                            @if($sub->marks_obtained !== null)
                                <div class="fw-bold">{{ $sub->final_marks }} / {{ optional($sub->homework)->max_marks }}</div>
                                @if($sub->is_late && $sub->late_penalty_applied > 0)
                                <div class="text-muted" style="font-size:.65rem">Raw: {{ $sub->marks_obtained }}</div>
                                @endif
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sub->grade)
                            @php $gc = ['A+'=>'success','A'=>'success','B+'=>'info','B'=>'info','C'=>'warning','D'=>'warning','F'=>'danger']; @endphp
                            <span class="badge bg-{{ $gc[$sub->grade]??'secondary' }}">{{ $sub->grade }}</span>
                            @else<span class="text-muted">—</span>@endif
                        </td>
                        <td>
                            @if($sub->file_path)
                            <a href="{{ asset('storage/'.$sub->file_path) }}" class="btn btn-xs btn-sm bg-info-light" target="_blank" title="{{ $sub->file_name }}"><i class="fas fa-download"></i></a>
                            @elseif($sub->submission_text)
                            <span class="badge bg-light text-dark border" title="{{ Str::limit($sub->submission_text, 60) }}"><i class="fas fa-align-left"></i> Text</span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>No submissions found.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
