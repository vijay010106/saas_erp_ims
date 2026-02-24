<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'salary_structures';

    protected $fillable = [
        'school_id', 'staff_id', 'component_id', 'amount',
    ];

    protected $casts = ['amount' => 'decimal:2'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(SalaryComponent::class);
    }
}
