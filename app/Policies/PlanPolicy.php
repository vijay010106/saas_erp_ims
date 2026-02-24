<?php

namespace App\Policies;

use App\Models\Plan;
use App\Models\User;

class PlanPolicy
{
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-plans');
    }

    public function view(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('view-plans');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-plans');
    }

    public function update(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('update-plans');
    }

    public function delete(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('delete-plans');
    }
}
