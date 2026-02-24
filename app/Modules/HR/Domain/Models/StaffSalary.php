<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffSalary extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'staff_id',
        'month',
        'year',
        'basic_salary',
        'total_earnings',
        'total_deductions',
        'net_salary',
        'status',
        'payment_date',
        'payment_mode',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }
}
