<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Requests\AssignRoleRequest;
use App\Models\User;
use Exception;

class UserRoleController extends Controller
{
    use ApiResponseTrait;

    public function assignRole(AssignRoleRequest $request, User $user)
    {
        try {
            $user->syncRoles($request->roles);
            return $this->successResponse($user->load('roles'), 'Roller başarıyla atandı');
        } catch (Exception $e) {
            return $this->errorResponse('Rol atanırken hata oluştu', 500);
        }
    }

    public function removeRole(User $user, $role)
    {
        try {
            $user->removeRole($role);
            return $this->successResponse($user->load('roles'), 'Rol başarıyla kaldırıldı');
        } catch (Exception $e) {
            return $this->errorResponse('Rol kaldırılırken hata oluştu', 500);
        }
    }

    public function getUserRoles(User $user)
    {
        try {
            return $this->successResponse($user->load('roles'), 'Kullanıcı rolleri');
        } catch (Exception $e) {
            return $this->errorResponse('Kullanıcı rolleri yüklenirken hata oluştu', 500);
        }
    }
}