<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePayment extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy, \App\Traits\LogsActivity;

    protected $fillable = [
        'school_id',
        'fee_allocation_id',
        'receipt_number',
        'amount',
        'payment_mode',
        'payment_date',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function feeAllocation(): BelongsTo
    {
        return $this->belongsTo(FeeAllocation::class);
    }
}
