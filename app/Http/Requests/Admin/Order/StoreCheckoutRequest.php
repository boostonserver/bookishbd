<?php

namespace App\Http\Requests\Admin\Order;

use App\Enums\PaymentMethod;
use App\Http\Requests\Admin\Concerns\NormalizesBanglaDigits;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
{
    use NormalizesBanglaDigits;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $customer = $this->input('customer', []);
        $customer['phone'] = $this->normalizeBangladeshPhone($customer['phone'] ?? null);

        $this->merge([
            'customer' => $customer,
            'coupon_code' => $this->filled('coupon_code') ? strtoupper(trim((string) $this->input('coupon_code'))) : null,
        ]);
    }

    public function rules(): array
    {
        $enabledPaymentMethods = collect(config('orders.payment_methods', []))
            ->filter(fn (array $settings): bool => (bool) ($settings['enabled'] ?? false))
            ->keys()
            ->all();

        return [
            'idempotency_key' => ['required', 'string', 'min:16', 'max:64'],
            'items' => ['required', 'array', 'min:1', 'max:'.config('orders.checkout.max_distinct_items', 50)],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:'.config('orders.checkout.max_quantity_per_item', 20)],
            'customer.name' => ['required', 'string', 'max:150'],
            'customer.email' => ['nullable', 'email:rfc', 'max:190'],
            'customer.phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/', 'max:32'],
            'shipping.district' => ['required', 'string', 'max:120'],
            'shipping.area' => ['required', 'string', 'max:120'],
            'shipping.address_line_1' => ['required', 'string', 'max:255'],
            'shipping.address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping.postcode' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class), Rule::in($enabledPaymentMethods)],
            'coupon_code' => ['nullable', 'string', 'max:64'],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
