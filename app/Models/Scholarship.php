<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $fillable = [
        'school_id', 'name', 'type', 'value', 'description', 'is_active',
    ];

    protected $casts = [
        'value'     => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function feeAllocations(): HasMany
    {
        return $this->hasMany(FeeAllocation::class);
    }

    /**
     * Calculate the discount amount for a given fee amount.
     */
    public function calculateDiscount(float $feeAmount): float
    {
        if ($this->type === 'percentage') {
            return round($feeAmount * $this->value / 100, 2);
        }
        return (float) $this->value;
    }
}
