<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use App\Enums\OfferKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class IndexOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'kind' => [
                'nullable',
                'string',
                Rule::enum(OfferKind::class),
            ],
            'per_page' => [
                'nullable',
                'integer',
                Rule::in([12, 24, 36]),
            ],
        ];
    }

    public function kind(): ?OfferKind
    {
        $kind = $this->validated('kind');

        return filled($kind) ? OfferKind::from((string) $kind) : null;
    }

    public function perPage(): int
    {
        return (int) ($this->validated('per_page') ?? 12);
    }
}
