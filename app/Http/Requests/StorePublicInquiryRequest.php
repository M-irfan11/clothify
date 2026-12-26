<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StorePublicInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(['quote', 'contact'])],
            'name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'required_if:type,quote', 'string', 'max:180'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
            'items' => ['sometimes', 'array', 'max:10'],
            'items.*.product_slug' => [
                'required',
                'string',
                'distinct',
                Rule::exists('products', 'slug')->where(
                    fn (Builder $query) => $query
                        ->where('status', 'active')
                        ->where('is_published', true)
                        ->whereNull('deleted_at')
                ),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'attachment' => ['nullable', File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(10 * 1024)],
        ];
    }
}
