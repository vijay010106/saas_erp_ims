<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeType extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'slug',
        'is_gst_applicable',
        'gst_percentage',
        'status',
    ];

    protected $casts = [
        'is_gst_applicable' => 'boolean',
        'gst_percentage' => 'decimal:2',
    ];

    public function feeMasters(): HasMany
    {
        return $this->hasMany(FeeMaster::class);
    }
}
