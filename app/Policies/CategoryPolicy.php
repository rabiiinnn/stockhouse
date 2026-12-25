<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Manager);
    }

    public function view(User $user, Category $category): bool
    {
        return (int) $user->company_id === (int) $category->company_id && $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Category $category): bool
    {
        return (int) $user->company_id === (int) $category->company_id && $this->viewAny($user);
    }

    public function delete(User $user, Category $category): bool
    {
        return (int) $user->company_id === (int) $category->company_id && $this->viewAny($user);
    }
}
