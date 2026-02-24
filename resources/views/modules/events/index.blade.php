@extends('layouts.app')
@section('title', 'All Events')

@push('styles')
<style>
.event-card { border-radius: 12px; overflow: hidden; transition:.2s; }
.event-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
.event-card .event-stripe { height: 5px; }
.event-type-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.event-cover { width: 100%; height: 130px; object-fit: cover; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🎭 All Events</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Events</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('events.calendar') }}"  class="btn btn-outline-info btn-sm"><i class="fas fa-calendar me-1"></i>Calendar</a>
            <a href="{{ route('events.holidays') }}"  class="btn btn-outline-success btn-sm"><i class="fas fa-umbrella-beach me-1"></i>Holidays</a>
            <a href="{{ route('events.gallery') }}"   class="btn btn-outline-secondary btn-sm"><i class="fas fa-images me-1"></i>Gallery</a>
            <a href="{{ route('events.create') }}"    class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Event</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total',    $stats['total'],    '#3D5EE1', 'fas fa-calendar-alt'],
        ['Upcoming', $stats['upcoming'], '#28a745', 'fas fa-clock'],
        ['Ongoing',  $stats['ongoing'],  '#ffc107', 'fas fa-spinner'],
        ['Holidays', $stats['holidays'], '#6f42c1', 'fas fa-umbrella-beach'],
    ] as [$lbl,$val,$clr,$icon])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm" style="border-left:4px solid {{ $clr }} !important;border-radius:10px">
            <div class="card-body py-2 d-flex align-items-center gap-3">
                <div style="width:38px;height:38px;border-radius:10px;background:{{ $clr }}20;display:flex;align-items:center;justify-content:center">
                    <i class="{{ $icon }}" style="color:{{ $clr }}"></i>
                </div>
                <div><div class="fw-bold fs-5">{{ $val }}</div><div class="small text-muted">{{ $lbl }}</div></div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-end">
            <select name="type" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach(['event','holiday','exam','meeting','sports','cultural','competition','trip'] as $t)
                <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['upcoming','ongoing','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="month" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Months</option>
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm" style="width:200px" placeholder="Search..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['type','status','month','search']))
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a>
            @endif
        </form>
    </div>
</div>

@if($events->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fas fa-calendar-times fa-3x mb-3 d-block opacity-25"></i>
    <h5>No events found</h5>
    <a href="{{ route('events.create') }}" class="btn btn-primary mt-2">Create First Event →</a>
</div>
@else
<div class="row g-3">
    @foreach($events as $event)
    @php
        $cover  = $event->coverPhoto();
        $status = $event->status_computed;
        $statusColors = ['upcoming'=>'#3D5EE1','ongoing'=>'#28a745','completed'=>'#6c757d','cancelled'=>'#dc3545'];
        $sc = $statusColors[$status] ?? '#6c757d';
    @endphp
    <div class="col-md-4 col-sm-6">
        <div class="card event-card shadow-sm border-0">
            <div class="event-stripe" style="background:{{ $event->color }}"></div>
            @if($cover)
            <img src="{{ $cover->url }}" class="event-cover" alt="{{ $event->title }}">
            @else
            <div class="event-cover d-flex align-items-center justify-content-center" style="background:{{ $event->color }}20">
                <div style="font-size:2.5rem">
                    @php $icons=['holiday'=>'🎉','exam'=>'📝','meeting'=>'🤝','sports'=>'⚽','cultural'=>'🎭','competition'=>'🏆','trip'=>'✈️']; @endphp
                    {{ $icons[$event->event_type] ?? '📅' }}
                </div>
            </div>
            @endif
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div>
                        <h6 class="fw-bold mb-0" style="line-height:1.3">{{ $event->title }}</h6>
                        <div class="d-flex gap-1 mt-1 flex-wrap">
                            <span class="badge" style="background:{{ $event->color }};font-size:.65rem">{{ ucfirst($event->event_type) }}</span>
                            @if($event->is_holiday)<span class="badge bg-success" style="font-size:.65rem">Holiday</span>@endif
                        </div>
                    </div>
                    <span class="d-flex align-items-center gap-1" style="font-size:.68rem;color:{{ $sc }}">
                        <span class="status-dot" style="background:{{ $sc }}"></span>
                        {{ ucfirst($status) }}
                    </span>
                </div>

                <div class="small text-muted mb-1">
                    <i class="fas fa-calendar-alt me-1"></i>{{ $event->duration }}
                </div>
                @if($event->location)
                <div class="small text-muted mb-1"><i class="fas fa-map-marker-alt me-1"></i>{{ $event->location }}</div>
                @endif
                @if($event->description)
                <p class="small text-muted mb-1" style="line-height:1.4">{{ Str::limit($event->description, 80) }}</p>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                    <div class="small text-muted">
                        <i class="fas fa-images me-1"></i>{{ $event->photos->count() }} photo{{ $event->photos->count()!==1?'s':'' }}
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-xs btn-sm bg-info-light">View</a>
                        <a href="{{ route('events.edit', $event->id) }}" class="btn btn-xs btn-sm bg-success-light"><i class="feather-edit"></i></a>
                        <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete event?')"><i class="feather-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
