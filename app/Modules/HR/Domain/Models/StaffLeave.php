<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffLeave extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'staff_leaves';

    protected $fillable = [
        'school_id', 'staff_id', 'leave_type',
        'from_date', 'to_date', 'days', 'half_day',
        'reason', 'status', 'approved_by',
        'rejection_reason', 'approved_at',
    ];

    protected $casts = [
        'from_date'   => 'date',
        'to_date'     => 'date',
        'approved_at' => 'datetime',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }
}
