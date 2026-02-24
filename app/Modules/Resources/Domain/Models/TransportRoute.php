<?php

namespace App\Modules\Resources\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'title',
        'fare',
    ];

    protected $casts = [
        'fare' => 'decimal:2',
    ];
}
