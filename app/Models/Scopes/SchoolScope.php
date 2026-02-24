<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SchoolScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Bypass scope for Super Admins or if we are not in a tenant context
        if (auth()->hasUser() && auth()->user()->hasRole('super-admin')) {
            return;
        }

        if (session()->has('school_id')) {
            $builder->where($model->getTable() . '.school_id', session()->get('school_id'));
        }
    }
}
