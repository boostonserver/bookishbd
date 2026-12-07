<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Offer;

use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use App\Models\Offer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class IndexOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('viewAny', Offer::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:200'],
            'kind' => ['nullable', Rule::enum(OfferKind::class)],
            'status' => ['nullable', Rule::enum(OfferStatus::class)],
            'availability' => ['nullable', Rule::in(['live', 'scheduled', 'expired'])],
            'per_page' => ['nullable', 'integer', Rule::in([20, 50, 100])],
        ];
    }
}
