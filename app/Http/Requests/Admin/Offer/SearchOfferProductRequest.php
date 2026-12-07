<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Offer;

use App\Models\Offer;
use Illuminate\Foundation\Http\FormRequest;

final class SearchOfferProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'currency' => $this->filled('currency')
                ? strtoupper(trim((string) $this->input('currency')))
                : null,
        ]);
    }

    public function authorize(): bool
    {
        return $this->user('admin')?->can('viewAny', Offer::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'currency' => ['nullable', 'string', 'size:3'],
        ];
    }
}
