<?php

namespace App\Policies;

use App\Models\Module;
use App\Models\User;

class ModulePolicy
{
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-modules');
    }

    public function view(User $user, Module $module): bool
    {
        return $user->hasPermissionTo('view-modules');
    }

    public function update(User $user, Module $module): bool
    {
        return $user->hasPermissionTo('update-modules');
    }
}
