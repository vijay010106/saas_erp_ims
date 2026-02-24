@extends('layouts.app')
@section('title', 'Holiday List ' . $year)

@push('styles')
<style>
.holiday-card { border-radius: 10px; border-left: 4px solid; transition: .15s; }
.holiday-card:hover { transform: translateX(2px); }
.month-header { font-size: .8rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; color: #888; margin-bottom: 8px; margin-top: 16px; }
.day-badge { width: 42px; height: 42px; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; }
.day-num { font-size: 1.1rem; line-height: 1; }
.day-name { font-size: .58rem; line-height: 1; opacity: .8; }
.type-colors { holiday: '#28a745';  cultural: '#e83e8c'; exam: '#dc3545'; event: '#3D5EE1'; }
.stat-pill { border-radius: 50px; padding: 8px 18px; font-size: .8rem; }
.print-btn { display: none; }
@media print {
    .page-header, .filter-bar, .sidebar-col, nav, .btn { display: none !important; }
    .print-btn { display: block; }
    .holiday-card { break-inside: avoid; }
}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🎉 Holiday List — {{ $year }}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('events.calendar') }}">Calendar</a></li>
                <li class="breadcrumb-item active">Holidays</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Print</button>
            <a href="{{ route('events.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Holiday</a>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <span class="stat-pill bg-success text-white fw-semibold">{{ $stats['total'] }} Total Holidays</span>
    <span class="stat-pill bg-primary text-white fw-semibold">{{ $stats['national'] }} National</span>
    <span class="stat-pill bg-pink text-white fw-semibold" style="background:#e83e8c">{{ $stats['cultural'] }} Cultural</span>
    <span class="stat-pill bg-info text-white fw-semibold">{{ $stats['school'] }} School</span>
</div>

{{-- YEAR FILTER --}}
<div class="filter-bar d-flex flex-wrap gap-2 mb-3 align-items-center">
    @foreach($years as $y)
    <a href="{{ route('events.holidays', ['year' => $y]) }}"
       class="btn btn-sm {{ $y == $year ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $y }}</a>
    @endforeach
    @if($years->isEmpty())
    <span class="text-muted small">No holidays recorded yet.</span>
    @endif
</div>

@if($holidays->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fas fa-umbrella-beach fa-3x mb-3 d-block opacity-25"></i>
    <h5>No holidays for {{ $year }}</h5>
    <a href="{{ route('events.create') }}" class="btn btn-primary mt-2">Add Holidays →</a>
</div>
@else

{{-- HOLIDAY TABLE (Print-friendly) --}}
<div class="row g-3">
    <div class="col-md-8">
        @foreach($months as $month => $monthHolidays)
        <div class="month-header"><i class="fas fa-calendar-alt me-2"></i>{{ $month }}</div>
        @foreach($monthHolidays as $holiday)
        @php
            $clrMap = ['holiday'=>'#28a745','cultural'=>'#e83e8c','sports'=>'#fd7e14','exam'=>'#dc3545','event'=>'#3D5EE1','meeting'=>'#6f42c1'];
            $clr    = $clrMap[$holiday->event_type] ?? '#3D5EE1';
        @endphp
        <div class="holiday-card p-3 mb-2 bg-white shadow-sm d-flex align-items-center gap-3" style="border-left-color:{{ $clr }}">
            <div class="day-badge text-white" style="background:{{ $clr }}">
                <span class="day-num">{{ $holiday->start_date->format('d') }}</span>
                <span class="day-name">{{ $holiday->start_date->format('D') }}</span>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ $holiday->title }}</div>
                @if($holiday->description)
                <div class="text-muted small">{{ Str::limit($holiday->description, 80) }}</div>
                @endif
                @if(!$holiday->start_date->equalTo($holiday->end_date))
                <div class="small text-info">{{ $holiday->duration }}</div>
                @endif
            </div>
            <div class="text-end">
                <span class="badge" style="background:{{ $clr }};font-size:.72rem">{{ ucfirst($holiday->event_type) }}</span>
                @if($holiday->location)
                <div class="small text-muted mt-1"><i class="fas fa-map-marker-alt me-1"></i>{{ $holiday->location }}</div>
                @endif
            </div>
            <div class="d-flex gap-1">
                <a href="{{ route('events.edit', $holiday->id) }}" class="btn btn-xs btn-sm bg-success-light"><i class="feather-edit"></i></a>
                <form action="{{ route('events.destroy', $holiday->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete?')"><i class="feather-trash"></i></button>
                </form>
            </div>
        </div>
        @endforeach
        @endforeach
    </div>

    {{-- SUMMARY SIDEBAR --}}
    <div class="col-md-4">
        <div class="card sticky-top" style="top:20px">
            <div class="card-header fw-semibold">📊 Monthly Summary</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Month</th><th class="text-center">Days Off</th></tr></thead>
                    <tbody>
                        @foreach($months as $month => $mh)
                        <tr>
                            <td class="small">{{ $month }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $mh->count() }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold bg-light">
                            <td>Total</td>
                            <td class="text-center">{{ $holidays->count() }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
