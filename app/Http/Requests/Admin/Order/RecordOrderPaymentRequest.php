<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Order;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class RecordOrderPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('orders.update') === true;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'provider_transaction_id' => ['nullable', 'string', 'max:120'],
            'provider_reference' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
