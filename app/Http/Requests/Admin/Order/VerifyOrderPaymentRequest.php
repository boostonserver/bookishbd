<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Order;

use Illuminate\Foundation\Http\FormRequest;

final class VerifyOrderPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('orders.update') === true;
    }

    public function rules(): array
    {
        return [
            'provider_transaction_id' => ['nullable', 'string', 'max:120'],
            'provider_reference' => ['nullable', 'string', 'max:120'],
            'auto_confirm_order' => ['nullable', 'boolean'],
        ];
    }
}
