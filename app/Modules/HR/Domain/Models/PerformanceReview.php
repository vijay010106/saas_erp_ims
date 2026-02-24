<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceReview extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'performance_reviews';

    protected $fillable = [
        'school_id', 'staff_id', 'reviewed_by', 'review_period', 'year',
        'punctuality', 'subject_knowledge', 'communication',
        'discipline', 'teamwork', 'overall_rating', 'rating_grade',
        'strengths', 'areas_of_improvement', 'comments', 'status',
    ];

    protected $casts = [
        'punctuality'       => 'decimal:1',
        'subject_knowledge' => 'decimal:1',
        'communication'     => 'decimal:1',
        'discipline'        => 'decimal:1',
        'teamwork'          => 'decimal:1',
        'overall_rating'    => 'decimal:1',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public static function calculateGrade(float $rating): string
    {
        return match(true) {
            $rating >= 9  => 'A+',
            $rating >= 8  => 'A',
            $rating >= 7  => 'B+',
            $rating >= 6  => 'B',
            $rating >= 5  => 'C',
            $rating >= 4  => 'D',
            default       => 'F',
        };
    }
}
