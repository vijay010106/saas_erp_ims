<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAttendance extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'staff_attendances';

    protected $fillable = [
        'school_id', 'staff_id', 'date', 'status',
        'check_in', 'check_out', 'remarks',
    ];

    protected $casts = ['date' => 'date'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }
}
