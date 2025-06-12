<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductFormRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|integer|min:0|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'discount_min_qty' => 'nullable|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'photo_file' => 'nullable|image|max:4096', // 4MB max
            'stock_upper_limit' => 'required|integer|min:0',
            'stock_lower_limit' => 'required|integer|min:0',
        ];
    }
}