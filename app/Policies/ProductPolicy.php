<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Manager);
    }

    public function view(User $user, Product $product): bool
    {
        return (int) $user->company_id === (int) $product->company_id && $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Product $product): bool
    {
        return (int) $user->company_id === (int) $product->company_id && $this->viewAny($user);
    }

    public function delete(User $user, Product $product): bool
    {
        return (int) $user->company_id === (int) $product->company_id && $this->viewAny($user);
    }
}
