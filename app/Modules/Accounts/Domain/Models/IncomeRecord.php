<?php

namespace App\Modules\Accounts\Domain\Models;

use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomeRecord extends Model
{
    use HasUuids, HasTenancy, SoftDeletes;

    protected $table = 'income_records';

    protected $fillable = [
        'school_id',
        'account_head_id',
        'academic_year_id',
        'receipt_no',
        'date',
        'amount',
        'gst_rate',
        'gst_amount',
        'total_amount',
        'payment_mode',
        'payer_name',
        'reference_number',
        'description',
        'created_by',
    ];

    protected $casts = [
        'date'         => 'date',
        'amount'       => 'decimal:2',
        'gst_rate'     => 'decimal:2',
        'gst_amount'   => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function accountHead(): BelongsTo
    {
        return $this->belongsTo(AccountHead::class, 'account_head_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeForDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->whereMonth('date', $month)->whereYear('date', $year);
    }
}
