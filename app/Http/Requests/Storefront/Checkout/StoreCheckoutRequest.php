<?php

namespace App\Http\Requests\Storefront\Checkout;

use App\Enums\OrderLineType;
use App\Enums\PaymentMethod;
use App\Services\SettingService;
use Illuminate\Validation\Rule;

final class StoreCheckoutRequest extends CheckoutJsonRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $customer = (array) $this->input('customer', []);
        $shipping = (array) $this->input('shipping', []);

        $phone = preg_replace('/[^\d+]/u', '', (string) ($customer['phone'] ?? '')) ?? '';
        if (str_starts_with($phone, '+88')) {
            $phone = substr($phone, 3);
        } elseif (str_starts_with($phone, '88') && strlen($phone) === 13) {
            $phone = substr($phone, 2);
        }

        $this->merge([
            'idempotency_key' => trim((string) $this->input('idempotency_key', '')),
            'customer' => array_merge($customer, [
                'name' => trim((string) ($customer['name'] ?? '')),
                'email' => $this->nullableTrimmed($customer['email'] ?? null),
                'phone' => $phone,
            ]),
            'shipping' => array_merge($shipping, [
                'district' => trim((string) ($shipping['district'] ?? '')),
                'area' => trim((string) ($shipping['area'] ?? '')),
                'address_line_1' => trim((string) ($shipping['address_line_1'] ?? '')),
                'address_line_2' => $this->nullableTrimmed($shipping['address_line_2'] ?? null),
                'postcode' => $this->nullableTrimmed($shipping['postcode'] ?? null),
            ]),
            'coupon_code' => $this->normalizedCouponCode(),
            'customer_note' => $this->nullableTrimmed($this->input('customer_note')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'idempotency_key' => ['required', 'string', 'uuid', 'max:64'],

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

            'customer' => ['required', 'array'],
            'customer.name' => ['required', 'string', 'min:2', 'max:120'],
            'customer.phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
            'customer.email' => ['nullable', 'email:rfc', 'max:190'],

            'shipping.district' => ['required', 'string', 'max:100'],
            'shipping.area' => ['required', 'string', 'max:150'],
            'shipping.address_line_1' => ['required', 'string', 'max:500'],
            'shipping.address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping.postcode' => ['nullable', 'string', 'max:20'],
            'shipping.method' => ['nullable', 'string', 'in:home_delivery,courier_sundarban'],

            'payment_method' => ['required', Rule::enum(PaymentMethod::class), Rule::in($this->enabledPaymentMethods())],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'use_wallet' => ['nullable', 'boolean'],
            'customer_note' => ['nullable', 'string', 'max:1000'],
            'terms_accepted' => (bool) app(SettingService::class)->get('terms_acceptance_required', true)
                ? ['required', 'accepted']
                : ['nullable'],
        ];
    }

    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $validator->after(function (\Illuminate\Validation\Validator $validator): void {
            $shippingMethod = (string) $this->input('shipping.method', 'home_delivery');
            $paymentMethod = (string) $this->input('payment_method', '');

            if ($shippingMethod === 'courier_sundarban' && $paymentMethod === PaymentMethod::CashOnDelivery->value) {
                $validator->errors()->add('payment_method', 'সুন্দরবন কুরিয়ারে ক্যাশ অন ডেলিভারি (COD) প্রযোজ্য নয়। অনুগ্রহ করে অনলাইন বা অগ্রিম পেমেন্ট নির্বাচন করুন।');
            }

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
            'idempotency_key.required' => 'Checkout নিরাপত্তা key পাওয়া যায়নি। পেজটি রিফ্রেশ করুন।',
            'idempotency_key.uuid' => 'Checkout নিরাপত্তা key সঠিক নয়। পেজটি রিফ্রেশ করুন।',

            'items.required' => 'Checkout করার জন্য অন্তত একটি পণ্য প্রয়োজন।',
            'items.min' => 'Checkout করার জন্য অন্তত একটি পণ্য প্রয়োজন।',
            'items.*.product_id.exists' => 'নির্বাচিত একটি পণ্য আর পাওয়া যাচ্ছে না।',
            'items.*.product_id.distinct' => 'একই পণ্য একাধিক checkout line-এ পাঠানো হয়েছে।',
            'items.*.quantity.min' => 'পণ্যের পরিমাণ অন্তত ১ হতে হবে।',
            'items.*.quantity.max' => 'একটি পণ্যের সর্বোচ্চ ২০টি অর্ডার করা যাবে।',

            'customer.name.required' => 'আপনার নাম লিখুন।',
            'customer.name.min' => 'নাম অন্তত ২ অক্ষরের হতে হবে।',
            'customer.phone.required' => 'মোবাইল নম্বর লিখুন।',
            'customer.phone.regex' => 'সঠিক বাংলাদেশি মোবাইল নম্বর লিখুন, যেমন 01712345678।',
            'customer.email.email' => 'সঠিক ইমেইল ঠিকানা লিখুন।',

            'shipping.district.required' => 'ডেলিভারি জেলা নির্বাচন করুন।',
            'shipping.area.required' => 'থানা বা উপজেলা লিখুন।',
            'shipping.address_line_1.required' => 'সম্পূর্ণ ডেলিভারি ঠিকানা লিখুন।',

            'payment_method.required' => 'একটি পেমেন্ট পদ্ধতি নির্বাচন করুন।',
            'payment_method.enum' => 'সঠিক পেমেন্ট পদ্ধতি নির্বাচন করুন।',
            'terms_accepted.accepted' => 'অর্ডার সম্পন্ন করতে শর্তাবলি ও নীতিমালা গ্রহণ করুন।',
        ];
    }

    private function nullableTrimmed(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }
}
