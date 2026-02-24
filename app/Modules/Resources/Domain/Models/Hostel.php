<?php

namespace App\Modules\Resources\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hostel extends Model
{
    use HasUuids, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'type', // boys, girls, combined
        'address',
    ];

    public function rooms(): HasMany
    {
        return $this->hasMany(HostelRoom::class);
    }
}
