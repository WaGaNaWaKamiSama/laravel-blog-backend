<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|unique:roles,name|max:255',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Rol adı zorunludur.',
            'name.unique' => 'Bu rol adı zaten kullanılmaktadır.',
            'display_name.required' => 'Görünen ad zorunludur.',
            'permissions.*.exists' => 'Seçilen yetki geçerli değil.',
        ];
    }
}