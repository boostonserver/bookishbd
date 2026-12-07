<?php

namespace App\Http\Requests\Admin\Order;

use App\Enums\PaymentMethod;
use Illuminate\Validation\Rule;

class QuoteCheckoutRequest extends StoreCheckoutRequest
{
    public function rules(): array
    {
        $enabledPaymentMethods = collect(config('orders.payment_methods', []))
            ->filter(fn (array $settings): bool => (bool) ($settings['enabled'] ?? false))
            ->keys()
            ->all();

        return [
            'idempotency_key' => ['nullable', 'string', 'min:16', 'max:64'],
            'items' => ['required', 'array', 'min:1', 'max:'.config('orders.checkout.max_distinct_items', 50)],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:'.config('orders.checkout.max_quantity_per_item', 20)],
            'shipping.district' => ['required', 'string', 'max:120'],
            'payment_method' => ['nullable', Rule::enum(PaymentMethod::class), Rule::in($enabledPaymentMethods)],
            'coupon_code' => ['nullable', 'string', 'max:64'],
        ];
    }
}
