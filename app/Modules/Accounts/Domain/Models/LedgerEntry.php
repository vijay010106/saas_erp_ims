<?php

namespace App\Modules\Accounts\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LedgerEntry extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'ledger_entries';

    protected $fillable = [
        'school_id',
        'entry_date',
        'journal_no',
        'account_head_id',
        'debit',
        'credit',
        'narration',
        'reference_type',
        'reference_id',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'debit'      => 'decimal:2',
        'credit'     => 'decimal:2',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function accountHead(): BelongsTo
    {
        return $this->belongsTo(AccountHead::class, 'account_head_id');
    }

    /**
     * Polymorphic back-reference to the originating IncomeRecord or ExpenseRecord.
     * Usage: $entry->reference → IncomeRecord|ExpenseRecord|null
     */
    public function reference(): MorphTo
    {
        return $this->morphTo('reference', 'reference_type', 'reference_id');
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeForDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('entry_date', [$from, $to]);
    }

    public function scopeForHead($query, string $headId)
    {
        return $query->where('account_head_id', $headId);
    }

    // ─── Derived Attributes ────────────────────────────────────────────────────

    /**
     * Running balance helper (used in report generation, not stored).
     */
    public function getNetAttribute(): float
    {
        return (float)$this->credit - (float)$this->debit;
    }
}
