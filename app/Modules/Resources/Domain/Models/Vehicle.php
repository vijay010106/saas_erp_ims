<?php

namespace App\Modules\Resources\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'vehicle_no',
        'vehicle_model',
        'driver_name',
        'driver_phone',
    ];
}
