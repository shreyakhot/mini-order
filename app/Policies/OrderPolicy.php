<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;


class OrderPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function create(User $user)
    {
        return $user->isCustomer() || $user->isAdmin();
    }
    public function view(User $user, Order $order)
    {
        return $user->isAdmin() || $order->customer_id === $user->id || ($user->isVendor() && $order->items()->whereHas('product', fn($q) => $q->where('vendor_id', $user->id))->exists());
    }
}
