@extends('layouts.app')
@section('title', isset($event) ? 'Edit Event' : 'Create Event')

@push('styles')
<style>
.color-swatch { width: 32px; height: 32px; border-radius: 8px; cursor: pointer; border: 3px solid transparent; transition:.15s; }
.color-swatch.selected { border-color: #000 !important; transform: scale(1.15); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ isset($event) ? '✏️ Edit Event' : '📅 Create New Event' }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                <li class="breadcrumb-item active">{{ isset($event) ? 'Edit' : 'Create' }}</li>
            </ul>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ isset($event) ? route('events.update', $event->id) : route('events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($event)) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header fw-semibold">📋 Event Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required value="{{ old('title', $event->title ?? '') }}" placeholder="e.g. Annual Sports Day, Independence Day">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Describe the event, schedule, venue details...">{{ old('description', $event->description ?? '') }}</textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Event Type <span class="text-danger">*</span></label>
                            <select name="event_type" class="form-select" required onchange="autoColor(this)">
                                @php $et = old('event_type', $event->event_type ?? 'event'); @endphp
                                @foreach(['event'=>'📅 General Event','holiday'=>'🎉 Holiday','exam'=>'📝 Exam','meeting'=>'🤝 Meeting','sports'=>'⚽ Sports','cultural'=>'🎭 Cultural','competition'=>'🏆 Competition','trip'=>'✈️ Trip','other'=>'📌 Other'] as $key => $label)
                                <option value="{{ $key }}" {{ $et === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                            <select name="target_audience" class="form-select" required>
                                @foreach(['all'=>'All','students'=>'Students Only','staff'=>'Staff Only','parents'=>'Parents Only'] as $k=>$v)
                                <option value="{{ $k }}" {{ old('target_audience', $event->target_audience ?? 'all') === $k ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic Year</label>
                            <input type="number" name="academic_year" class="form-control" value="{{ old('academic_year', $event->academic_year ?? now()->year) }}" min="2020" max="2030">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $event->location ?? '') }}" placeholder="e.g. School Ground, Main Hall, Online">
                    </div>
                </div>
            </div>

            {{-- PHOTO UPLOAD --}}
            <div class="card mt-3">
                <div class="card-header fw-semibold">📸 Event Photos (Optional)</div>
                <div class="card-body">
                    <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
                    <div class="form-text">Multiple images allowed. Max 5MB each. First image becomes cover photo.</div>
                    <div id="photoPreview" class="d-flex flex-wrap gap-2 mt-2"></div>

                    {{-- Existing photos if editing --}}
                    @if(isset($event) && $event->photos->count())
                    <div class="mt-3">
                        <div class="small fw-semibold text-muted mb-2">Current Photos ({{ $event->photos->count() }})</div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($event->photos as $photo)
                            <div class="position-relative">
                                <img src="{{ $photo->url }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid {{ $photo->is_cover ? '#3D5EE1' : '#dee2e6' }}">
                                @if($photo->is_cover)<span class="position-absolute top-0 start-0 badge bg-primary" style="font-size:.6rem">Cover</span>@endif
                                <form action="{{ route('events.photo.delete', $photo->id) }}" method="POST" class="d-inline position-absolute top-0 end-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" style="padding:1px 4px;font-size:.65rem" onclick="return confirm('Remove?')">✕</button>
                                </form>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header fw-semibold">⚙️ Schedule & Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" required value="{{ old('start_date', ($event->start_date ?? now())->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" required value="{{ old('end_date', ($event->end_date ?? now())->format('Y-m-d')) }}">
                    </div>

                    <div class="form-check form-switch mb-2" id="timeToggleContainer">
                        <input class="form-check-input" type="checkbox" id="showTimes" onchange="toggleTimes(this)" {{ old('whole_day', $event->whole_day ?? false) ? '' : 'checked' }}>
                        <label class="form-check-label" for="showTimes">Specific Time</label>
                    </div>
                    <div id="timePickers">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Start Time</label>
                                <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $event->start_time ?? '09:00') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">End Time</label>
                                <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $event->end_time ?? '17:00') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Recurring</label>
                        <select name="recurring" class="form-select">
                            @foreach(['none'=>'None','weekly'=>'Weekly','monthly'=>'Monthly','yearly'=>'Yearly'] as $k=>$v)
                            <option value="{{ $k }}" {{ old('recurring', $event->recurring ?? 'none') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['upcoming'=>'🔜 Upcoming','ongoing'=>'🟢 Ongoing','completed'=>'✅ Completed','cancelled'=>'❌ Cancelled'] as $k=>$v)
                            <option value="{{ $k }}" {{ old('status', $event->status ?? 'upcoming') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- COLOR PICKER --}}
                    <div class="mb-3">
                        <label class="form-label">Calendar Color</label>
                        <div class="d-flex flex-wrap gap-2 mb-1" id="swatches">
                            @foreach(['#3D5EE1','#28a745','#dc3545','#fd7e14','#6f42c1','#e83e8c','#ffc107','#17a2b8','#6c757d','#000000'] as $clr)
                            <div class="color-swatch" style="background:{{ $clr }}" data-color="{{ $clr }}" onclick="selectColor('{{ $clr }}', this)" title="{{ $clr }}"></div>
                            @endforeach
                        </div>
                        <input type="hidden" name="color" id="colorInput" value="{{ old('color', $event->color ?? '#3D5EE1') }}">
                    </div>

                    <div class="border rounded p-2 mb-3">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" name="is_holiday" id="isHoliday" value="1" {{ old('is_holiday', isset($event) ? $event->is_holiday : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isHoliday">🎉 Mark as Holiday</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_public" id="isPublic" value="1" {{ old('is_public', isset($event) ? $event->is_public : true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isPublic">🌐 Show on Notice Board</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>{{ isset($event) ? 'Update Event' : 'Create Event' }}</button>
                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const typeColors = {
    event:'#3D5EE1', holiday:'#28a745', exam:'#dc3545', meeting:'#6f42c1',
    sports:'#fd7e14', cultural:'#e83e8c', competition:'#ffc107', trip:'#17a2b8', other:'#6c757d'
};

function autoColor(sel) {
    const c = typeColors[sel.value] || '#3D5EE1';
    selectColor(c, document.querySelector(`.color-swatch[data-color="${c}"]`));
}

function selectColor(color, el) {
    document.getElementById('colorInput').value = color;
    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));
    if (el) el.classList.add('selected');
}

function toggleTimes(cb) {
    document.getElementById('timePickers').style.display = cb.checked ? 'block' : 'none';
}

// Init
document.addEventListener('DOMContentLoaded', function() {
    const current = document.getElementById('colorInput').value;
    const swatch  = document.querySelector(`.color-swatch[data-color="${current}"]`);
    if (swatch) swatch.classList.add('selected');

    toggleTimes(document.getElementById('showTimes'));

    // Photo preview
    document.querySelector('input[type=file][name="photos[]"]').addEventListener('change', function() {
        const p = document.getElementById('photoPreview');
        p.innerHTML = '';
        Array.from(this.files).forEach(f => {
            const r = new FileReader();
            r.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:70px;height:70px;object-fit:cover;border-radius:8px';
                p.appendChild(img);
            };
            r.readAsDataURL(f);
        });
    });
});
</script>
@endpush
