<?php

namespace App\Modules\Accounts\Domain\Models;

use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasUuids, HasTenancy, SoftDeletes;

    protected $table = 'budgets';

    protected $fillable = [
        'school_id',
        'account_head_id',
        'academic_year_id',
        'amount',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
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
}
