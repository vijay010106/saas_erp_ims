<?php

namespace App\Modules\Academics\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    use HasFactory, HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'start_time',
        'end_time',
        'is_break',
        'sort_order',
    ];

    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class, 'period_id');
    }
}
