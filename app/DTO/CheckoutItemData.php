<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\OrderLineType;

final readonly class CheckoutItemData
{
    public function __construct(
        public OrderLineType $type,
        public ?int $productId,
        public ?int $offerId,
        public int $quantity,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $type = OrderLineType::from((string) ($data['type'] ?? OrderLineType::Regular->value));

        return new self(
            type: $type,
            productId: isset($data['product_id']) && $data['product_id'] !== ''
                ? (int) $data['product_id']
                : null,
            offerId: isset($data['offer_id']) && $data['offer_id'] !== ''
                ? (int) $data['offer_id']
                : null,
            quantity: (int) $data['quantity'],
        );
    }
}
