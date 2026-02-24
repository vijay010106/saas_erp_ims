<?php

namespace App\Traits;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;

trait HasTenancy
{
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (Model $model) {
            if (session()->has('school_id')) {
                $model->school_id = session()->get('school_id');
            }
        });
    }
}
