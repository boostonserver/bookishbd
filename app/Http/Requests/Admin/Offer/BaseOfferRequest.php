<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Offer;

use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class BaseOfferRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'currency' => strtoupper(trim((string) $this->input('currency', 'BDT'))),
            'applies_to_sale_products' => $this->boolean('applies_to_sale_products'),
            'is_featured' => $this->boolean('is_featured'),
            'minimum_quantity' => $this->input('minimum_quantity', 1),
            'priority' => $this->input('priority', 0),
            'custom_delivery_charge' => $this->filled('custom_delivery_charge') ? (float) $this->input('custom_delivery_charge') : null,
            'delivery_charge_inside_dhaka' => $this->filled('delivery_charge_inside_dhaka') ? (float) $this->input('delivery_charge_inside_dhaka') : null,
            'delivery_charge_sub_area' => $this->filled('delivery_charge_sub_area') ? (float) $this->input('delivery_charge_sub_area') : null,
            'delivery_charge_outside_dhaka' => $this->filled('delivery_charge_outside_dhaka') ? (float) $this->input('delivery_charge_outside_dhaka') : null,
            'delivery_charge_sundarban' => $this->filled('delivery_charge_sundarban') ? (float) $this->input('delivery_charge_sundarban') : null,
            'delivery_charge_sundarban_inside_dhaka' => $this->filled('delivery_charge_sundarban_inside_dhaka') ? (float) $this->input('delivery_charge_sundarban_inside_dhaka') : null,
            'delivery_charge_sundarban_sub_area' => $this->filled('delivery_charge_sundarban_sub_area') ? (float) $this->input('delivery_charge_sundarban_sub_area') : null,
            'delivery_charge_sundarban_outside_dhaka' => $this->filled('delivery_charge_sundarban_outside_dhaka') ? (float) $this->input('delivery_charge_sundarban_outside_dhaka') : null,
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    protected function offerRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash:ascii'],
            'kind' => ['required', Rule::enum(OfferKind::class)],
            'status' => ['required', Rule::enum(OfferStatus::class)],
            'discount_method' => ['required', Rule::enum(DiscountMethod::class)],
            'discount_value' => ['required', 'numeric', 'gt:0', 'max:99999999999.9999'],
            'currency' => ['required', 'string', 'size:3'],
            'minimum_subtotal' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'minimum_quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'maximum_discount' => ['nullable', 'numeric', 'gt:0', 'max:999999999999.99'],
            'applies_to_sale_products' => ['required', 'boolean'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:10240'],
            'media_image_id' => ['nullable', 'integer'],
            'remove_image' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_featured' => ['required', 'boolean'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_customer_limit' => ['nullable', 'integer', 'min:1'],
            'custom_delivery_charge' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_inside_dhaka' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_sub_area' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_outside_dhaka' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_sundarban' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_sundarban_inside_dhaka' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_sundarban_sub_area' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'delivery_charge_sundarban_outside_dhaka' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'publisher_id' => ['nullable', 'integer', Rule::exists(\App\Models\Publisher::class, 'id')],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'product_ids' => ['nullable', 'array', 'max:500'],
            'product_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Product::class, 'id')->withoutTrashed(),
            ],
            'category_ids' => ['nullable', 'array', 'max:200'],
            'category_ids.*' => [
                'integer',
                'distinct',
                Rule::exists(Category::class, 'id')->withoutTrashed(),
            ],
            'combo_items' => ['nullable', 'array', 'max:50'],
            'combo_items.*.product_id' => [
                'required_with:combo_items',
                'integer',
                'distinct',
                Rule::exists(Product::class, 'id')->withoutTrashed(),
            ],
            'combo_items.*.quantity' => [
                'required_with:combo_items',
                'integer',
                'min:1',
                'max:10000',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $kind = $this->string('kind')->toString();
                $method = $this->string('discount_method')->toString();
                $discountValue = (float) $this->input('discount_value', 0);
                $products = array_filter((array) $this->input('product_ids', []));
                $categories = array_filter((array) $this->input('category_ids', []));
                $comboItems = array_values(array_filter(
                    (array) $this->input('combo_items', []),
                    static fn (mixed $item): bool => is_array($item)
                        && ! empty($item['product_id'])
                ));

                if (
                    $method === DiscountMethod::Percentage->value
                    && $discountValue > 100
                ) {
                    $validator->errors()->add(
                        'discount_value',
                        'A percentage discount cannot exceed 100%.'
                    );
                }

                if (
                    $method === DiscountMethod::FixedPrice->value
                    && $this->filled('maximum_discount')
                ) {
                    $validator->errors()->add(
                        'maximum_discount',
                        'A maximum discount cannot be combined with a fixed promotional price.'
                    );
                }

                if (
                    $kind === OfferKind::SpecialDiscount->value
                    && $products === []
                    && $categories === []
                ) {
                    $validator->errors()->add(
                        'product_ids',
                        'Select at least one product or category for this discount.'
                    );
                }

                if (
                    $kind === OfferKind::Publisher->value
                    && ! $this->filled('publisher_id')
                ) {
                    $validator->errors()->add(
                        'publisher_id',
                        'Please select a publisher for this publisher offer.'
                    );
                }

                if (
                    $kind === OfferKind::Combo->value
                    && count($comboItems) < 2
                ) {
                    $validator->errors()->add(
                        'combo_items',
                        'A combo offer must contain at least two different products.'
                    );
                }

                $preOrderService = app(\App\Services\PreOrder\PreOrderService::class);

                if ($kind === OfferKind::SpecialDiscount->value && count($products) > 1) {
                    $selectedProds = Product::query()->whereKey($products)->with('preOrderConfiguration')->get();
                    $preCount = $selectedProds->filter(fn ($p) => $preOrderService->isPreOrder($p))->count();
                    $regCount = $selectedProds->count() - $preCount;
                    if ($preCount > 0 && $regCount > 0) {
                        $validator->errors()->add(
                            'product_ids',
                            'একটি অফারে কেবল এক ধরণের বই নির্বাচন করতে হবে— হয় সবগুলো সাধারণ (রেগুলার) বই, অথবা সবগুলো প্রি-অর্ডার বই। দুটো একসাথে মেশানো যাবে না।'
                        );
                    }
                }

                if ($kind === OfferKind::Combo->value && count($comboItems) >= 2) {
                    $comboPids = collect($comboItems)->pluck('product_id')->filter()->all();
                    $selectedProds = Product::query()->whereKey($comboPids)->with('preOrderConfiguration')->get();
                    $preCount = $selectedProds->filter(fn ($p) => $preOrderService->isPreOrder($p))->count();
                    $regCount = $selectedProds->count() - $preCount;
                    if ($preCount > 0 && $regCount > 0) {
                        $validator->errors()->add(
                            'combo_items',
                            'একটি কম্বো প্যাকেজে কেবল এক ধরণের বই যুক্ত করা যাবে— হয় সবগুলো সাধারণ (রেগুলার) বই, অথবা সবগুলো প্রি-অর্ডার বই। দুটো একসাথে মেশানো যাবে না।'
                        );
                    }
                }

                $usageLimit = $this->integer('usage_limit');
                $perCustomerLimit = $this->integer('per_customer_limit');

                if (
                    $usageLimit > 0
                    && $perCustomerLimit > $usageLimit
                ) {
                    $validator->errors()->add(
                        'per_customer_limit',
                        'The per-customer limit cannot exceed the total usage limit.'
                    );
                }
            },
        ];
    }
}
