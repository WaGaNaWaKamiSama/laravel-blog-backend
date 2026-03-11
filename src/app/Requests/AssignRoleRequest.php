<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ];
    }

    public function messages(): array
    {
        return [
            'roles.required' => 'En az bir rol seçilmelidir.',
            'roles.*.exists' => 'Seçilen rol geçerli değil.',
        ];
    }
}