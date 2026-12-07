<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class IndexProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'search' => filled($this->input('search'))
                ? trim((string) $this->input('search'))
                : null,
            'category' => filled($this->input('category'))
                ? trim((string) $this->input('category'))
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'],
            'category' => [
                'nullable',
                'string',
                'max:160',
                Rule::exists('categories', 'slug')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', Rule::in(['in_stock'])],
            'min_rating' => ['nullable', 'numeric', Rule::in([3, 4, 5])],
            'sort' => [
                'nullable',
                Rule::in([
                    'newest',
                    'price_asc',
                    'price_desc',
                    'name_asc',
                    'rating_desc',
                ]),
            ],
            'per_page' => ['nullable', 'integer', Rule::in([12, 24, 36, 48])],
        ];
    }


    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (
                is_numeric($this->input('min_price'))
                && is_numeric($this->input('max_price'))
                && (float) $this->input('max_price') < (float) $this->input('min_price')
            ) {
                $validator->errors()->add(
                    'max_price',
                    'The maximum price must be greater than or equal to the minimum price.'
                );
            }
        });
    }
}
