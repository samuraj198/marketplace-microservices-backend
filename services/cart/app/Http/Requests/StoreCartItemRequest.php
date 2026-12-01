<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCartItemRequest extends FormRequest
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
            'product_id' => 'required|integer|min:1',
            'product_name' => 'required|string|max:255',
            'img' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'ID товара обязателен для заполнения',
            'product_id.integer' => 'Неверный формат product_id',
            'product_id.min' => 'ID товара должен быть больше 0',
            'product_name.required' => 'Название товара обязательно для заполнения',
            'product_name.max' => 'Максимальная длина названия товара не должна превышать 255',
            'img.max' => 'Максимальная длина названия картинки не должна превышать 255',
            'price.required' => 'Цена товара обязательна для заполнения',
            'price.min' => 'Цена товава не должна быть отрицательной'
        ];
    }
}
