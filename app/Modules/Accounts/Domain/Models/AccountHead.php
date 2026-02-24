<?php

namespace App\Modules\Accounts\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountHead extends Model
{
    use HasUuids, HasTenancy, SoftDeletes;

    protected $table = 'account_heads';

    protected $fillable = [
        'school_id',
        'parent_id',
        'code',
        'name',
        'type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ─── Self-referential hierarchy ────────────────────────────────────────────

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AccountHead::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AccountHead::class, 'parent_id');
    }

    // ─── Transaction relationships ─────────────────────────────────────────────

    public function incomeRecords(): HasMany
    {
        return $this->hasMany(IncomeRecord::class, 'account_head_id');
    }

    public function expenseRecords(): HasMany
    {
        return $this->hasMany(ExpenseRecord::class, 'account_head_id');
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class, 'account_head_id');
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class, 'account_head_id');
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    // ─── Accessors ─────────────────────────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'income'    => 'Income',
            'expense'   => 'Expense',
            'asset'     => 'Asset',
            'liability' => 'Liability',
            'equity'    => 'Equity',
            default     => ucfirst($this->type),
        };
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            'income'    => 'success',
            'expense'   => 'danger',
            'asset'     => 'primary',
            'liability' => 'warning',
            'equity'    => 'info',
            default     => 'secondary',
        };
    }
}
