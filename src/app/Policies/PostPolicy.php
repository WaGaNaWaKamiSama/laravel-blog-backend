<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view posts') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, Post $post)
    {
        return $user->hasPermissionTo('view posts') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create posts') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function update(User $user, Post $post)
    {
        return $user->hasPermissionTo('edit posts') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function delete(User $user, Post $post)
    {
        return $user->hasPermissionTo('delete posts') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }
}
