<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'is_beta',
        'version',
    ];

    protected $casts = [
        'is_beta' => 'boolean',
    ];

    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'module_school');
    }
}
