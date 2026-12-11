<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GetAllProductsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'nullable|integer|min:1|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.integer' => 'Идентификатор категории должен быть числом',
            'category_id.exists' => 'Категории с таким идентификатором не существует',
            'category_id.min' => 'Идентификатор категории должен быть больше 0'
        ];
    }
}
