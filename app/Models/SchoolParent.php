<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolParent extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $table = 'parents';

    protected $fillable = [
        'school_id',
        'first_name',
        'last_name',
        'father_name',
        'father_phone',
        'mother_name',
        'mother_phone',
        'father_occupation',
        'mother_occupation',
        'email',
        'phone',
        'occupation',
        'address',
        'status',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }
}
