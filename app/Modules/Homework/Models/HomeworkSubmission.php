<?php

namespace App\Modules\Homework\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeworkSubmission extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'homework_submissions';

    protected $fillable = [
        'school_id', 'homework_id', 'student_id',
        'submission_text', 'file_path', 'file_name', 'file_type', 'file_size',
        'submitted_at', 'is_late', 'late_days',
        'marks_obtained', 'final_marks', 'late_penalty_applied',
        'grade', 'teacher_remarks', 'status',
        'graded_at', 'graded_by',
    ];

    protected $casts = [
        'submitted_at'  => 'datetime',
        'graded_at'     => 'datetime',
        'is_late'       => 'boolean',
        'marks_obtained'=> 'decimal:2',
        'final_marks'   => 'decimal:2',
        'late_penalty_applied' => 'decimal:2',
    ];

    public function homework(): BelongsTo
    {
        return $this->belongsTo(Homework::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            \App\Modules\Student\Models\Student::class, 'student_id'
        );
    }

    public function getFileSizeHumanAttribute(): string
    {
        $size = $this->file_size;
        if ($size < 1024) return $size . ' B';
        if ($size < 1048576) return round($size / 1024, 1) . ' KB';
        return round($size / 1048576, 1) . ' MB';
    }

    public static function gradeFromMarks(float $marks, float $maxMarks): string
    {
        $pct = $maxMarks > 0 ? ($marks / $maxMarks) * 100 : 0;
        return match(true) {
            $pct >= 90 => 'A+',
            $pct >= 80 => 'A',
            $pct >= 70 => 'B+',
            $pct >= 60 => 'B',
            $pct >= 50 => 'C',
            $pct >= 40 => 'D',
            default    => 'F',
        };
    }
}
