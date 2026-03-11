<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view categories') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, Category $category)
    {
        return $user->hasPermissionTo('view categories') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create categories') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function update(User $user, Category $category)
    {
        return $user->hasPermissionTo('edit categories') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function delete(User $user, Category $category)
    {
        return $user->hasPermissionTo('delete categories') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }
}
