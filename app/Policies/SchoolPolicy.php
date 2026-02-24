<?php

namespace App\Policies;

use App\Models\School;
use App\Models\User;

class SchoolPolicy
{
    /**
     * Optional: super-admin bypass.
     */
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-schools');
    }

    public function view(User $user, School $school): bool
    {
        return $user->hasPermissionTo('view-schools');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-schools');
    }

    public function update(User $user, School $school): bool
    {
        return $user->hasPermissionTo('update-schools');
    }

    public function delete(User $user, School $school): bool
    {
        return $user->hasPermissionTo('delete-schools');
    }
}
