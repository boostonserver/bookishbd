<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Offer;

use App\Models\Offer;
use Illuminate\Validation\Rule;

final class UpdateOfferRequest extends BaseOfferRequest
{
    public function authorize(): bool
    {
        $offer = $this->route('offer');

        return $offer instanceof Offer
            && ($this->user('admin')?->can('update', $offer) ?? false);
    }

    public function rules(): array
    {
        /** @var Offer $offer */
        $offer = $this->route('offer');

        return [
            ...$this->offerRules(),
            'slug' => [
                'nullable',
                'string',
                'max:200',
                'alpha_dash:ascii',
                Rule::unique(Offer::class, 'slug')->ignore($offer),
            ],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
