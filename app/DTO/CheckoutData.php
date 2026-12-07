<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\PaymentMethod;

final readonly class CheckoutData
{
    /**
     * @param  list<CheckoutItemData>  $items
     * @param  array<string, mixed>  $manualPayment
     */
    public function __construct(
        public string $idempotencyKey,
        public array $items,
        public string $customerName,
        public ?string $customerEmail,
        public string $customerPhone,
        public string $district,
        public string $area,
        public string $addressLine1,
        public ?string $addressLine2,
        public ?string $postcode,
        public PaymentMethod $paymentMethod,
        public ?string $couponCode,
        public ?string $customerNote,
        public ?int $customerId,
        public string $ipAddress,
        public ?string $userAgent,
        public string $shippingMethod = 'home_delivery',
        public bool $useWallet = false,
        public string $preOrderPaymentOption = 'full',
        public array $manualPayment = [],
    ) {
    }

    public function fingerprint(): string
    {
        $items = array_map(
            static fn (CheckoutItemData $item): array => [
                'type' => $item->type->value,
                'product_id' => $item->productId,
                'offer_id' => $item->offerId,
                'quantity' => $item->quantity,
            ],
            $this->items,
        );

        usort($items, static fn (array $left, array $right): int => [
            $left['type'],
            $left['product_id'] ?? 0,
            $left['offer_id'] ?? 0,
        ] <=> [
            $right['type'],
            $right['product_id'] ?? 0,
            $right['offer_id'] ?? 0,
        ]);

        return hash('sha256', json_encode([
            'items' => $items,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'customer_phone' => $this->customerPhone,
            'district' => $this->district,
            'area' => $this->area,
            'address_line_1' => $this->addressLine1,
            'address_line_2' => $this->addressLine2,
            'postcode' => $this->postcode,
            'shipping_method' => $this->shippingMethod,
            'payment_method' => $this->paymentMethod->value,
            'pre_order_payment_option' => $this->preOrderPaymentOption,
            'manual_payment' => [
                'sender_number' => $this->manualPayment['sender_number'] ?? null,
                'transaction_id' => $this->manualPayment['transaction_id'] ?? null,
                'sender_name' => $this->manualPayment['sender_name'] ?? null,
                'bank_id' => $this->manualPayment['bank_id'] ?? null,
                'transfer_type' => $this->manualPayment['transfer_type'] ?? null,
            ],
            'coupon_code' => $this->couponCode,
            'customer_note' => $this->customerNote,
            'use_wallet' => $this->useWallet,
        ], JSON_THROW_ON_ERROR));
    }

    /** @param array<string,mixed> $data */
    public static function forQuote(array $data, ?int $customerId, string $ipAddress, ?string $userAgent): self
    {
        $shippingMethod = (string) ($data['shipping']['method'] ?? 'home_delivery');
        $preOrderPaymentOption = (string) ($data['pre_order_payment_option'] ?? 'full');
        if ($shippingMethod === 'courier_sundarban' || ! in_array($preOrderPaymentOption, ['advance', 'full'], true)) {
            $preOrderPaymentOption = 'full';
        }

        return new self(
            idempotencyKey: (string) ($data['idempotency_key'] ?? 'quote-'.bin2hex(random_bytes(16))),
            items: self::itemsFrom($data),
            customerName: (string) ($data['customer']['name'] ?? 'Quote Customer'),
            customerEmail: ! empty($data['customer']['email']) ? (string) $data['customer']['email'] : null,
            customerPhone: (string) ($data['customer']['phone'] ?? ''),
            district: (string) ($data['shipping']['district'] ?? 'Dhaka'),
            area: (string) ($data['shipping']['area'] ?? ''),
            addressLine1: (string) ($data['shipping']['address_line_1'] ?? ''),
            addressLine2: null,
            postcode: null,
            paymentMethod: PaymentMethod::from((string) ($data['payment_method'] ?? PaymentMethod::CashOnDelivery->value)),
            couponCode: isset($data['coupon_code']) ? strtoupper((string) $data['coupon_code']) : null,
            customerNote: null,
            customerId: $customerId,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
            shippingMethod: $shippingMethod,
            useWallet: (bool) ($data['use_wallet'] ?? false),
            preOrderPaymentOption: $preOrderPaymentOption,
        );
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data, ?int $customerId, string $ipAddress, ?string $userAgent): self
    {
        $shippingMethod = (string) ($data['shipping']['method'] ?? 'home_delivery');
        $preOrderPaymentOption = (string) ($data['pre_order_payment_option'] ?? 'full');
        if ($shippingMethod === 'courier_sundarban' || ! in_array($preOrderPaymentOption, ['advance', 'full'], true)) {
            $preOrderPaymentOption = 'full';
        }

        return new self(
            idempotencyKey: (string) $data['idempotency_key'],
            items: self::itemsFrom($data),
            customerName: (string) $data['customer']['name'],
            customerEmail: $data['customer']['email'] ?? null,
            customerPhone: (string) $data['customer']['phone'],
            district: (string) $data['shipping']['district'],
            area: (string) $data['shipping']['area'],
            addressLine1: (string) $data['shipping']['address_line_1'],
            addressLine2: $data['shipping']['address_line_2'] ?? null,
            postcode: $data['shipping']['postcode'] ?? null,
            paymentMethod: PaymentMethod::from((string) $data['payment_method']),
            couponCode: isset($data['coupon_code']) ? strtoupper((string) $data['coupon_code']) : null,
            customerNote: $data['customer_note'] ?? null,
            customerId: $customerId,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
            shippingMethod: $shippingMethod,
            useWallet: (bool) ($data['use_wallet'] ?? false),
            preOrderPaymentOption: $preOrderPaymentOption,
            manualPayment: is_array($data['manual_payment'] ?? null) ? $data['manual_payment'] : [],
        );
    }

    /** @param array<string,mixed> $data @return list<CheckoutItemData> */
    private static function itemsFrom(array $data): array
    {
        return array_values(array_map(
            static fn (array $item): CheckoutItemData => CheckoutItemData::fromArray($item),
            (array) ($data['items'] ?? []),
        ));
    }
}
