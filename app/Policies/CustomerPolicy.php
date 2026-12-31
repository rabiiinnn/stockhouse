<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Staff);
    }

    public function view(User $user, Customer $customer): bool
    {
        return (int) $user->company_id === (int) $customer->company_id && $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Customer $customer): bool
    {
        return (int) $user->company_id === (int) $customer->company_id && $this->viewAny($user);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return (int) $user->company_id === (int) $customer->company_id
            && $this->viewAny($user)
            && ! $customer->sales()->exists();
    }
}
