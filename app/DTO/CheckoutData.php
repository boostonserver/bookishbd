<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\PaymentMethod;

final readonly class CheckoutData
{
    /** @param list<CheckoutItemData> $items */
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
            'payment_method' => $this->paymentMethod->value,
            'coupon_code' => $this->couponCode,
            'customer_note' => $this->customerNote,
            'use_wallet' => $this->useWallet,
        ], JSON_THROW_ON_ERROR));
    }

    /** @param array<string,mixed> $data */
    public static function forQuote(array $data, ?int $customerId, string $ipAddress, ?string $userAgent): self
    {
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
            shippingMethod: (string) ($data['shipping']['method'] ?? 'home_delivery'),
            useWallet: (bool) ($data['use_wallet'] ?? false),
        );
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data, ?int $customerId, string $ipAddress, ?string $userAgent): self
    {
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
            shippingMethod: (string) ($data['shipping']['method'] ?? 'home_delivery'),
            useWallet: (bool) ($data['use_wallet'] ?? false),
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
