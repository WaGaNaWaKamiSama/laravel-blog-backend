<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasRole('super_admin') || $user->can('manage roles');
    }

    public function view(User $user, Role $role)
    {
        return $user->hasRole('super_admin') || $user->can('manage roles');
    }

    public function create(User $user)
    {
        return $user->hasRole('super_admin') || $user->can('manage roles');
    }

    public function update(User $user, Role $role)
    {
        return $user->hasRole('super_admin') || $user->can('manage roles');
    }

    public function delete(User $user, Role $role)
    {
        return $user->hasRole('super_admin') || $user->can('manage roles');
    }
}
