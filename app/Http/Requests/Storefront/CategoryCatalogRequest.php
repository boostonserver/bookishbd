<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class CategoryCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'subcategory' => ['nullable', 'string', 'max:160'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'stock' => ['nullable', Rule::in(['in_stock'])],
            'min_rating' => ['nullable', 'numeric', Rule::in([3, 4, 5])],
            'sort' => [
                'nullable',
                Rule::in(['newest', 'price_asc', 'price_desc', 'name_asc', 'rating_desc']),
            ],
            'per_page' => ['nullable', 'integer', Rule::in([12, 18, 24, 30, 36, 48])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'subcategory' => $this->normalizeString($this->query('subcategory')),
            'stock' => $this->normalizeString($this->query('stock')),
            'sort' => $this->normalizeString($this->query('sort')),
            'min_rating' => $this->query('min_rating') !== null && is_numeric($this->query('min_rating'))
                ? (int) $this->query('min_rating')
                : null,
        ]);
    }

    public function subcategorySlug(): ?string
    {
        $value = $this->validated('subcategory');

        return is_string($value) && $value !== '' ? $value : null;
    }

    /**
     * @return array{min_price?: float, max_price?: float, stock?: string, min_rating?: int, sort?: string}
     */
    public function catalogFilters(): array
    {
        return Arr::whereNotNull(Arr::only($this->validated(), [
            'min_price',
            'max_price',
            'stock',
            'min_rating',
            'sort',
        ]));
    }

    public function perPage(): int
    {
        $default = (int) (app(\App\Services\SettingService::class)->get('catalog_products_per_page') ?: 24);

        return (int) ($this->validated('per_page') ?? $default);
    }

    private function normalizeString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value !== '' ? $value : null;
    }
}
