<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Contract;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContractPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasRole('super_admin') || $user->can('view contracts');
    }

    public function view(User $user, Contract $contract)
    {
        return $user->hasRole('super_admin') || $user->can('view contracts');
    }

    public function create(User $user)
    {
        return $user->hasRole('super_admin') || $user->can('create contracts');
    }

    public function update(User $user, Contract $contract)
    {
        return $user->hasRole('super_admin') || $user->can('edit contracts');
    }

    public function delete(User $user, Contract $contract)
    {
        return $user->hasRole('super_admin') || $user->can('delete contracts');
    }
}