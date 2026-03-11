<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view users') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, User $model)
    {
        return $user->hasPermissionTo('view users') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create users') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function update(User $user, User $model)
    {
        return $user->hasPermissionTo('edit users') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function delete(User $user, User $model)
    {
        return $user->hasPermissionTo('delete users') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }
}
