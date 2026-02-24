@extends('layouts.app')
@section('title', isset($notice) ? 'Edit Notice' : 'Post Notice')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">{{ isset($notice) ? '✏️ Edit Notice' : '📢 Post New Notice' }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('events.notices') }}">Notice Board</a></li>
                <li class="breadcrumb-item active">{{ isset($notice) ? 'Edit' : 'Post' }}</li>
            </ul>
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ isset($notice) ? route('events.notices.update', $notice->id) : route('events.notices.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if(isset($notice)) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header fw-semibold">📋 Notice Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg" required value="{{ old('title', $notice->title ?? '') }}" placeholder="e.g. School Closed for Holi, Exam Postponed Notice">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notice Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="8" required placeholder="Full notice text...">{{ old('content', $notice->content ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attachment (PDF / Image)</label>
                        <input type="file" name="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.docx">
                        @if(isset($notice) && $notice->attachment_path)
                        <div class="mt-1 small text-muted">Current: <a href="{{ asset('storage/'.$notice->attachment_path) }}" target="_blank">{{ $notice->attachment_name }}</a></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header fw-semibold">⚙️ Notice Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            @foreach(['general'=>'📣 General','academic'=>'🎓 Academic','exam'=>'📝 Exam','fee'=>'💰 Fee','holiday'=>'🎉 Holiday','urgent'=>'🚨 Urgent','circular'=>'📜 Circular'] as $k=>$v)
                            <option value="{{ $k }}" {{ old('category', $notice->category ?? 'general') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priority <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            <option value="normal" {{ old('priority', $notice->priority ?? 'normal') === 'normal' ? 'selected' : '' }}>🟢 Normal</option>
                            <option value="high"   {{ old('priority', $notice->priority ?? '') === 'high' ? 'selected' : '' }}>🟠 High</option>
                            <option value="urgent" {{ old('priority', $notice->priority ?? '') === 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Audience</label>
                        <select name="target_audience" class="form-select">
                            @foreach(['all'=>'All','students'=>'Students Only','staff'=>'Staff Only','parents'=>'Parents Only'] as $k=>$v)
                            <option value="{{ $k }}" {{ old('target_audience', $notice->target_audience ?? 'all') === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                        <input type="date" name="published_at" class="form-control" required value="{{ old('published_at', ($notice->published_at ?? now())->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date <span class="text-muted">(optional)</span></label>
                        <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', optional($notice->expires_at ?? null)?->format('Y-m-d')) }}">
                        <div class="form-text">Leave blank to never expire.</div>
                    </div>
                    <div class="border rounded p-2 mb-2">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="isPinned" value="1" {{ old('is_pinned', $notice->is_pinned ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isPinned">📌 Pin to Top</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_public" id="isPublic" value="1" {{ old('is_public', $notice->is_public ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isPublic">🌐 Publicly Visible</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-bullhorn me-1"></i>{{ isset($notice) ? 'Update Notice' : 'Publish Notice' }}</button>
                <a href="{{ route('events.notices') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
