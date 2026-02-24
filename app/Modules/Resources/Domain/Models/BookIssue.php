<?php

namespace App\Modules\Resources\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BookIssue extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'book_id',
        'issueable_id',
        'issueable_type',
        'issue_date',
        'due_date',
        'return_date',
        'fine_amount',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function issueable(): MorphTo
    {
        return $this->morphTo();
    }
}
