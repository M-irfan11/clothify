<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productCodeRule = Rule::unique('products', 'product_code');
        $product = $this->route('product');

        if ($product instanceof Product) {
            $productCodeRule->ignore($product);
        }

        return [
            'product_code' => ['required', 'string', 'max:30', $productCodeRule],
            'product_name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'febric_type' => ['required', Rule::in(array_keys(Product::FEBRIC_TYPES))],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Product::STATUSES))],
            'is_published' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
            'moq' => ['required', 'integer', 'min:1', 'max:1000000'],
            'images' => ['sometimes', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
