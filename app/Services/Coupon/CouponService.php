<?php

declare(strict_types=1);

namespace App\Services\Coupon;

use App\Enums\CouponType;
use App\Exceptions\CheckoutException;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CouponService
{
    public function findByCode(string $code): ?Coupon
    {
        $normalized = strtoupper(trim($code));

        if ($normalized === '') {
            return null;
        }

        return Coupon::query()
            ->where('code', $normalized)
            ->first();
    }

    /**
     * Validate coupon eligibility for checkout cart context and calculate discount.
     *
     * @param array{
     *     subtotal_minor: int,
     *     regular_subtotal_minor: int,
     *     combo_subtotal_minor: int,
     *     preorder_subtotal_minor: int,
     *     shipping_minor: int,
     *     customer_id: ?int,
     *     email: ?string,
     *     phone: ?string,
     *     product_ids: array<int>,
     *     category_ids: array<int>,
     *     sale_product_ids: array<int>,
     * } $context
     * @return array{
     *     coupon: Coupon,
     *     discount_minor: int,
     *     eligible_subtotal_minor: int,
     *     code: string,
     * }
     */
    public function validateAndCalculate(string $code, array $context): array
    {
        $coupon = $this->findByCode($code);

        if (! $coupon || ! $coupon->is_active) {
            throw new CheckoutException('Invalid or inactive coupon code.', [
                'coupon_code' => ['কুপন কোডটি সঠিক নয় অথবা বর্তমানে নিষ্ক্রিয় রয়েছে।'],
            ]);
        }

        if (! $coupon->hasStarted()) {
            throw new CheckoutException('This coupon campaign has not started yet.', [
                'coupon_code' => ['এই কুপনটির মেয়াদ এখনো শুরু হয়নি।'],
            ]);
        }

        if ($coupon->isExpired()) {
            throw new CheckoutException('This coupon has expired.', [
                'coupon_code' => ['দুঃখিত, এই কুপনটির মেয়াদ শেষ হয়ে গেছে।'],
            ]);
        }

        if ($coupon->hasReachedTotalLimit()) {
            throw new CheckoutException('This coupon has reached its total usage limit.', [
                'coupon_code' => ['এই কুপনটির সর্বোচ্চ ব্যবহারের সীমা শেষ হয়ে গেছে।'],
            ]);
        }

        $customerId = $context['customer_id'] ?? null;
        $email = $context['email'] ?? null;
        $phone = $context['phone'] ?? null;

        if ($coupon->hasReachedUserLimit($customerId, $email, $phone)) {
            throw new CheckoutException('You have already reached the usage limit for this coupon.', [
                'coupon_code' => ['আপনি ইতিমধ্যে এই কুপনটি ব্যবহারের সর্বোচ্চ সীমায় পৌঁছে গেছেন।'],
            ]);
        }

        // Customer-specific targeting validation
        if ($coupon->target_type === 'customer') {
            $allowedCustomerIds = array_map('intval', (array) ($coupon->target_ids ?? []));
            $allowedEmails = array_map('strtolower', (array) ($coupon->customer_emails ?? []));
            $allowedPhones = (array) ($coupon->customer_phones ?? []);

            $isMatch = false;
            if ($customerId && in_array($customerId, $allowedCustomerIds, true)) {
                $isMatch = true;
            }
            if ($email && in_array(strtolower(trim($email)), $allowedEmails, true)) {
                $isMatch = true;
            }
            if ($phone && in_array(trim($phone), $allowedPhones, true)) {
                $isMatch = true;
            }

            if (! $isMatch) {
                throw new CheckoutException('This coupon is exclusively reserved for specific customers.', [
                    'coupon_code' => ['এই কুপনটি শুধুমাত্র নির্দিষ্ট গ্রাহকদের জন্য প্রযোজ্য।'],
                ]);
            }
        }

        // Product-specific targeting validation
        if ($coupon->target_type === 'product') {
            $allowedProductIds = array_map('intval', (array) ($coupon->target_ids ?? []));
            $cartProductIds = (array) ($context['product_ids'] ?? []);

            if (empty(array_intersect($allowedProductIds, $cartProductIds))) {
                throw new CheckoutException('This coupon only applies to selected products.', [
                    'coupon_code' => ['আপনার কার্টে এই কুপনের জন্য প্রযোজ্য কোনো বই নেই।'],
                ]);
            }
        }

        // Category-specific targeting validation
        if ($coupon->target_type === 'category') {
            $allowedCategoryIds = array_map('intval', (array) ($coupon->target_ids ?? []));
            $cartCategoryIds = (array) ($context['category_ids'] ?? []);

            if (empty(array_intersect($allowedCategoryIds, $cartCategoryIds))) {
                throw new CheckoutException('This coupon only applies to selected categories.', [
                    'coupon_code' => ['আপনার কার্টে এই কুপনের জন্য প্রযোজ্য ক্যাটাগরির কোনো বই নেই।'],
                ]);
            }
        }

        // Calculate eligible subtotal based on dynamic toggles
        if (isset($context['eligible_subtotal_minor'])) {
            $eligibleSubtotalMinor = (int) $context['eligible_subtotal_minor'];
        } else {
            $eligibleSubtotalMinor = 0;

            // Regular items
            $regularSubtotal = (int) ($context['regular_subtotal_minor'] ?? 0);
            if ($coupon->exclude_sale_items) {
                $saleSubtotal = (int) ($context['sale_products_subtotal_minor'] ?? 0);
                $eligibleSubtotalMinor += max(0, $regularSubtotal - $saleSubtotal);
            } else {
                $eligibleSubtotalMinor += $regularSubtotal;
            }

            // Combo items (Dynamic toggle: default OFF, can be enabled)
            if ($coupon->allow_on_combos) {
                $eligibleSubtotalMinor += (int) ($context['combo_subtotal_minor'] ?? 0);
            }

            // Pre-orders (Dynamic toggle: default OFF, can be enabled)
            if ($coupon->allow_on_preorders) {
                $eligibleSubtotalMinor += (int) ($context['preorder_subtotal_minor'] ?? 0);
            }
        }

        // Minimum spend validation
        if ($coupon->min_spend !== null && (float) $coupon->min_spend > 0) {
            $minSpendMinor = Money::toMinor((float) $coupon->min_spend);
            if ($eligibleSubtotalMinor < $minSpendMinor) {
                $minSpendFormatted = number_format((float) $coupon->min_spend, 0);
                throw new CheckoutException("Coupon requires minimum eligible spend of {$coupon->min_spend}.", [
                    'coupon_code' => ["এই কুপনটি ব্যবহারের জন্য কমপক্ষে ৳{$minSpendFormatted} টাকার প্রযোজ্য বই অর্ডার করতে হবে।"],
                ]);
            }
        }

        // Maximum spend validation
        if ($coupon->max_spend !== null && (float) $coupon->max_spend > 0) {
            $maxSpendMinor = Money::toMinor((float) $coupon->max_spend);
            if ($eligibleSubtotalMinor > $maxSpendMinor) {
                $maxSpendFormatted = number_format((float) $coupon->max_spend, 0);
                throw new CheckoutException("Coupon exceeds maximum spend limit of {$coupon->max_spend}.", [
                    'coupon_code' => ["এই কুপনটি সর্বোচ্চ ৳{$maxSpendFormatted} টাকা অর্ডারের জন্য প্রযোজ্য।"],
                ]);
            }
        }

        if ($eligibleSubtotalMinor <= 0 && $coupon->type !== CouponType::FreeShipping) {
            $reasons = [];
            if (! $coupon->allow_on_combos && ($context['combo_subtotal_minor'] ?? 0) > 0) {
                $reasons[] = 'কম্বো পণ্য';
            }
            if (! $coupon->allow_on_preorders && ($context['preorder_subtotal_minor'] ?? 0) > 0) {
                $reasons[] = 'প্রি-অর্ডার পণ্য';
            }
            if ($coupon->exclude_sale_items && ($context['sale_products_subtotal_minor'] ?? 0) > 0) {
                $reasons[] = 'ছাড় চলা অফার পণ্য';
            }

            $reasonText = ! empty($reasons) ? implode(' ও ', $reasons) . ' এই কুপনের অন্তর্ভুক্ত নয়।' : 'কার্টে কুপনের জন্য প্রযোজ্য কোনো বই নেই।';

            throw new CheckoutException('No eligible items in cart for this coupon.', [
                'coupon_code' => [$reasonText],
            ]);
        }

        $shippingMinor = (int) ($context['shipping_minor'] ?? 0);
        $discountMinor = $coupon->calculateDiscount($eligibleSubtotalMinor, $shippingMinor);

        return [
            'coupon' => $coupon,
            'discount_minor' => $discountMinor,
            'eligible_subtotal_minor' => $eligibleSubtotalMinor,
            'code' => $coupon->code,
        ];
    }

    /**
     * Record coupon usage after successful order placement.
     */
    public function recordUsage(
        Coupon $coupon,
        Order $order,
        float $discountAmount,
        ?Customer $customer = null,
        ?string $email = null,
        ?string $phone = null
    ): CouponUsage {
        return DB::transaction(function () use ($coupon, $order, $discountAmount, $customer, $email, $phone): CouponUsage {
            $usage = CouponUsage::create([
                'coupon_id' => $coupon->id,
                'order_id' => $order->id,
                'customer_id' => $customer?->id ?? $order->customer_id,
                'customer_email' => $email ? strtolower(trim($email)) : ($order->customer_email ? strtolower(trim($order->customer_email)) : null),
                'customer_phone' => $phone ? trim($phone) : ($order->customer_phone ? trim($order->customer_phone) : null),
                'discount_amount' => $discountAmount,
                'created_at' => now(),
            ]);

            $coupon->increment('total_used');

            return $usage;
        });
    }

    /**
     * Paginate coupons for admin management.
     *
     * @param array<string, mixed> $filters
     */
    public function paginate(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return Coupon::query()
            ->withCount('usages')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $search = trim($search);
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['type'] ?? null, fn(Builder $q, string $type) => $q->where('type', $type))
            ->when(isset($filters['status']), function (Builder $query) use ($filters): void {
                match ($filters['status']) {
                    'active' => $query->where('is_active', true)->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now())),
                    'inactive' => $query->where('is_active', false),
                    'expired' => $query->where('is_active', true)->where('expires_at', '<', now()),
                    default => null,
                };
            })
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Coupon
    {
        $data['code'] = strtoupper(trim((string) ($data['code'] ?? '')));
        $data['exclude_sale_items'] = (bool) ($data['exclude_sale_items'] ?? false);
        $data['allow_on_combos'] = (bool) ($data['allow_on_combos'] ?? false);
        $data['allow_on_preorders'] = (bool) ($data['allow_on_preorders'] ?? false);
        $data['individual_use_only'] = (bool) ($data['individual_use_only'] ?? false);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        return Coupon::create($data);
    }

    public function update(Coupon $coupon, array $data): Coupon
    {
        $data['code'] = strtoupper(trim((string) ($data['code'] ?? $coupon->code)));
        $data['exclude_sale_items'] = (bool) ($data['exclude_sale_items'] ?? false);
        $data['allow_on_combos'] = (bool) ($data['allow_on_combos'] ?? false);
        $data['allow_on_preorders'] = (bool) ($data['allow_on_preorders'] ?? false);
        $data['individual_use_only'] = (bool) ($data['individual_use_only'] ?? false);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $coupon->update($data);

        return $coupon->fresh();
    }

    public function delete(Coupon $coupon): bool
    {
        return (bool) $coupon->delete();
    }

    public function toggleActive(Coupon $coupon): bool
    {
        $coupon->is_active = ! $coupon->is_active;
        $coupon->save();

        return (bool) $coupon->is_active;
    }
}
