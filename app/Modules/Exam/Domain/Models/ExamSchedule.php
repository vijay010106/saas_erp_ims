<?php

namespace App\Modules\Exam\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSchedule extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'exam_id',
        'class_id',
        'subject_id',
        'exam_date',
        'start_time',
        'end_time',
        'room_no',
        'max_marks',
        'min_marks',
    ];

    protected $casts = [
        'exam_date' => 'date',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academics\Domain\Models\SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academics\Domain\Models\Subject::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(ExamMark::class);
    }

    // Alias for classModel eager loading compatibility
    public function classModel(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academics\Domain\Models\SchoolClass::class, 'class_id');
    }
}
