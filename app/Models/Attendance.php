<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory, HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'student_id',
        'academic_year_id',
        'class_id',
        'section_id',
        'date',
        'status',
        'note',
        'marked_by',
        'source',
        'qr_token',
        'check_in_time',
        'check_out_time',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Academics\Domain\Models\SchoolClass::class, 'class_id');
    }
}
