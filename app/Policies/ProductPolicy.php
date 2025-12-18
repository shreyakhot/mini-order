<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;


class ProductPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function create(User $user) {
    return $user->isVendor() || $user->isAdmin();
}
public function update(User $user, Product $product) {
    return $user->isAdmin() || ($user->isVendor() && $product->vendor_id === $user->id);
}
public function view(User $user, Product $product) {
    return true;
}
public function delete(User $user, Product $product) {
    return $user->isAdmin() || ($user->isVendor() && $product->vendor_id === $user->id);
}
}
