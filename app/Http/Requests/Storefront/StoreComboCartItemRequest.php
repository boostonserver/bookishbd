<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

final class StoreComboCartItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'offer_id' => ['required', 'string', 'max:200'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}
