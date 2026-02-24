<?php

namespace App\Policies;

use App\Models\Subscription;
use App\Models\User;

class SubscriptionPolicy
{
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-subscriptions');
    }

    public function view(User $user, Subscription $subscription): bool
    {
        return $user->hasPermissionTo('view-subscriptions');
    }

    public function create(User $user): bool
    {
        return false; // Automatically created by system
    }

    public function update(User $user, Subscription $subscription): bool
    {
        return $user->hasPermissionTo('update-subscriptions');
    }

    public function delete(User $user, Subscription $subscription): bool
    {
        return $user->hasPermissionTo('delete-subscriptions');
    }
}
