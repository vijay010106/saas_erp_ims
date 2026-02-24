<?php

namespace App\Modules\Exam\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class GradingScale extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'min_percentage',
        'max_percentage',
        'grade',
        'remark',
    ];

    protected $casts = [
        'min_percentage' => 'decimal:2',
        'max_percentage' => 'decimal:2',
    ];
}
