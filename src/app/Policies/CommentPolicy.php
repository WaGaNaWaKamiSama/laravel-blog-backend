<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Comment;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view comments') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, Comment $comment)
    {
        return $user->hasPermissionTo('view comments') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create comments') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function update(User $user, Comment $comment)
    {
        return $user->hasPermissionTo('edit comments') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function delete(User $user, Comment $comment)
    {
        return $user->hasPermissionTo('delete comments') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }
}
