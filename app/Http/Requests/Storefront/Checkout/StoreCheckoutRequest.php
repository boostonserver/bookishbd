<?php

namespace App\Http\Requests\Storefront\Checkout;

use App\DTO\CheckoutData;
use App\Enums\OrderLineType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\OrderPayment;
use App\Services\Orders\CheckoutService;
use App\Services\Payment\PaymentGatewayService;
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
        $manualPayment = (array) $this->input('manual_payment', []);

        $phone = $this->normalizeBdPhone((string) ($customer['phone'] ?? ''));
        $senderPhone = $this->normalizeBdPhone((string) ($manualPayment['sender_number'] ?? ''));

        $rawUseWallet = $this->input('use_wallet');
        if (is_string($rawUseWallet)) {
            $rawUseWallet = filter_var($rawUseWallet, FILTER_VALIDATE_BOOLEAN);
        }

        $preOrderPaymentOption = (string) $this->input('pre_order_payment_option', 'full');
        if (! in_array($preOrderPaymentOption, ['advance', 'full'], true)) {
            $preOrderPaymentOption = 'full';
        }

        $trxId = mb_strtoupper(trim((string) ($manualPayment['transaction_id'] ?? '')));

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
            'pre_order_payment_option' => $preOrderPaymentOption,
            'manual_payment' => [
                'sender_number' => $senderPhone !== '' ? $senderPhone : null,
                'transaction_id' => $trxId !== '' ? $trxId : null,
                'sender_name' => $this->nullableTrimmed($manualPayment['sender_name'] ?? null),
                'bank_id' => $this->nullableTrimmed($manualPayment['bank_id'] ?? null),
                'transfer_type' => $this->nullableTrimmed($manualPayment['transfer_type'] ?? null),
            ],
            'use_wallet' => (bool) $rawUseWallet,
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
            'pre_order_payment_option' => ['nullable', 'string', 'in:advance,full'],
            'manual_payment' => ['nullable', 'array'],
            'manual_payment.sender_number' => ['nullable', 'string', 'max:25'],
            'manual_payment.transaction_id' => ['nullable', 'string', 'max:100'],
            'manual_payment.sender_name' => ['nullable', 'string', 'max:120'],
            'manual_payment.bank_id' => ['nullable', 'string', 'max:64'],
            'manual_payment.transfer_type' => ['nullable', 'string', 'in:ibanking,branch_deposit'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],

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
                $validator->errors()->add('payment_method', 'সুন্দরবন কুরিয়ারে ক্যাশ অন ডেলিভারি (COD) প্রযোজ্য নয়। অনুগ্রহ করে বিকাশ বা ব্যাংক ট্রান্সফার নির্বাচন করুন।');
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

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $amountDueNow = $this->resolveAmountDueNow();
            if ($amountDueNow !== null && $amountDueNow <= 0) {
                return;
            }

            $gatewayService = app(PaymentGatewayService::class);
            $manual = (array) $this->input('manual_payment', []);
            $trxId = trim((string) ($manual['transaction_id'] ?? ''));

            if ($paymentMethod === PaymentMethod::BkashPersonal->value) {
                $senderNumber = trim((string) ($manual['sender_number'] ?? ''));
                if (! preg_match('/^01[3-9]\d{8}$/', $senderNumber)) {
                    $validator->errors()->add(
                        'manual_payment.sender_number',
                        'যে বিকাশ নম্বর থেকে টাকা পাঠিয়েছেন, সেই সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন 017XXXXXXXX)।'
                    );
                }

                if (mb_strlen($trxId) < 5) {
                    $validator->errors()->add(
                        'manual_payment.transaction_id',
                        'বিকাশ সেন্ড মানি করার পর প্রাপ্ত সঠিক Transaction ID (TrxID) লিখুন।'
                    );
                } elseif ($this->isDuplicateManualTransaction(PaymentMethod::BkashPersonal->value, $trxId)) {
                    $validator->errors()->add(
                        'manual_payment.transaction_id',
                        'এই বিকাশ Transaction ID (TrxID) ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।'
                    );
                }

                if ($gatewayService->isBkashPersonalProofRequired() && ! $this->hasFile('payment_proof')) {
                    $validator->errors()->add(
                        'payment_proof',
                        'বিকাশ পেমেন্টের স্ক্রিনশট আপলোড করা আবশ্যক।'
                    );
                }
            }

            if ($paymentMethod === PaymentMethod::BankTransfer->value) {
                $senderName = trim((string) ($manual['sender_name'] ?? ''));
                $bankId = trim((string) ($manual['bank_id'] ?? ''));
                $transferType = trim((string) ($manual['transfer_type'] ?? ''));

                if (mb_strlen($senderName) < 2) {
                    $validator->errors()->add(
                        'manual_payment.sender_name',
                        'প্রেরকের (Sender) ব্যাংক অ্যাকাউন্ট হোল্ডারের নাম লিখুন।'
                    );
                }

                if ($gatewayService->findBankAccount($bankId) === null) {
                    $validator->errors()->add(
                        'manual_payment.bank_id',
                        'আপনি কোন ব্যাংক অ্যাকাউন্টে টাকা পাঠিয়েছেন তা নির্বাচন করুন।'
                    );
                }

                if (! in_array($transferType, ['ibanking', 'branch_deposit'], true)) {
                    $validator->errors()->add(
                        'manual_payment.transfer_type',
                        'ব্যাংক ট্রান্সফারের মাধ্যম নির্বাচন করুন (iBanking / App অথবা ব্রাঞ্চ ডিপোজিট)।'
                    );
                }

                $hasTrx = mb_strlen($trxId) >= 3;
                $hasProof = $this->hasFile('payment_proof');

                if ($gatewayService->isBankTransferProofRequired() && ! $hasProof) {
                    $validator->errors()->add(
                        'payment_proof',
                        'ব্যাংক ডিপোজিট স্লিপ বা ট্রান্সফার স্ক্রিনশট আপলোড করা আবশ্যক।'
                    );
                } elseif (! $hasTrx && ! $hasProof) {
                    $message = 'ব্যাংক Transaction Reference / TrxID দিন অথবা পেমেন্ট রসিদ / স্ক্রিনশট আপলোড করুন (অন্তত একটি আবশ্যক)।';
                    $validator->errors()->add('manual_payment.transaction_id', $message);
                    $validator->errors()->add('payment_proof', $message);
                } elseif ($hasTrx && $this->isDuplicateManualTransaction(PaymentMethod::BankTransfer->value, $trxId)) {
                    $validator->errors()->add(
                        'manual_payment.transaction_id',
                        'এই ব্যাংক Transaction Reference / TrxID ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।'
                    );
                }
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
            'payment_method.in' => 'নির্বাচিত পেমেন্ট পদ্ধতিটি বর্তমানে সক্রিয় নয়।',
            'payment_proof.file' => 'সঠিক ফাইল আপলোড করুন।',
            'payment_proof.mimes' => 'পেমেন্ট প্রুফ হিসেবে JPG, PNG, WebP ছবি অথবা PDF ফাইল আপলোড করুন।',
            'payment_proof.max' => 'পেমেন্ট প্রুফ ফাইলটি সর্বোচ্চ ৫ মেগাবাইট (5 MB) হতে পারবে।',
            'terms_accepted.accepted' => 'অর্ডার সম্পন্ন করতে শর্তাবলি ও নীতিমালা গ্রহণ করুন।',
        ];
    }

    private function normalizeBdPhone(string $raw): string
    {
        $phone = preg_replace('/[^\d+]/u', '', $raw) ?? '';
        if (str_starts_with($phone, '+88')) {
            return substr($phone, 3);
        }

        if (str_starts_with($phone, '88') && strlen($phone) === 13) {
            return substr($phone, 2);
        }

        return $phone;
    }

    private function isDuplicateManualTransaction(string $provider, string $trxId): bool
    {
        return OrderPayment::query()
            ->where('provider', $provider)
            ->where('provider_transaction_id', $trxId)
            ->whereNotIn('status', [
                PaymentStatus::Failed->value,
                PaymentStatus::Cancelled->value,
            ])
            ->exists();
    }

    private function resolveAmountDueNow(): ?int
    {
        try {
            $customer = auth('customer')->user();
            $quote = app(CheckoutService::class)->quote(
                CheckoutData::forQuote(
                    $this->all(),
                    $customer?->id,
                    (string) $this->ip(),
                    $this->userAgent(),
                )
            );

            return (int) ($quote['amount_due_now'] ?? 0);
        } catch (\Throwable) {
            return null;
        }
    }

    private function nullableTrimmed(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }
}
