<?php

namespace App\Http\Requests\Storefront\Checkout;

use App\Enums\OrderLineType;
use App\Enums\PaymentMethod;
use App\Services\Payment\PaymentGatewayService;
use Illuminate\Validation\Rule;

final class QuoteCheckoutRequest extends CheckoutJsonRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $shipping = (array) $this->input('shipping', []);
        $shippingMethod = (string) ($shipping['method'] ?? 'home_delivery');
        $gatewayService = app(PaymentGatewayService::class);
        $paymentMethod = $this->input('payment_method') ?: $this->defaultPaymentMethod();

        if ($shippingMethod === 'courier_sundarban' && $paymentMethod === PaymentMethod::CashOnDelivery->value) {
            $paymentMethod = $gatewayService->firstOnlineMethod() ?? PaymentMethod::BkashMerchant->value;
        }

        $preOrderPaymentOption = (string) $this->input('pre_order_payment_option', 'full');
        if ($shippingMethod === 'courier_sundarban' || ! in_array($preOrderPaymentOption, ['advance', 'full'], true)) {
            $preOrderPaymentOption = 'full';
        }

        $this->merge([
            'shipping' => array_merge($shipping, [
                'district' => trim((string) ($shipping['district'] ?? '')),
                'area' => trim((string) ($shipping['area'] ?? '')),
                'address_line_1' => trim((string) ($shipping['address_line_1'] ?? '')),
                'method' => $shippingMethod,
            ]),
            'coupon_code' => $this->normalizedCouponCode(),
            'payment_method' => $paymentMethod,
            'pre_order_payment_option' => $preOrderPaymentOption,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:'.max(1, (int) config('orders.checkout.max_distinct_items', 50))],
            'items.*.type' => ['required', Rule::enum(OrderLineType::class)],
            'items.*.product_id' => [
                'nullable',
                'integer',
                Rule::exists('products', 'id')->whereNull('deleted_at'),
            ],
            'items.*.offer_id' => [
                'nullable',
                'integer',
                Rule::exists('offers', 'id')->whereNull('deleted_at'),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:'.max(1, (int) config('orders.checkout.max_quantity_per_item', 20))],

            'shipping' => ['required', 'array'],
            'shipping.district' => ['required', 'string', 'max:100'],
            'shipping.area' => ['nullable', 'string', 'max:150'],
            'shipping.address_line_1' => ['nullable', 'string', 'max:255'],
            'shipping.method' => ['nullable', 'string', 'in:home_delivery,courier_sundarban'],

            'payment_method' => ['required', Rule::enum(PaymentMethod::class), Rule::in($this->enabledPaymentMethods())],
            'pre_order_payment_option' => ['nullable', 'string', 'in:advance,full'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'use_wallet' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $validator->after(function (\Illuminate\Validation\Validator $validator): void {
            $seen = [];

            foreach ((array) $this->input('items', []) as $index => $item) {
                $type = (string) ($item['type'] ?? '');
                $productId = isset($item['product_id']) ? (int) $item['product_id'] : null;
                $offerId = isset($item['offer_id']) ? (int) $item['offer_id'] : null;

                if ($type === OrderLineType::Combo->value) {
                    if (! $offerId) {
                        $validator->errors()->add("items.{$index}.offer_id", 'কম্বো অফারের পরিচয় পাওয়া যায়নি।');
                        continue;
                    }
                    $key = "combo:{$offerId}";
                } else {
                    if (! $productId) {
                        $validator->errors()->add("items.{$index}.product_id", 'পণ্যের পরিচয় পাওয়া যায়নি।');
                        continue;
                    }
                    $key = "product:{$productId}";
                }

                if (isset($seen[$key])) {
                    $validator->errors()->add("items.{$index}", 'একই cart line একাধিকবার পাঠানো হয়েছে।');
                }
                $seen[$key] = true;
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Checkout করার জন্য অন্তত একটি পণ্য প্রয়োজন।',
            'items.min' => 'Checkout করার জন্য অন্তত একটি পণ্য প্রয়োজন।',
            'items.*.product_id.exists' => 'নির্বাচিত একটি পণ্য আর পাওয়া যাচ্ছে না।',
            'items.*.quantity.min' => 'পণ্যের পরিমাণ অন্তত ১ হতে হবে।',
            'items.*.quantity.max' => 'একটি পণ্যের সর্বোচ্চ ২০টি অর্ডার করা যাবে।',
            'shipping.district.required' => 'ডেলিভারি জেলা নির্বাচন করুন।',
            'payment_method.enum' => 'সঠিক পেমেন্ট পদ্ধতি নির্বাচন করুন।',
        ];
    }
}
