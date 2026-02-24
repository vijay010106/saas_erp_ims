<?php

namespace App\Policies;

use App\Models\Coupon;
use App\Models\User;

class CouponPolicy
{
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-coupons');
    }

    public function view(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('view-coupons');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-coupons');
    }

    public function update(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('update-coupons');
    }

    public function delete(User $user, Coupon $coupon): bool
    {
        return $user->hasPermissionTo('delete-coupons');
    }
}
