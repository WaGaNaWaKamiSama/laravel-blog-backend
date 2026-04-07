<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Requests\StoreRoleRequest;
use App\Requests\UpdateRoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Exception;

class RoleController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $this->authorize('viewAny', Role::class);
        try {
            $roles = Role::with('permissions')->get();
            return $this->successResponse($roles, 'Roller listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Roller yüklenirken hata oluştu', 500);
        }
    }

    public function store(StoreRoleRequest $request)
    {
        $this->authorize('create', Role::class);
        try {
            $role = Role::create($request->validated());
            
            if ($request->permissions) {
                $role->syncPermissions($request->permissions);
            }

            return $this->successResponse($role->load('permissions'), 'Rol başarıyla oluşturuldu', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Rol oluşturulurken hata oluştu', 500);
        }
    }

    public function show(Role $role)
    {
        $this->authorize('view', $role);
        try {
            return $this->successResponse($role->load('permissions'), 'Rol detayı');
        } catch (Exception $e) {
            return $this->errorResponse('Rol bulunamadı', 404);
        }
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $this->authorize('update', $role);
        try {
            $role->update($request->validated());
            
            if ($request->permissions) {
                $role->syncPermissions($request->permissions);
            }

            return $this->successResponse($role->load('permissions'), 'Rol başarıyla güncellendi');
        } catch (Exception $e) {
            return $this->errorResponse('Rol güncellenirken hata oluştu', 500);
        }
    }

    public function destroy(Role $role)
    {
        $this->authorize('delete', $role);
        try {
            $role->delete();
            return $this->successResponse(null, 'Rol başarıyla silindi');
        } catch (Exception $e) {
            return $this->errorResponse('Rol silinirken hata oluştu', 500);
        }
    }

    public function permissions()
    {
        $this->authorize('viewAny', Role::class);
        try {
            $permissions = Permission::all();
            return $this->successResponse($permissions, 'Yetkiler listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yetkiler yüklenirken hata oluştu', 500);
        }
    }
}