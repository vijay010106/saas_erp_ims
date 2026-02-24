<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeMaster extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $fillable = [
        'school_id',
        'fee_group_id',
        'fee_type_id',
        'academic_year_id',
        'amount',
        'due_date',
        'fine_type',
        'fine_amount',
        'fine_grace_period',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'fine_amount' => 'decimal:2',
        'fine_grace_period' => 'integer',
    ];

    public function feeGroup(): BelongsTo
    {
        return $this->belongsTo(FeeGroup::class);
    }

    public function feeType(): BelongsTo
    {
        return $this->belongsTo(FeeType::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(FeeAllocation::class);
    }
}
