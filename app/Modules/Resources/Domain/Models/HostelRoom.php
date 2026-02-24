<?php

namespace App\Modules\Resources\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostelRoom extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'hostel_id',
        'room_no',
        'room_type',
        'no_of_beds',
        'cost_per_bed',
    ];

    protected $casts = [
        'cost_per_bed' => 'decimal:2',
    ];

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }
}
