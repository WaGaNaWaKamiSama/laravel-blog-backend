<?php

namespace App\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('frontend create comments');
    }

    public function rules(): array
    {
        return [
            'content' => 'required|string|min:1|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'post_id.required' => 'Post ID zorunludur.',
            'post_id.exists' => 'Seçilen post geçerli değil.',
            'content.required' => 'Yorum içeriği zorunludur.',
            'content.min' => 'Yorum en az 1 karakter olmalıdır.',
            'content.max' => 'Yorum en fazla 1000 karakter olabilir.',
        ];
    }
}