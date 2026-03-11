<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|unique:roles,name,' . $this->role->id . '|max:255',
            'display_name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Bu rol adı zaten kullanılmaktadır.',
            'permissions.*.exists' => 'Seçilen yetki geçerli değil.',
        ];
    }
}