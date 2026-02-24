@extends('layouts.app')
@section('title', 'Assign Homework')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Assign New Homework</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('homework.index') }}">Homework</a></li>
                <li class="breadcrumb-item active">New</li>
            </ul>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('homework.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        {{-- LEFT: MAIN DETAILS --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header fw-semibold">📝 Assignment Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required value="{{ old('title') }}" placeholder="e.g. Chapter 3 Questions, Science Project Report">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description / Instructions</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Detailed instructions for students...">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="classSelect" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ old('class_id')==$cls->id?'selected':'' }}>{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Section</label>
                            <select name="section_id" class="form-select">
                                <option value="">All Sections</option>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}" {{ old('section_id')==$sec->id?'selected':'' }}>{{ $sec->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}" {{ old('subject_id')==$sub->id?'selected':'' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FILE ATTACHMENTS --}}
            <div class="card mt-3">
                <div class="card-header fw-semibold">📎 Reference Files (Optional)</div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label small">Upload question papers, PDFs, images for students to reference</label>
                        <input type="file" name="attachments[]" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xlsx,.pptx">
                        <div class="form-text">Multiple files allowed. Max 20MB each.</div>
                    </div>
                    <div id="filePreview"></div>
                </div>
            </div>
        </div>

        {{-- RIGHT: SETTINGS --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header fw-semibold">⚙️ Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Assign Date <span class="text-danger">*</span></label>
                        <input type="date" name="assigned_date" class="form-control" required value="{{ old('assigned_date', date('Y-m-d')) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control" required value="{{ old('due_date') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Time <span class="text-danger">*</span></label>
                        <input type="time" name="due_time" class="form-control" required value="{{ old('due_time', '23:59') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Marks</label>
                        <input type="number" name="max_marks" class="form-control" value="{{ old('max_marks', 100) }}" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Submission Type</label>
                        <select name="submission_type" class="form-select">
                            <option value="file">File Upload Only</option>
                            <option value="text">Text Only</option>
                            <option value="both">File + Text</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Allowed File Types</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['pdf','doc','docx','jpg','jpeg','png','xlsx','pptx','mp4'] as $ft)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="allowed_file_types[]" value="{{ $ft }}" id="ft-{{ $ft }}" checked>
                                <label class="form-check-label small" for="ft-{{ $ft }}">{{ strtoupper($ft) }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max File Size (MB)</label>
                        <input type="number" name="max_file_size_mb" class="form-control" value="{{ old('max_file_size_mb', 10) }}" min="1" max="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active (published)</option>
                            <option value="draft">Draft</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- LATE SUBMISSION POLICY --}}
            <div class="card mt-3 border-warning">
                <div class="card-header bg-warning text-dark fw-semibold">⏰ Late Submission Policy</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="allow_late_submission" id="allowLate" value="1" onchange="toggleLateOptions(this)">
                        <label class="form-check-label fw-semibold" for="allowLate">Allow Late Submissions</label>
                    </div>
                    <div id="lateOptions" style="display:none">
                        <div class="mb-3">
                            <label class="form-label small">Penalty per Late Day (%)</label>
                            <div class="input-group">
                                <input type="number" name="late_penalty_per_day" class="form-control" value="{{ old('late_penalty_per_day', 5) }}" min="0" max="100">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text">E.g. 5% = 5 marks deducted per day for 100-mark HW</div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Max Late Days Allowed</label>
                            <input type="number" name="max_late_days" class="form-control" value="{{ old('max_late_days', 3) }}" min="0">
                            <div class="form-text">0 = unlimited</div>
                        </div>
                    </div>
                    @if(!old('allow_late_submission'))
                    <div class="alert alert-light border p-2 small mb-0">
                        <i class="fas fa-lock me-1 text-danger"></i> Late submissions will be <strong>blocked</strong> by default.
                    </div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i> Assign Homework</button>
                <a href="{{ route('homework.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function toggleLateOptions(el) {
    document.getElementById('lateOptions').style.display = el.checked ? 'block' : 'none';
}

// File preview
document.querySelector('input[type=file]').addEventListener('change', function () {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    Array.from(this.files).forEach(f => {
        const div = document.createElement('div');
        div.className = 'badge bg-light text-dark border me-1 mb-1 p-2';
        div.innerHTML = `📎 ${f.name} <span class="text-muted">(${(f.size/1024).toFixed(1)} KB)</span>`;
        preview.appendChild(div);
    });
});
</script>
@endpush
