<?php

namespace App\Modules\Homework\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Homework extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $table = 'homeworks';

    protected $fillable = [
        'school_id', 'class_id', 'section_id', 'subject_id', 'assigned_by',
        'title', 'description', 'assigned_date', 'due_date', 'due_time',
        'allow_late_submission', 'late_penalty_per_day', 'max_late_days',
        'max_marks', 'submission_type', 'allowed_file_types',
        'max_file_size_mb', 'status',
    ];

    protected $casts = [
        'assigned_date'          => 'date',
        'due_date'               => 'date',
        'allow_late_submission'  => 'boolean',
        'allowed_file_types'     => 'array',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(
            \App\Modules\Academics\Domain\Models\SchoolClass::class, 'class_id'
        );
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            \App\Modules\Academics\Domain\Models\Section::class, 'section_id'
        );
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(
            \App\Modules\Academics\Domain\Models\Subject::class, 'subject_id'
        );
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'assigned_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(HomeworkAttachment::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(HomeworkSubmission::class);
    }

    /** Returns true if past due datetime */
    public function isOverdue(): bool
    {
        $due = Carbon::parse($this->due_date->format('Y-m-d') . ' ' . $this->due_time);
        return now()->greaterThan($due);
    }

    /** Returns days late (0 if not late) */
    public function daysLate(): int
    {
        if (!$this->isOverdue()) return 0;
        $due = Carbon::parse($this->due_date->format('Y-m-d') . ' ' . $this->due_time);
        return (int) now()->diffInDays($due);
    }

    /** Whether submission is still allowed (considering late policy) */
    public function canSubmit(): bool
    {
        if (!$this->isOverdue()) return true;
        if (!$this->allow_late_submission) return false;
        if ($this->max_late_days === 0) return true; // no cap
        return $this->daysLate() <= $this->max_late_days;
    }

    public function getDueStatusAttribute(): string
    {
        if ($this->status === 'closed') return 'closed';
        if (!$this->isOverdue()) return 'upcoming';
        if ($this->allow_late_submission && $this->canSubmit()) return 'late_allowed';
        return 'overdue';
    }
}
