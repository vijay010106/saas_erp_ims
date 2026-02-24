<?php

namespace App\Modules\Exam\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamType extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $fillable = [
        'school_id',
        'name',
        'slug',
        'description',
        'status',
    ];

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }
}
