<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('frontend edit posts');
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255|min:3',
            'content' => 'sometimes|string|min:10',
            'category_id' => 'sometimes|exists:categories,id',
            'image' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'Başlık en az 3 karakter olmalıdır.',
            'title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'content.min' => 'İçerik en az 10 karakter olmalıdır.',
            'category_id.exists' => 'Seçilen kategori geçerli değil.',
        ];
    }
}