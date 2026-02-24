<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeAllocation extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $fillable = [
        'school_id',
        'student_id',
        'fee_master_id',
        'amount',
        'paid_amount',
        'discount_amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeMaster(): BelongsTo
    {
        return $this->belongsTo(FeeMaster::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    public function getBalanceAttribute()
    {
        return $this->amount - $this->paid_amount - $this->discount_amount;
    }
}
