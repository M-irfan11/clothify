<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => ['sometimes', 'string', Rule::in(array_keys(Product::CATEGORIES))],
            'fabric' => ['sometimes', 'string', Rule::in(array_keys(Product::FEBRIC_TYPES))],
            'size' => ['sometimes', 'string', 'max:10'],
            'color' => ['sometimes', 'string', 'max:30'],
            'featured' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:24'],
        ];
    }
}
