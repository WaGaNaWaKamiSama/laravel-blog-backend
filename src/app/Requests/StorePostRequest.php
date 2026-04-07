<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('frontend create posts');
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|min:3',
            'content' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Başlık alanı zorunludur.',
            'title.min' => 'Başlık en az 3 karakter olmalıdır.',
            'title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'content.required' => 'İçerik alanı zorunludur.',
            'content.min' => 'İçerik en az 10 karakter olmalıdır.',
            'category_id.required' => 'Kategori seçimi zorunludur.',
            'category_id.exists' => 'Seçilen kategori geçerli değil.',
        ];
    }
}