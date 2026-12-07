<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\DTO\CheckoutData;
use App\Enums\FulfillmentStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OfferKind;
use App\Enums\OrderLineType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PreOrderFulfillmentStatus;
use App\Exceptions\CheckoutException;
use App\Exceptions\OfferUnavailableException;
use App\Jobs\SendOrderPlacedNotification;
use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Repositories\Order\OrderRepositoryInterface;
use App\Services\Coupon\CouponService;
use App\Services\Offer\OfferRedemptionService;
use App\Services\Payment\PaymentGatewayService;
use App\Services\PreOrder\PreOrderService;
use App\Services\Wallet\WalletService;
use App\Support\Money;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class CheckoutService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly OrderPricingService $pricing,
        private readonly OrderNumberGenerator $numberGenerator,
        private readonly PreOrderService $preOrders,
        private readonly OfferRedemptionService $redemptions,
        private readonly WalletService $walletService,
        private readonly CouponService $couponService,
    ) {
    }

    /** @return array<string,mixed> */
    public function quote(CheckoutData $data): array
    {
        $walletBalanceMinor = 0;
        if ($data->customerId && $data->useWallet && $this->walletService->isEnabled() && $this->walletService->isCheckoutPaymentEnabled()) {
            $customer = Customer::find($data->customerId);
            if ($customer) {
                $walletBalanceMinor = Money::toMinor((float) ($customer->wallet_balance ?? 0));
            }
        }

        [$products, $productQuantities, $comboOffers, $comboQuantities] = $this->loadLines($data, false);
        $quote = $this->pricing->calculate(
            $products,
            $productQuantities,
            $comboOffers,
            $comboQuantities,
            $data->district,
            $data->couponCode,
            $data->paymentMethod,
            $data->shippingMethod,
            trim($data->area . ' ' . $data->addressLine1),
            $walletBalanceMinor,
            $data->useWallet,
            $data->customerId,
            $data->customerEmail,
            $data->customerPhone,
            $data->preOrderPaymentOption,
        );

        return $this->formatQuote($quote);
    }

    public function placeOrder(CheckoutData $data): Order
    {
        $fingerprint = $data->fingerprint();

        if ($existing = $this->orders->findByIdempotencyKey($data->idempotencyKey)) {
            $this->assertFingerprintMatches($existing, $fingerprint);
            return $existing->load(['items', 'statusHistories', 'payments']);
        }

        $created = false;

        try {
            $order = DB::transaction(function () use ($data, $fingerprint, &$created): Order {
                $created = false;

                if ($existing = $this->orders->findByIdempotencyKey($data->idempotencyKey)) {
                    $this->assertFingerprintMatches($existing, $fingerprint);
                    return $existing;
                }

                $walletBalanceMinor = 0;
                $customer = null;
                if ($data->customerId && $data->useWallet && $this->walletService->isEnabled() && $this->walletService->isCheckoutPaymentEnabled()) {
                    $customer = Customer::find($data->customerId);
                    if ($customer) {
                        $walletBalanceMinor = Money::toMinor((float) ($customer->wallet_balance ?? 0));
                    }
                }

                [$products, $productQuantities, $comboOffers, $comboQuantities] = $this->loadLines($data, true);
                $quote = $this->pricing->calculate(
                    $products,
                    $productQuantities,
                    $comboOffers,
                    $comboQuantities,
                    $data->district,
                    $data->couponCode,
                    $data->paymentMethod,
                    $data->shippingMethod,
                    trim($data->area . ' ' . $data->addressLine1),
                    $walletBalanceMinor,
                    $data->useWallet,
                    $data->customerId,
                    $data->customerEmail,
                    $data->customerPhone,
                    $data->preOrderPaymentOption,
                );

                if ($quote['requires_online_payment']) {
                    throw new CheckoutException(
                        'This pre-order requires an advance payment before the order can be confirmed.',
                        ['payment_method' => ['প্রি-অর্ডার বা সুন্দরবন কুরিয়ারের জন্য অনলাইন/ম্যানুয়াল পেমেন্ট (বিকাশ অথবা ব্যাংক ট্রান্সফার) নির্বাচন করুন।']],
                    );
                }

                $publicId = (string) Str::ulid();
                $isFullyPaidByWallet = (bool) ($quote['is_fully_paid_by_wallet'] ?? false);
                $walletDeductionMinor = (int) ($quote['wallet_deduction'] ?? 0);
                $walletDeductionBdt = Money::fromMinor($walletDeductionMinor);
                $amountDueNowMinor = (int) ($quote['amount_due_now'] ?? 0);

                $effectivePaymentMethod = $isFullyPaidByWallet
                    ? PaymentMethod::Wallet
                    : ($amountDueNowMinor === 0 && (int) ($quote['balance_due'] ?? 0) > 0
                        ? PaymentMethod::CashOnDelivery
                        : $data->paymentMethod);

                $paymentStatus = $isFullyPaidByWallet
                    ? PaymentStatus::Paid
                    : ($effectivePaymentMethod === PaymentMethod::CashOnDelivery ? PaymentStatus::Unpaid : PaymentStatus::Pending);

                $orderPaymentMethod = $effectivePaymentMethod;

                $order = $this->orders->create([
                    'public_id' => $publicId,
                    'order_number' => $this->numberGenerator->generate($publicId),
                    'idempotency_key' => $data->idempotencyKey,
                    'request_fingerprint' => $fingerprint,
                    'access_token' => hash('sha256', Str::random(80)),
                    'customer_id' => $data->customerId,
                    'status' => OrderStatus::Pending,
                    'payment_status' => $paymentStatus,
                    'fulfillment_status' => FulfillmentStatus::Unfulfilled,
                    'preorder_fulfillment_status' => $quote['contains_preorder']
                        ? PreOrderFulfillmentStatus::Pending->value
                        : null,
                    'source' => 'web',
                    'order_kind' => $quote['order_kind'],
                    'contains_combo' => $quote['contains_combo'],
                    'contains_preorder' => $quote['contains_preorder'],
                    'currency' => config('orders.currency', 'BDT'),
                    'subtotal' => Money::fromMinor($quote['subtotal']),
                    'discount_total' => Money::fromMinor($quote['discount']),
                    'shipping_total' => Money::fromMinor($quote['shipping']),
                    'tax_total' => Money::fromMinor($quote['tax']),
                    'grand_total' => Money::fromMinor($quote['grand_total']),
                    'amount_due_now' => Money::fromMinor($quote['amount_due_now']),
                    'balance_due' => Money::fromMinor($quote['balance_due']),
                    'wallet_deduction' => $walletDeductionBdt,
                    'item_count' => $quote['item_count'],
                    'customer_name' => $data->customerName,
                    'customer_email' => $data->customerEmail,
                    'customer_phone' => $data->customerPhone,
                    'shipping_address_line_1' => $data->addressLine1,
                    'shipping_address_line_2' => $data->addressLine2,
                    'shipping_area' => $data->area,
                    'shipping_district' => $data->district,
                    'shipping_postcode' => $data->postcode,
                    'shipping_country' => 'BD',
                    'shipping_method' => Str::limit((string) ($quote['shipping_rate_name'] ?: 'standard'), 190, ''),
                    'payment_method' => $orderPaymentMethod,
                    'coupon_code' => $quote['coupon_code'],
                    'customer_note' => $data->customerNote,
                    'ip_address' => $data->ipAddress,
                    'user_agent' => Str::limit((string) $data->userAgent, 500, ''),
                    'metadata' => [
                        'pricing' => [
                            'offer_discount' => Money::fromMinor($quote['offer_discount']),
                            'coupon_discount' => Money::fromMinor($quote['coupon_discount']),
                            'regular_shipping' => Money::fromMinor($quote['regular_shipping']),
                            'preorder_shipping' => Money::fromMinor($quote['preorder_shipping']),
                            'wallet_deduction' => $walletDeductionBdt,
                            'shipping_rate_id' => $quote['shipping_rate_id'],
                            'pre_order_payment_option' => $quote['effective_pre_order_payment_option'] ?? 'full',
                        ],
                    ],
                    'placed_at' => now(),
                ]);
                $created = true;

                if ($walletDeductionMinor > 0 && $customer) {
                    $this->walletService->debit(
                        $customer,
                        (float) $walletDeductionBdt,
                        'order_payment',
                        "অর্ডার #{$order->order_number}-এ ওয়ালেট থেকে পরিশোধ",
                        $order->order_number
                    );

                    $order->payments()->create([
                        'provider' => 'wallet',
                        'method' => 'wallet',
                        'status' => PaymentStatus::Paid,
                        'currency' => config('orders.currency', 'BDT'),
                        'amount' => $walletDeductionBdt,
                        'provider_payload' => [
                            'note' => 'Paid from Customer Wallet Balance',
                        ],
                    ]);
                }

                if (! $isFullyPaidByWallet) {
                    $paymentAmount = $effectivePaymentMethod === PaymentMethod::CashOnDelivery
                        ? $quote['balance_due']
                        : $quote['amount_due_now'];

                    $paymentPayload = [
                        'amount_due_now' => Money::fromMinor($quote['amount_due_now']),
                        'balance_due' => Money::fromMinor($quote['balance_due']),
                        'pre_order_payment_option' => $quote['effective_pre_order_payment_option'] ?? 'full',
                    ];
                    $providerTransactionId = null;
                    $providerReference = null;

                    if ($effectivePaymentMethod->isManual()) {
                        $manual = $data->manualPayment;
                        $trxId = trim((string) ($manual['transaction_id'] ?? ''));

                        if ($trxId !== '') {
                            $duplicate = OrderPayment::query()
                                ->where('provider', $effectivePaymentMethod->value)
                                ->where('provider_transaction_id', $trxId)
                                ->whereNotIn('status', [
                                    PaymentStatus::Failed->value,
                                    PaymentStatus::Cancelled->value,
                                ])
                                ->lockForUpdate()
                                ->exists();

                            if ($duplicate) {
                                throw new CheckoutException(
                                    'Duplicate manual transaction ID submitted.',
                                    ['manual_payment.transaction_id' => ['এই Transaction ID (TrxID) ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।']]
                                );
                            }

                            $providerTransactionId = Str::limit($trxId, 120, '');
                        }

                        if ($effectivePaymentMethod === PaymentMethod::BkashPersonal) {
                            $gatewayService = app(PaymentGatewayService::class);
                            $senderNumber = trim((string) ($manual['sender_number'] ?? ''));
                            $providerReference = $senderNumber !== '' ? Str::limit($senderNumber, 120, '') : null;
                            $paymentPayload = array_merge($paymentPayload, [
                                'sender_number' => $senderNumber,
                                'submitted_trx_id' => $trxId !== '' ? $trxId : null,
                                'store_bkash_number' => $gatewayService->bkashPersonalNumber(),
                                'store_bkash_type' => $gatewayService->bkashPersonalAccountType(),
                                'proof' => $manual['proof'] ?? null,
                            ]);
                        } elseif ($effectivePaymentMethod === PaymentMethod::BankTransfer) {
                            $gatewayService = app(PaymentGatewayService::class);
                            $bankAccount = $gatewayService->findBankAccount((string) ($manual['bank_id'] ?? ''));
                            $senderName = trim((string) ($manual['sender_name'] ?? ''));
                            $providerReference = $senderName !== '' ? Str::limit($senderName, 120, '') : null;
                            $paymentPayload = array_merge($paymentPayload, [
                                'sender_name' => $senderName,
                                'transfer_type' => (string) ($manual['transfer_type'] ?? ''),
                                'bank_id' => (string) ($manual['bank_id'] ?? ''),
                                'bank_name' => $bankAccount['bank_name'] ?? null,
                                'branch_name' => $bankAccount['branch_name'] ?? null,
                                'account_title' => $bankAccount['account_title'] ?? null,
                                'account_number' => $bankAccount['account_number'] ?? null,
                                'submitted_trx_id' => $trxId !== '' ? $trxId : null,
                                'proof' => $manual['proof'] ?? null,
                            ]);
                        }
                    }

                    $order->payments()->create([
                        'provider' => $effectivePaymentMethod->value,
                        'method' => $effectivePaymentMethod->value,
                        'status' => $paymentStatus,
                        'currency' => config('orders.currency', 'BDT'),
                        'amount' => Money::fromMinor($paymentAmount),
                        'provider_transaction_id' => $providerTransactionId,
                        'provider_reference' => $providerReference,
                        'provider_payload' => $paymentPayload,
                    ]);
                }

                foreach ($productQuantities as $productId => $quantity) {
                    /** @var Product $product */
                    $product = $products->get($productId);
                    $line = $quote['lines']['product:'.$productId];
                    $isPreOrder = $line['kind'] === OrderLineType::PreOrder->value;
                    $configuration = null;

                    if ($isPreOrder) {
                        $configuration = $this->preOrders->reserve(
                            $product,
                            $quantity,
                            $data->customerId,
                            $data->customerEmail,
                            $data->customerPhone,
                        );
                    }

                    $orderItem = $order->items()->create([
                        'product_id' => $product->id,
                        'product_public_id' => $product->public_id,
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'product_type' => $product->type->value ?? (string) $product->type,
                        'line_type' => $line['kind'],
                        'offer_id' => $line['offer_id'],
                        'pre_order_configuration_id' => $configuration?->id,
                        'unit_price' => Money::fromMinor($line['unit_price']),
                        'compare_at_price' => $product->compare_at_price,
                        'cost_price' => $product->cost_price,
                        'quantity' => $quantity,
                        'discount_total' => Money::fromMinor($line['discount_total']),
                        'tax_total' => Money::fromMinor($line['tax_total']),
                        'line_total' => Money::fromMinor($line['line_total']),
                        'required_payment_amount' => Money::fromMinor($line['required_payment_amount']),
                        'balance_due' => Money::fromMinor($line['balance_due']),
                        'fulfillment_not_before' => $configuration?->expected_release_at,
                        'track_inventory' => $isPreOrder ? false : $product->track_inventory,
                        'allow_backorder' => $isPreOrder ? false : $product->allow_backorder,
                        'weight_grams' => $product->weight_grams,
                        'product_snapshot' => [
                            'slug' => $product->slug,
                            'currency' => $product->currency,
                            'status' => $product->status->value ?? (string) $product->status,
                            'version' => $product->version,
                            'pre_order' => $isPreOrder ? [
                                'status' => $configuration?->status->value,
                                'expected_release_at' => $configuration?->expected_release_at?->toIso8601String(),
                                'payment_rule' => $configuration?->payment_rule->value,
                                'required_delivery_charge' => $configuration?->required_delivery_charge,
                            ] : null,
                        ],
                    ]);

                    if (! $isPreOrder) {
                        $this->decrementInventory($product, $quantity, $order, $orderItem->id, [
                            'line_type' => OrderLineType::Regular->value,
                        ]);
                    }

                    app(\App\Services\Product\BestsellerService::class)->recordOrderSales($product->id, $quantity);
                }

                foreach ($comboQuantities as $offerId => $sets) {
                    /** @var Offer $offer */
                    $offer = $comboOffers->get($offerId);
                    $line = $quote['lines']['combo:'.$offerId];
                    $componentSnapshot = [];

                    foreach ($offer->comboItems as $comboItem) {
                        $component = $comboItem->product;
                        $componentSnapshot[] = [
                            'product_id' => $component->id,
                            'public_id' => $component->public_id,
                            'sku' => $component->sku,
                            'name' => $component->name,
                            'quantity_per_set' => $comboItem->quantity,
                            'total_quantity' => $comboItem->quantity * $sets,
                        ];
                    }

                    $orderItem = $order->items()->create([
                        'product_id' => null,
                        'product_public_id' => null,
                        'sku' => 'COMBO-'.$offer->id,
                        'name' => $offer->name,
                        'product_type' => 'combo',
                        'line_type' => OrderLineType::Combo->value,
                        'offer_id' => $offer->id,
                        'pre_order_configuration_id' => null,
                        'unit_price' => Money::fromMinor($line['unit_price']),
                        'compare_at_price' => null,
                        'cost_price' => null,
                        'quantity' => $sets,
                        'discount_total' => Money::fromMinor($line['discount_total']),
                        'tax_total' => Money::fromMinor($line['tax_total']),
                        'line_total' => Money::fromMinor($line['line_total']),
                        'required_payment_amount' => '0.00',
                        'balance_due' => '0.00',
                        'fulfillment_not_before' => null,
                        'track_inventory' => true,
                        'allow_backorder' => false,
                        'weight_grams' => null,
                        'product_snapshot' => [
                            'offer_public_id' => $offer->public_id,
                            'offer_slug' => $offer->slug,
                            'currency' => $offer->currency,
                            'components' => $componentSnapshot,
                        ],
                    ]);

                    foreach ($offer->comboItems as $comboItem) {
                        /** @var Product $component */
                        $component = $comboItem->product;
                        $componentQuantity = $comboItem->quantity * $sets;
                        $this->decrementInventory($component, $componentQuantity, $order, $orderItem->id, [
                            'line_type' => OrderLineType::Combo->value,
                            'offer_id' => $offer->id,
                            'quantity_per_set' => $comboItem->quantity,
                            'sets' => $sets,
                        ]);

                        app(\App\Services\Product\BestsellerService::class)->recordOrderSales($component->id, $componentQuantity);
                    }
                }

                foreach ($quote['applied_offers'] as $offerId => $discountMinor) {
                    if ($discountMinor < 1) {
                        continue;
                    }

                    $this->redemptions->redeem(
                        offerId: (int) $offerId,
                        orderId: (int) $order->id,
                        customerId: $data->customerId,
                        discountMinor: (int) $discountMinor,
                        currency: (string) config('orders.currency', 'BDT'),
                        metadata: ['source' => 'checkout'],
                    );
                }

                if (! empty($quote['coupon_code'])) {
                    $coupon = $this->couponService->findByCode($quote['coupon_code']);
                    if ($coupon) {
                        $this->couponService->recordUsage(
                            coupon: $coupon,
                            order: $order,
                            discountAmount: (float) Money::fromMinor($quote['coupon_discount'] ?? 0),
                            customer: $customer,
                            email: $data->customerEmail,
                            phone: $data->customerPhone,
                        );
                    }
                }

                $historyNote = $quote['contains_preorder']
                    ? 'Order placed from storefront checkout. Pre-order allocation reserved.'
                    : 'Order placed from storefront checkout.';

                if ($orderPaymentMethod->isManual()) {
                    $historyNote .= ' Pending manual payment verification.';
                } elseif ($orderPaymentMethod === PaymentMethod::BkashMerchant) {
                    $historyNote .= ' Awaiting online bKash gateway confirmation.';
                }

                OrderStatusHistory::query()->create([
                    'order_id' => $order->id,
                    'from_status' => null,
                    'to_status' => OrderStatus::Pending,
                    'note' => $historyNote,
                    'is_customer_visible' => true,
                    'metadata' => [
                        'source' => 'web',
                        'order_kind' => $quote['order_kind'],
                        'payment_method' => $orderPaymentMethod->value,
                        'amount_due_now' => Money::fromMinor($quote['amount_due_now']),
                        'balance_due' => Money::fromMinor($quote['balance_due']),
                    ],
                ]);

                return $order;
            }, (int) config('orders.checkout.transaction_attempts', 5));
        } catch (UniqueConstraintViolationException $exception) {
            $created = false;
            $order = $this->orders->findByIdempotencyKey($data->idempotencyKey);

            if (! $order) {
                $trxId = trim((string) ($data->manualPayment['transaction_id'] ?? ''));
                if ($trxId !== '' && $data->paymentMethod->isManual()) {
                    throw new CheckoutException(
                        'Duplicate manual transaction ID submitted.',
                        ['manual_payment.transaction_id' => ['এই Transaction ID (TrxID) ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।']]
                    );
                }

                throw $exception;
            }

            $this->assertFingerprintMatches($order, $fingerprint);
        } catch (OfferUnavailableException $exception) {
            throw new CheckoutException(
                $exception->getMessage(),
                ['items' => ['An applied offer changed while checkout was being finalized. Refresh the cart and try again.']],
            );
        }

        if ($created && $order->payment_method !== PaymentMethod::BkashMerchant) {
            SendOrderPlacedNotification::dispatch($order->id)->onQueue('orders')->afterCommit();
        }

        return $order->load(['items', 'statusHistories', 'payments']);
    }

    private function assertFingerprintMatches(Order $order, string $fingerprint): void
    {
        if (! hash_equals($order->request_fingerprint, $fingerprint)) {
            throw new CheckoutException('This idempotency key was already used for a different checkout.', [
                'idempotency_key' => ['Generate a new idempotency key and submit the checkout again.'],
            ]);
        }
    }

    /**
     * @return array{0:Collection<int,Product>,1:array<int,int>,2:Collection<int,Offer>,3:array<int,int>}
     */
    private function loadLines(CheckoutData $data, bool $lock): array
    {
        $productQuantities = [];
        $comboQuantities = [];

        foreach ($data->items as $item) {
            if ($item->type === OrderLineType::Combo) {
                if ($item->offerId === null) {
                    throw new CheckoutException('A combo line is missing its offer.', ['items' => ['Invalid combo line.']]);
                }
                $comboQuantities[$item->offerId] = ($comboQuantities[$item->offerId] ?? 0) + $item->quantity;
                continue;
            }

            if ($item->productId === null) {
                throw new CheckoutException('A product line is missing its product.', ['items' => ['Invalid product line.']]);
            }
            $productQuantities[$item->productId] = ($productQuantities[$item->productId] ?? 0) + $item->quantity;
        }

        ksort($productQuantities);
        ksort($comboQuantities);

        $comboOffers = collect();
        $comboProductIds = [];

        if ($comboQuantities !== []) {
            $offerQuery = Offer::query()
                ->activeAt()
                ->where('kind', OfferKind::Combo->value)
                ->whereIn('id', array_keys($comboQuantities))
                ->with(['comboItems']);

            if ($lock) {
                $offerQuery->lockForUpdate();
            }

            $comboOffers = $offerQuery->get()->keyBy('id');

            if ($comboOffers->count() !== count($comboQuantities)) {
                throw new CheckoutException('One or more combo offers are unavailable.', [
                    'items' => ['A combo offer expired or changed. Refresh your cart and try again.'],
                ]);
            }

            $comboProductIds = $comboOffers
                ->flatMap(fn (Offer $offer) => $offer->comboItems->pluck('product_id'))
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->values()
                ->all();
        }

        $allProductIds = collect(array_keys($productQuantities))
            ->merge($comboProductIds)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $productQuery = Product::query()
            ->published()
            ->whereIn('id', $allProductIds)
            ->with(['preOrderConfiguration', 'categories:id'])
            ->orderBy('id');

        if ($lock) {
            $productQuery->lockForUpdate();
        }

        /** @var Collection<int,Product> $products */
        $products = $productQuery->get()->keyBy('id');

        if ($products->count() !== count($allProductIds)) {
            throw new CheckoutException('One or more products are unavailable.', [
                'items' => ['One or more selected products are unavailable. Refresh your cart and try again.'],
            ]);
        }

        $orderCurrency = (string) config('orders.currency', 'BDT');

        foreach ($productQuantities as $productId => $quantity) {
            /** @var Product $product */
            $product = $products->get($productId);
            $this->assertCurrencyAndPrice($product, $orderCurrency);

            if ($this->preOrders->isPreOrder($product)) {
                $this->preOrders->assertPurchasable(
                    $product,
                    $quantity,
                    $data->customerId,
                    $data->customerEmail,
                    $data->customerPhone,
                );
                continue;
            }

            $this->assertStock($product, $quantity);
        }

        foreach ($comboOffers as $offer) {
            $hasPreOrder = false;
            $hasRegular = false;

            foreach ($offer->comboItems as $comboItem) {
                /** @var Product $product */
                $product = $products->get((int) $comboItem->product_id);
                $this->assertCurrencyAndPrice($product, $orderCurrency);

                if ($this->preOrders->isPreOrder($product)) {
                    $hasPreOrder = true;
                    $this->preOrders->assertPurchasable(
                        $product,
                        $comboItem->quantity * ($comboQuantities[$offer->id] ?? 1),
                        $data->customerId,
                        $data->customerEmail,
                        $data->customerPhone,
                    );
                } else {
                    $hasRegular = true;
                    $this->assertStock($product, $comboItem->quantity * ($comboQuantities[$offer->id] ?? 1));
                }

                $comboItem->setRelation('product', $product);
            }

            if ($hasPreOrder && $hasRegular) {
                throw new CheckoutException('Pre-order products cannot be mixed with regular products inside a combo.', [
                    'items' => ["{$offer->name} কম্বোতে প্রি-অর্ডার ও সাধারণ বই একসাথে মেশানো হয়েছে।"],
                ]);
            }
        }

        // Validate each full combo after attaching the locked product models.
        foreach ($comboQuantities as $offerId => $sets) {
            $offer = $comboOffers->get($offerId);
            if ($this->pricingComboUnavailable($offer, $sets)) {
                throw new CheckoutException("{$offer->name} combo is unavailable.", [
                    'items' => ["{$offer->name} does not have enough stock or is no longer eligible."],
                ]);
            }
        }

        return [$products, $productQuantities, $comboOffers, $comboQuantities];
    }

    private function pricingComboUnavailable(Offer $offer, int $sets): bool
    {
        // The pricing service performs the authoritative combo quote. This method
        // performs a cheap locked-stock guard before the full quote runs.
        if ($sets < max(1, (int) $offer->minimum_quantity)) {
            return true;
        }

        foreach ($offer->comboItems as $comboItem) {
            /** @var Product|null $product */
            $product = $comboItem->product;
            if ($product === null) {
                return true;
            }
            $required = (int) $comboItem->quantity * $sets;
            if ($product->track_inventory && ! $product->allow_backorder && $product->stock_quantity < $required) {
                return true;
            }
        }

        return false;
    }

    private function assertCurrencyAndPrice(Product $product, string $orderCurrency): void
    {
        if ($product->currency !== $orderCurrency) {
            throw new CheckoutException('Mixed or unsupported product currency.', [
                'items' => ["{$product->name} is priced in {$product->currency}, not {$orderCurrency}."],
            ]);
        }

        if (Money::toMinor($product->price) < 0) {
            throw new CheckoutException('A product has an invalid price.', [
                'items' => ["{$product->name} has an invalid price."],
            ]);
        }
    }

    private function assertStock(Product $product, int $quantity): void
    {
        if ($product->track_inventory && ! $product->allow_backorder && $product->stock_quantity < $quantity) {
            throw new CheckoutException("{$product->name} does not have enough stock.", [
                'items' => ["Only {$product->stock_quantity} unit(s) of {$product->name} are available."],
            ]);
        }
    }

    /** @param array<string,mixed> $metadata */
    private function decrementInventory(Product $product, int $quantity, Order $order, int $orderItemId, array $metadata): void
    {
        if (! $product->track_inventory) {
            return;
        }

        $before = (int) $product->stock_quantity;
        $after = $before - $quantity;

        if (! $product->allow_backorder && $after < 0) {
            throw new CheckoutException("{$product->name} does not have enough stock.", [
                'items' => ['Requested quantity exceeds available stock.'],
            ]);
        }

        $product->forceFill([
            'stock_quantity' => $after,
            'version' => $product->version + 1,
        ])->save();

        InventoryMovement::query()->create([
            'product_id' => $product->id,
            'order_id' => $order->id,
            'order_item_id' => $orderItemId,
            'type' => InventoryMovementType::OrderPlaced,
            'quantity_delta' => -$quantity,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reference' => $order->order_number,
            'metadata' => $metadata,
        ]);
    }

    /** @param array<string,mixed> $quote @return array<string,mixed> */
    private function formatQuote(array $quote): array
    {
        $toInt = static fn (int $minor): string => (string) (int) round((float) Money::fromMinor($minor));

        return [
            'currency' => config('orders.currency', 'BDT'),
            'subtotal' => $toInt($quote['subtotal']),
            'discount_total' => $toInt($quote['discount']),
            'offer_discount_total' => $toInt($quote['offer_discount']),
            'coupon_discount_total' => $toInt($quote['coupon_discount']),
            'shipping_total' => $toInt($quote['shipping']),
            'regular_shipping_total' => $toInt($quote['regular_shipping']),
            'preorder_shipping_total' => $toInt($quote['preorder_shipping']),
            'tax_total' => $toInt($quote['tax']),
            'grand_total' => $toInt($quote['grand_total']),
            'wallet_deduction' => $toInt($quote['wallet_deduction'] ?? 0),
            'is_fully_paid_by_wallet' => (bool) ($quote['is_fully_paid_by_wallet'] ?? false),
            'amount_due_now' => $toInt($quote['amount_due_now']),
            'balance_due' => $toInt($quote['balance_due']),
            'item_count' => $quote['item_count'],
            'coupon_code' => $quote['coupon_code'],
            'contains_preorder' => $quote['contains_preorder'],
            'contains_combo' => $quote['contains_combo'],
            'order_kind' => $quote['order_kind'],
            'requires_online_payment' => $quote['requires_online_payment'],
            'pre_order_payment_option' => $quote['effective_pre_order_payment_option'] ?? 'full',
            'coupon_excluded_preorder' => $quote['coupon_excluded_preorder'],
            'coupon_excluded_combo' => $quote['coupon_excluded_combo'],
        ];
    }
}
