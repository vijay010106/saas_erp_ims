<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SalaryComponent extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'type', // earning, deduction
        'is_fixed',
        'amount',
    ];

    protected $casts = [
        'is_fixed' => 'boolean',
        'amount' => 'decimal:2',
    ];
}
