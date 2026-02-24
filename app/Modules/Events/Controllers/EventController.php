<?php

namespace App\Modules\Events\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Events\Models\SchoolEvent;
use App\Modules\Events\Models\EventPhoto;
use App\Modules\Events\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    // ─── ANNUAL CALENDAR (FullCalendar view) ────────────────────────────────
    public function calendar(Request $request)
    {
        $year  = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $stats = [
            'total'     => SchoolEvent::count(),
            'upcoming'  => SchoolEvent::where('start_date', '>=', today())->where('status', '!=', 'cancelled')->count(),
            'holidays'  => SchoolEvent::where('is_holiday', true)->where('academic_year', $year)->count(),
            'this_month'=> SchoolEvent::whereMonth('start_date', $month)->whereYear('start_date', $year)->count(),
        ];

        return view('modules.events.calendar', compact('year', 'month', 'stats'));
    }

    /** API endpoint — returns FullCalendar JSON events */
    public function calendarEvents(Request $request)
    {
        $start = $request->get('start') ? Carbon::parse($request->get('start')) : now()->startOfMonth();
        $end   = $request->get('end')   ? Carbon::parse($request->get('end'))   : now()->endOfMonth();

        $events = SchoolEvent::whereBetween('start_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->map(fn($e) => $e->toCalendarEvent());

        return response()->json($events);
    }

    // ─── HOLIDAY LIST ────────────────────────────────────────────────────────
    public function holidays(Request $request)
    {
        $year = $request->get('year', now()->year);

        $holidays = SchoolEvent::where('is_holiday', true)
            ->where('academic_year', $year)
            ->orderBy('start_date')
            ->get();

        $months = $holidays->groupBy(fn($h) => $h->start_date->format('F'));
        $years  = SchoolEvent::where('is_holiday', true)->distinct()->pluck('academic_year')->sort()->values();

        $stats = [
            'total'     => $holidays->count(),
            'national'  => $holidays->where('event_type', 'holiday')->count(),
            'cultural'  => $holidays->where('event_type', 'cultural')->count(),
            'school'    => $holidays->where('event_type', 'event')->count(),
        ];

        return view('modules.events.holidays', compact('holidays', 'months', 'year', 'years', 'stats'));
    }

    // ─── EVENTS INDEX ────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = SchoolEvent::with('photos')
            ->when($request->type,   fn($q) => $q->where('event_type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->month,  fn($q) => $q->whereMonth('start_date', $request->month))
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->orderBy('start_date', 'desc');

        $events = $query->get();

        $stats = [
            'total'     => SchoolEvent::count(),
            'upcoming'  => SchoolEvent::where('start_date', '>=', today())->count(),
            'ongoing'   => SchoolEvent::where('start_date', '<=', today())->where('end_date', '>=', today())->count(),
            'holidays'  => SchoolEvent::where('is_holiday', true)->count(),
        ];

        return view('modules.events.index', compact('events', 'stats'));
    }

    // ─── CREATE / STORE ──────────────────────────────────────────────────────
    public function create()
    {
        return view('modules.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'event_type'       => 'required|string',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'start_time'       => 'nullable',
            'end_time'         => 'nullable',
            'location'         => 'nullable|string|max:255',
            'color'            => 'required|string|max:20',
            'is_holiday'       => 'nullable|boolean',
            'is_public'        => 'nullable|boolean',
            'whole_day'        => 'nullable|boolean',
            'recurring'        => 'nullable|string',
            'academic_year'    => 'nullable|integer',
            'target_audience'  => 'required|string',
            'status'           => 'required|string',
            'photos.*'         => 'nullable|image|max:5120',
        ]);

        $data['school_id']     = session('school_id');
        $data['created_by']    = auth()->id();
        $data['is_holiday']    = $request->boolean('is_holiday');
        $data['is_public']     = $request->boolean('is_public');
        $data['whole_day']     = $request->boolean('whole_day');

        // Auto-set color if not overridden
        if (!$request->filled('color') || $request->color === '#3D5EE1') {
            $data['color'] = SchoolEvent::typeColor($data['event_type']);
        }

        $event = SchoolEvent::create($data);

        // Upload photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('events/photos', 'public');
                EventPhoto::create([
                    'school_id'   => session('school_id'),
                    'event_id'    => $event->id,
                    'album_name'  => $event->title,
                    'file_path'   => $path,
                    'file_name'   => $photo->getClientOriginalName(),
                    'file_type'   => $photo->getClientOriginalExtension(),
                    'file_size'   => $photo->getSize(),
                    'is_cover'    => $index === 0,
                    'sort_order'  => $index,
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('events.show', $event->id)
            ->with('success', "Event '{$event->title}' created successfully!");
    }

    // ─── SHOW ────────────────────────────────────────────────────────────────
    public function show($id)
    {
        $event = SchoolEvent::with('photos')->findOrFail($id);
        return view('modules.events.show', compact('event'));
    }

    // ─── EDIT / UPDATE ───────────────────────────────────────────────────────
    public function edit($id)
    {
        $event = SchoolEvent::with('photos')->findOrFail($id);
        return view('modules.events.create', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = SchoolEvent::findOrFail($id);
        $data  = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'event_type'      => 'required|string',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after_or_equal:start_date',
            'start_time'      => 'nullable',
            'end_time'        => 'nullable',
            'location'        => 'nullable|string|max:255',
            'color'           => 'nullable|string|max:20',
            'is_holiday'      => 'nullable|boolean',
            'is_public'       => 'nullable|boolean',
            'whole_day'       => 'nullable|boolean',
            'status'          => 'required|string',
            'target_audience' => 'required|string',
            'academic_year'   => 'nullable|integer',
        ]);
        $data['is_holiday'] = $request->boolean('is_holiday');
        $data['is_public']  = $request->boolean('is_public');
        $data['whole_day']  = $request->boolean('whole_day');

        $event->update($data);
        return redirect()->route('events.show', $id)->with('success', 'Event updated.');
    }

    public function destroy($id)
    {
        $event = SchoolEvent::with('photos')->findOrFail($id);
        foreach ($event->photos as $photo) {
            Storage::disk('public')->delete($photo->file_path);
        }
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }

    // ─── PHOTO GALLERY ───────────────────────────────────────────────────────
    public function gallery(Request $request)
    {
        $photos = EventPhoto::with('event')
            ->when($request->event_id, fn($q) => $q->where('event_id', $request->event_id))
            ->latest()
            ->get();

        $events = SchoolEvent::has('photos')->orderBy('start_date', 'desc')->get();

        $albums = $photos->groupBy('event_id');
        $stats  = [
            'total'   => $photos->count(),
            'albums'  => $albums->count(),
            'events'  => $events->count(),
            'size'    => round($photos->sum('file_size') / 1048576, 1) . ' MB',
        ];

        return view('modules.events.gallery', compact('photos', 'events', 'albums', 'stats'));
    }

    public function uploadPhotos(Request $request)
    {
        $request->validate([
            'event_id' => 'required|uuid|exists:school_events,id',
            'photos.*' => 'required|image|max:5120',
            'captions.*' => 'nullable|string|max:255',
        ]);

        $event   = SchoolEvent::findOrFail($request->event_id);
        $order   = EventPhoto::where('event_id', $event->id)->count();
        $uploaded = 0;

        foreach ($request->file('photos') as $index => $photo) {
            $path = $photo->store('events/photos', 'public');
            EventPhoto::create([
                'school_id'   => session('school_id'),
                'event_id'    => $event->id,
                'album_name'  => $event->title,
                'file_path'   => $path,
                'file_name'   => $photo->getClientOriginalName(),
                'file_type'   => $photo->getClientOriginalExtension(),
                'file_size'   => $photo->getSize(),
                'caption'     => $request->captions[$index] ?? null,
                'is_cover'    => $order === 0 && $index === 0,
                'sort_order'  => $order + $index,
                'uploaded_by' => auth()->id(),
            ]);
            $uploaded++;
        }

        return back()->with('success', "{$uploaded} photo(s) uploaded to '{$event->title}' gallery.");
    }

    public function deletePhoto($id)
    {
        $photo = EventPhoto::findOrFail($id);
        Storage::disk('public')->delete($photo->file_path);
        $photo->delete();
        return back()->with('success', 'Photo removed from gallery.');
    }

    public function setCover($id)
    {
        $photo = EventPhoto::findOrFail($id);
        // Clear old cover
        EventPhoto::where('event_id', $photo->event_id)->update(['is_cover' => false]);
        $photo->update(['is_cover' => true]);
        return back()->with('success', 'Cover photo updated.');
    }

    // ─── NOTICE BOARD ────────────────────────────────────────────────────────
    public function notices(Request $request)
    {
        $notices = Notice::active()
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->priority,  fn($q) => $q->where('priority', $request->priority))
            ->orderBy('is_pinned', 'desc')
            ->orderBy('published_at', 'desc')
            ->get();

        $stats = [
            'total'   => Notice::active()->count(),
            'pinned'  => Notice::active()->pinned()->count(),
            'urgent'  => Notice::active()->where('priority', 'urgent')->count(),
            'expiring'=> Notice::active()->whereBetween('expires_at', [today(), today()->addDays(7)])->count(),
        ];

        return view('modules.events.notices', compact('notices', 'stats'));
    }

    public function createNotice()
    {
        return view('modules.events.notice_form');
    }

    public function storeNotice(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'content'         => 'required|string',
            'category'        => 'required|string',
            'priority'        => 'required|in:normal,high,urgent',
            'published_at'    => 'required|date',
            'expires_at'      => 'nullable|date|after_or_equal:published_at',
            'target_audience' => 'required|string',
            'is_pinned'       => 'nullable|boolean',
            'is_public'       => 'nullable|boolean',
            'attachment'      => 'nullable|file|max:10240',
        ]);

        $data['school_id']   = session('school_id');
        $data['created_by']  = auth()->id();
        $data['is_pinned']   = $request->boolean('is_pinned');
        $data['is_public']   = $request->boolean('is_public');

        if ($request->hasFile('attachment')) {
            $f = $request->file('attachment');
            $data['attachment_path'] = $f->store('notices/attachments', 'public');
            $data['attachment_name'] = $f->getClientOriginalName();
        }

        $notice = Notice::create($data);
        return redirect()->route('events.notices')->with('success', "Notice '{$notice->title}' published!");
    }

    public function editNotice($id)
    {
        $notice = Notice::findOrFail($id);
        return view('modules.events.notice_form', compact('notice'));
    }

    public function updateNotice(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);
        $data   = $request->validate([
            'title'           => 'required|string|max:255',
            'content'         => 'required|string',
            'category'        => 'required|string',
            'priority'        => 'required|in:normal,high,urgent',
            'published_at'    => 'required|date',
            'expires_at'      => 'nullable|date',
            'target_audience' => 'required|string',
            'is_pinned'       => 'nullable|boolean',
            'is_public'       => 'nullable|boolean',
        ]);
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['is_public'] = $request->boolean('is_public');
        $notice->update($data);
        return redirect()->route('events.notices')->with('success', 'Notice updated.');
    }

    public function destroyNotice($id)
    {
        $notice = Notice::findOrFail($id);
        if ($notice->attachment_path) {
            Storage::disk('public')->delete($notice->attachment_path);
        }
        $notice->delete();
        return back()->with('success', 'Notice deleted.');
    }
}
