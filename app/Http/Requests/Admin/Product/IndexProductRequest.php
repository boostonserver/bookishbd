<?php

namespace App\Http\Requests\Admin\Product;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(ProductStatus::class)],
            'type' => ['nullable', Rule::enum(ProductType::class)],
            'stock' => ['nullable', Rule::in(['in_stock', 'low_stock', 'out_of_stock'])],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'sort' => [
                'nullable',
                Rule::in(['newest', 'oldest', 'name_asc', 'name_desc', 'price_asc', 'price_desc']),
            ],
            'featured' => ['nullable', 'string', 'in:0,1'],
            'pre_order' => ['nullable', Rule::in(['active', 'ended'])],
            'per_page' => ['nullable', 'integer', Rule::in([20, 50, 100])],
        ];
    }
}
