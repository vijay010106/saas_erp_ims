@extends('layouts.app')
@section('title', 'Notice Board')

@push('styles')
<style>
.notice-card { border-radius: 12px; border-left: 5px solid; transition:.2s; }
.notice-card:hover { transform: translateX(3px); box-shadow: 0 4px 16px rgba(0,0,0,.08); }
.notice-pinned { background: linear-gradient(135deg,#fff9e6,#fffdf0); }
.priority-urgent { border-color: #dc3545; }
.priority-high   { border-color: #fd7e14; }
.priority-normal { border-color: #28a745; }
.notice-badge { font-size: .68rem; padding: 2px 8px; border-radius: 20px; font-weight: 700; }
.cat-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: .9rem; flex-shrink: 0; }
.stat-card { border-radius: 12px; padding: 14px; text-align: center; color: white; }
.views-badge { font-size: .68rem; color: #aaa; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📢 Public Notice Board</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Notice Board</li>
            </ul>
        </div>
        <div class="col-auto">
            <a href="{{ route('events.notices.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Post Notice
            </a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Active',    $stats['total'],    '#3D5EE1', 'fas fa-bullhorn'],
        ['Pinned',    $stats['pinned'],   '#ffc107', 'fas fa-thumbtack'],
        ['Urgent',    $stats['urgent'],   '#dc3545', 'fas fa-exclamation-triangle'],
        ['Expiring',  $stats['expiring'], '#fd7e14', 'fas fa-hourglass-end'],
    ] as [$lbl,$val,$clr,$icon])
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,{{ $clr }},{{ $clr }}bb)">
            <i class="{{ $icon }} fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $val }}</div>
            <div class="small opacity-75">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-end">
            <select name="category" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach(['general','academic','exam','fee','holiday','urgent','circular'] as $cat)
                <option value="{{ $cat }}" {{ request('category')===$cat?'selected':'' }}>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Priorities</option>
                <option value="urgent" {{ request('priority')==='urgent'?'selected':'' }}>🔴 Urgent</option>
                <option value="high"   {{ request('priority')==='high'?'selected':'' }}>🟠 High</option>
                <option value="normal" {{ request('priority')==='normal'?'selected':'' }}>🟢 Normal</option>
            </select>
            @if(request()->hasAny(['category','priority']))
            <a href="{{ route('events.notices') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a>
            @endif
        </form>
    </div>
</div>

@if($notices->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fas fa-bullhorn fa-3x mb-3 d-block opacity-25"></i>
    <h5>No active notices</h5>
    <a href="{{ route('events.notices.create') }}" class="btn btn-primary mt-2">Post First Notice →</a>
</div>
@else
<div class="row g-3">
    <div class="col-md-8">
        {{-- PINNED NOTICES --}}
        @php $pinned   = $notices->where('is_pinned', true); @endphp
        @if($pinned->count())
        <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:1px">📌 Pinned</div>
        @foreach($pinned as $notice)
            @include('modules.events._notice_card', ['notice'=>$notice])
        @endforeach
        <div class="small fw-semibold text-muted text-uppercase mb-2 mt-3" style="letter-spacing:1px">📋 All Notices</div>
        @endif

        @foreach($notices->where('is_pinned', false) as $notice)
            @include('modules.events._notice_card', ['notice'=>$notice])
        @endforeach
    </div>

    {{-- SIDEBAR: QUICK STATS --}}
    <div class="col-md-4">
        <div class="card sticky-top" style="top:20px">
            <div class="card-header fw-semibold">📊 By Category</div>
            <div class="card-body p-0">
                @foreach($notices->groupBy('category') as $cat => $catNotices)
                <div class="d-flex justify-content-between align-items-center border-bottom px-3 py-2 small">
                    <span><i class="{{ $catNotices->first()->category_icon }} me-2 text-muted"></i>{{ ucfirst($cat) }}</span>
                    <span class="badge bg-primary">{{ $catNotices->count() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endsection
