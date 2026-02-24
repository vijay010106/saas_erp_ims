@extends('layouts.app')

@section('title', 'Timetable')

@push('styles')
<style>
.timetable-grid th { text-align: center; padding: 10px 8px; font-size: 0.8rem; }
.timetable-grid td { padding: 8px; vertical-align: middle; min-width: 120px; }
.timetable-slot { background: #f0f4ff; border-radius: 6px; padding: 6px 8px; font-size: 0.75rem; cursor: pointer; border-left: 3px solid #3D5EE1; transition: all 0.2s; }
.timetable-slot:hover { background: #3D5EE1; color: white; }
.timetable-slot .subject-name { font-weight: 600; }
.timetable-slot .teacher-name { color: #666; font-size: 0.7rem; }
.timetable-slot:hover .teacher-name { color: #cce; }
.empty-slot { background: #fafafa; border-radius: 6px; text-align: center; min-height: 52px; border: 2px dashed #dee2e6; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
.empty-slot:hover { border-color: #3D5EE1; background: #f0f4ff; }
.clash-alert { border-left: 4px solid #f44336; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Timetable</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Timetable</li>
            </ul>
        </div>
        <div class="col-auto text-end">
            <a href="{{ route('school.academics.periods.index') }}" class="btn btn-outline-primary me-2"><i class="fas fa-clock"></i> Manage Periods</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_timetable_entry"><i class="fas fa-plus"></i> Add Entry</button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show clash-alert">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Timetable filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('school.academics.timetable.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1">Filter by Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Classes --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Filter by Section</label>
                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Sections --</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>{{ optional($section->schoolClass)->name }} - {{ $section->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

{{-- Timetable Grid --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered timetable-grid mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Period / Day</th>
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                            <th>{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($periods as $period)
                    <tr>
                        <td class="fw-bold text-center">
                            <span class="d-block">{{ $period->name }}</span>
                            <small class="text-muted">{{ $period->start_time }} - {{ $period->end_time }}</small>
                        </td>
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                        <td>
                            @php
                                $entry = isset($timetableMap[$period->id][$day]) ? $timetableMap[$period->id][$day] : null;
                            @endphp
                            @if($entry)
                                <div class="timetable-slot" title="Click to remove" data-id="{{ $entry->id }}">
                                    <div class="subject-name">{{ optional($entry->subject)->name ?? '—' }}</div>
                                    <div class="teacher-name">{{ optional($entry->teacher)->name ?? 'No Teacher' }}</div>
                                    <form action="{{ route('school.academics.timetable.destroy', $entry->id) }}" method="POST" class="d-inline mt-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm px-1 py-0 text-danger border-0 bg-transparent" onclick="return confirm('Remove this entry?')" title="Delete">✕</button>
                                    </form>
                                </div>
                            @else
                                <div class="empty-slot" data-period="{{ $period->id }}" data-day="{{ $day }}" onclick="openAddModal('{{ $period->id }}', '{{ $day }}')">
                                    <i class="fas fa-plus text-muted"></i>
                                </div>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No periods set up. <a href="{{ route('school.academics.periods.index') }}">Go to Period Setup →</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Timetable Entry Modal --}}
<div class="modal fade" id="add_timetable_entry" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Timetable Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info small"><i class="fas fa-shield-alt me-1"></i> <strong>Auto Clash Detection enabled.</strong> The system will reject entries that conflict with an existing teacher or class slot.</div>
                <form action="{{ route('school.academics.timetable.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Day <span class="text-danger">*</span></label>
                            <select name="day" id="modal_day" class="form-select" required>
                                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $d)
                                    <option>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Period <span class="text-danger">*</span></label>
                            <select name="period_id" id="modal_period" class="form-select" required>
                                <option value="">-- Select Period --</option>
                                @foreach($periods as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->start_time }} - {{ $p->end_time }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Select Class --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Section</label>
                            <select name="section_id" class="form-select">
                                <option value="">-- All Sections --</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ optional($section->schoolClass)->name }} - {{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">-- Select Subject --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Teacher</label>
                            <select name="teacher_id" class="form-select">
                                <option value="">-- No Teacher --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">Add to Timetable</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openAddModal(periodId, day) {
    document.getElementById('modal_period').value = periodId;
    document.getElementById('modal_day').value = day;
    var modal = new bootstrap.Modal(document.getElementById('add_timetable_entry'));
    modal.show();
}
</script>
@endpush
