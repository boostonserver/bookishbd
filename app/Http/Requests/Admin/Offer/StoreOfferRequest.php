<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Offer;

use App\Models\Offer;
use Illuminate\Validation\Rule;

final class StoreOfferRequest extends BaseOfferRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('create', Offer::class) ?? false;
    }

    public function rules(): array
    {
        return [
            ...$this->offerRules(),
            'slug' => [
                'nullable',
                'string',
                'max:200',
                'alpha_dash:ascii',
                Rule::unique(Offer::class, 'slug'),
            ],
        ];
    }
}
