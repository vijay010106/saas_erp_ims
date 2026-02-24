<?php

namespace App\Modules\Events\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class SchoolEvent extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $table = 'school_events';

    protected $fillable = [
        'school_id', 'title', 'description', 'event_type',
        'start_date', 'end_date', 'start_time', 'end_time',
        'location', 'color', 'is_holiday', 'is_public', 'whole_day',
        'recurring', 'academic_year', 'target_audience', 'status', 'created_by',
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'is_holiday'  => 'boolean',
        'is_public'   => 'boolean',
        'whole_day'   => 'boolean',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(EventPhoto::class, 'event_id');
    }

    public function coverPhoto()
    {
        return $this->photos()->where('is_cover', true)->first()
            ?? $this->photos()->first();
    }

    public function getDurationAttribute(): string
    {
        if ($this->start_date->equalTo($this->end_date)) {
            return $this->start_date->format('d M Y');
        }
        return $this->start_date->format('d M') . ' – ' . $this->end_date->format('d M Y');
    }

    public function getIsOngoingAttribute(): bool
    {
        $today = now()->startOfDay();
        return $today->between($this->start_date, $this->end_date);
    }

    public function getIsUpcomingAttribute(): bool
    {
        return now()->lt($this->start_date);
    }

    public function getStatusComputedAttribute(): string
    {
        if ($this->status === 'cancelled') return 'cancelled';
        if (now()->lt($this->start_date)) return 'upcoming';
        if (now()->between($this->start_date, $this->end_date)) return 'ongoing';
        return 'completed';
    }

    /** Color map for event_type */
    public static function typeColor(string $type): string
    {
        return match($type) {
            'holiday'     => '#28a745',
            'exam'        => '#dc3545',
            'meeting'     => '#6f42c1',
            'sports'      => '#fd7e14',
            'cultural'    => '#e83e8c',
            'competition' => '#ffc107',
            'trip'        => '#17a2b8',
            default       => '#3D5EE1',
        };
    }

    /** FullCalendar-ready JSON format */
    public function toCalendarEvent(): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'start'           => $this->start_date->format('Y-m-d') . ($this->start_time ? 'T' . $this->start_time : ''),
            'end'             => $this->end_date->addDay()->format('Y-m-d'),  // Fullcalendar end is exclusive
            'backgroundColor' => $this->color,
            'borderColor'     => $this->color,
            'textColor'       => '#ffffff',
            'extendedProps'   => [
                'type'     => $this->event_type,
                'location' => $this->location,
                'is_holiday' => $this->is_holiday,
            ],
        ];
    }
}
