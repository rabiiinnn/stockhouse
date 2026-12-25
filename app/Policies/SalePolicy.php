<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Manager, UserRole::Staff);
    }

    public function view(User $user, Sale $sale): bool
    {
        return (int) $user->company_id === (int) $sale->company_id && $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Sale $sale): bool
    {
        return (int) $user->company_id === (int) $sale->company_id && $user->hasRole(UserRole::Admin, UserRole::Manager);
    }

    public function delete(User $user, Sale $sale): bool
    {
        return (int) $user->company_id === (int) $sale->company_id && $user->hasRole(UserRole::Admin, UserRole::Manager);
    }
}
