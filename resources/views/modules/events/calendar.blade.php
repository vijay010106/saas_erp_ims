@extends('layouts.app')
@section('title', 'Annual Calendar')

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<style>
.fc .fc-toolbar-title { font-size: 1.1rem; font-weight: 700; }
.fc .fc-button-primary { background: #3D5EE1; border-color: #3D5EE1; }
.fc .fc-button-primary:hover { background: #2d4bc7; border-color: #2d4bc7; }
.fc-event { cursor: pointer; border-radius: 4px; font-size: .78rem; }
.stat-box { border-radius: 12px; padding: 14px 18px; color: white; }
.event-type-dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
.legend-item { display: flex; align-items: center; gap: 6px; font-size: .78rem; }
.popup-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 2000; align-items: center; justify-content: center; }
.popup-overlay.show { display: flex; }
.popup-card { background: white; border-radius: 16px; padding: 24px; max-width: 440px; width: 90%; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📅 Annual Calendar</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Calendar</li>
            </ul>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('events.holidays') }}" class="btn btn-outline-success btn-sm"><i class="fas fa-umbrella-beach me-1"></i>Holiday List</a>
            <a href="{{ route('events.index') }}"    class="btn btn-outline-info btn-sm"><i class="fas fa-list me-1"></i>All Events</a>
            <a href="{{ route('events.create') }}"   class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Event</a>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STAT CARDS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Events', $stats['total'],      '#3D5EE1', 'fas fa-calendar'],
        ['Upcoming',     $stats['upcoming'],    '#28a745', 'fas fa-arrow-right'],
        ['This Month',   $stats['this_month'], '#fd7e14', 'fas fa-calendar-day'],
        ['Holidays',     $stats['holidays'],   '#6f42c1', 'fas fa-umbrella-beach'],
    ] as [$lbl, $val, $clr, $icon])
    <div class="col-6 col-md-3">
        <div class="stat-box" style="background:linear-gradient(135deg,{{ $clr }},{{ $clr }}cc)">
            <i class="{{ $icon }} fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $val }}</div>
            <div class="small opacity-75">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    {{-- CALENDAR --}}
    <div class="col-md-9">
        <div class="card">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-md-3">
        {{-- LEGEND --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold small">🎨 Event Types</div>
            <div class="card-body py-2">
                @foreach([
                    ['Event',       '#3D5EE1'],
                    ['Holiday',     '#28a745'],
                    ['Exam',        '#dc3545'],
                    ['Meeting',     '#6f42c1'],
                    ['Sports',      '#fd7e14'],
                    ['Cultural',    '#e83e8c'],
                    ['Competition', '#ffc107'],
                    ['Trip',        '#17a2b8'],
                ] as [$lbl, $clr])
                <div class="legend-item mb-1">
                    <span class="event-type-dot" style="background:{{ $clr }}"></span>
                    {{ $lbl }}
                </div>
                @endforeach
            </div>
        </div>

        {{-- UPCOMING EVENTS MINI LIST --}}
        <div class="card">
            <div class="card-header fw-semibold small">🔜 Upcoming Events</div>
            <div class="card-body p-2" id="upcomingList">
                <div class="text-center text-muted py-3 small">Loading...</div>
            </div>
        </div>
    </div>
</div>

{{-- EVENT DETAIL POPUP --}}
<div class="popup-overlay" id="eventPopup">
    <div class="popup-card">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5 class="fw-bold mb-0" id="popupTitle">—</h5>
                <span id="popupType" class="badge mt-1"></span>
            </div>
            <button onclick="closePopup()" class="btn-close"></button>
        </div>
        <div id="popupBody"></div>
        <div class="d-flex gap-2 mt-3" id="popupActions"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,listMonth'
        },
        height: 'auto',
        events: '{{ route("events.calendar_events") }}',
        eventClick: function (info) {
            const e   = info.event;
            const ext = e.extendedProps;
            document.getElementById('popupTitle').textContent = e.title;
            document.getElementById('popupType').textContent  = ext.type || 'event';
            document.getElementById('popupType').style.background = e.backgroundColor;

            const start = e.start ? e.start.toLocaleDateString('en-IN', {day:'2-digit', month:'short', year:'numeric'}) : '';
            const end   = e.end   ? new Date(e.end.getTime() - 86400000).toLocaleDateString('en-IN', {day:'2-digit', month:'short', year:'numeric'}) : start;

            document.getElementById('popupBody').innerHTML = `
                <div class="row g-2 small">
                    <div class="col-6"><span class="text-muted">📅 Start</span><br><strong>${start}</strong></div>
                    <div class="col-6"><span class="text-muted">📅 End</span><br><strong>${end}</strong></div>
                    ${ext.location ? `<div class="col-12"><span class="text-muted">📍 Location</span><br><strong>${ext.location}</strong></div>` : ''}
                    ${ext.is_holiday ? `<div class="col-12"><span class="badge bg-success">🎉 Holiday</span></div>` : ''}
                </div>`;

            document.getElementById('popupActions').innerHTML = `
                <a href="/events/${e.id}" class="btn btn-primary btn-sm">View Details</a>
                <a href="/events/${e.id}/edit" class="btn btn-outline-secondary btn-sm">Edit</a>`;

            document.getElementById('eventPopup').classList.add('show');
        },
        eventDidMount: function (info) {
            info.el.title = info.event.title;
        }
    });
    calendar.render();

    // Load upcoming in sidebar
    fetch('{{ route("events.calendar_events") }}?start={{ now()->toDateString() }}&end={{ now()->addMonths(2)->toDateString() }}')
        .then(r => r.json())
        .then(events => {
            const ul = document.getElementById('upcomingList');
            if (!events.length) { ul.innerHTML = '<p class="text-muted small text-center py-2">No upcoming events</p>'; return; }
            ul.innerHTML = events.slice(0, 6).map(e =>
                `<div class="d-flex align-items-start gap-2 border-bottom pb-1 mb-1">
                    <div class="rounded p-1" style="background:${e.backgroundColor};width:8px;height:8px;margin-top:6px;border-radius:50%;flex-shrink:0"></div>
                    <div><div class="small fw-semibold" style="line-height:1.2">${e.title}</div>
                    <div class="text-muted" style="font-size:.68rem">${new Date(e.start).toLocaleDateString('en-IN',{day:'2-digit',month:'short'})}</div></div>
                </div>`).join('');
        });
});

function closePopup() {
    document.getElementById('eventPopup').classList.remove('show');
}
document.getElementById('eventPopup').addEventListener('click', function (e) {
    if (e.target === this) closePopup();
});
</script>
@endpush
