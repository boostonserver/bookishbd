<?php

declare(strict_types=1);

namespace App\Services\Offer;

use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use App\Models\Category;
use App\Models\Media;
use App\Models\Offer;
use App\Models\Product;
use App\Support\Money;
use App\Services\PreOrder\PreOrderService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class OfferService
{
    public function __construct(
        private readonly PreOrderService $preOrders
    ) {
    }

    public function paginate(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return Offer::query()
            ->withCount(['products', 'categories', 'comboItems'])
            ->with(['publisher:id,name'])
            ->when(
                $filters['search'] ?? null,
                function (Builder $query, string $search): void {
                    $search = trim($search);
                    $query->where(function (Builder $query) use ($search): void {
                        $query
                            ->where('name', 'like', $search.'%')
                            ->orWhere('slug', $search)
                            ->orWhere('public_id', $search);
                    });
                }
            )
            ->when(
                $filters['kind'] ?? null,
                fn (Builder $query, string $kind): Builder => $query->where('kind', $kind)
            )
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status): Builder => $query->where('status', $status)
            )
            ->when(
                $filters['availability'] ?? null,
                function (Builder $query, string $availability): void {
                    if ($availability === 'live') {
                        $query->activeAt();
                    }

                    if ($availability === 'scheduled') {
                        $query->where('starts_at', '>', now());
                    }

                    if ($availability === 'expired') {
                        $query->whereNotNull('ends_at')->where('ends_at', '<', now());
                    }
                }
            )
            ->orderByDesc('priority')
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function dashboardCounts(): array
    {
        return [
            'total' => Offer::query()->count(),
            'live' => Offer::query()->activeAt()->count(),
            'scheduled' => Offer::query()
                ->where('status', OfferStatus::Active->value)
                ->where('starts_at', '>', now())
                ->count(),
            'combos' => Offer::query()->where('kind', OfferKind::Combo->value)->count(),
        ];
    }

    public function formOptions(): array
    {
        return [
            'categories' => Category::query()
                ->select(['id', 'name', 'parent_id'])
                ->orderBy('name')
                ->get(),
            'publishers' => \App\Models\Publisher::query()
                ->select(['id', 'name'])
                ->orderBy('name')
                ->get(),
            'kinds' => OfferKind::cases(),
            'statuses' => OfferStatus::cases(),
            'discountMethods' => DiscountMethod::cases(),
            'defaultCurrency' => config('offers.default_currency', 'BDT'),
        ];
    }

    public function loadForEdit(Offer $offer): Offer
    {
        return $offer->load([
            'products:id',
            'categories:id',
            'comboItems.product:id,name,sku,price,currency',
        ]);
    }

    /**
     * @param array<int, int|string> $extraProductIds
     */
    public function selectedProducts(
        ?Offer $offer = null,
        array $extraProductIds = []
    ): \Illuminate\Support\Collection {
        $productIds = collect($extraProductIds);

        if ($offer !== null) {
            $productIds = $productIds
                ->merge($offer->products->pluck('id'))
                ->merge($offer->comboItems->pluck('product_id'));
        }

        $productIds = $productIds
            ->filter(fn (mixed $id): bool => is_numeric($id))
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values();

        if ($productIds->isEmpty()) {
            return collect();
        }

        return Product::withTrashed()
            ->whereKey($productIds)
            ->get(['id', 'name', 'sku', 'price', 'currency', 'deleted_at'])
            ->sortBy('name')
            ->values();
    }

    public function productOptions(
        ?string $search,
        ?string $currency,
        int $perPage = 20
    ): LengthAwarePaginator {
        $search = trim((string) $search);

        return Product::query()
            ->select(['id', 'name', 'sku', 'price', 'currency', 'status'])
            ->with('preOrderConfiguration')
            ->when(
                $currency,
                fn (Builder $query, string $currency): Builder =>
                    $query->where('currency', strtoupper($currency))
            )
            ->when(
                $search !== '',
                function (Builder $query) use ($search): void {
                    $query->where(function (Builder $query) use ($search): void {
                        $query
                            ->where('sku', $search)
                            ->orWhere('sku', 'like', $search.'%')
                            ->orWhere('name', 'like', $search.'%');
                    });
                }
            )
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data): Offer
    {
        [$attributes, $productIds, $categoryIds, $comboItems] = $this->prepareData($data);

        $offer = DB::transaction(function () use (
            $attributes,
            $productIds,
            $categoryIds,
            $comboItems
        ): Offer {
            $offer = Offer::query()->create($attributes);
            $this->syncRelations($offer, $productIds, $categoryIds, $comboItems);

            return $offer;
        }, attempts: 3);

        $this->clearCache();

        return $this->loadForEdit($offer->refresh());
    }

    public function update(Offer $offer, array $data): Offer
    {
        $expectedVersion = (int) Arr::pull($data, 'version');
        [$attributes, $productIds, $categoryIds, $comboItems] = $this->prepareData(
            $data,
            $offer
        );

        DB::transaction(function () use (
            $offer,
            $expectedVersion,
            $attributes,
            $productIds,
            $categoryIds,
            $comboItems
        ): void {
            $updated = Offer::query()
                ->whereKey($offer->getKey())
                ->where('version', $expectedVersion)
                ->update([
                    ...$attributes,
                    'version' => DB::raw('version + 1'),
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'offer' => 'This offer was changed by another administrator. Reload the page and apply your changes again.',
                ]);
            }

            $offer->refresh();
            $this->syncRelations($offer, $productIds, $categoryIds, $comboItems);
        }, attempts: 3);

        $this->clearCache();

        return $this->loadForEdit($offer->refresh());
    }

    public function delete(Offer $offer): void
    {
        DB::transaction(function () use ($offer): void {
            if ($offer->image && Str::startsWith($offer->image, 'offers/')) {
                Storage::disk('public')->delete($offer->image);
            }
            $offer->delete();
        }, attempts: 3);
        $this->clearCache();
    }

    private function prepareData(array $data, ?Offer $offer = null): array
    {
        $productIds = $this->integerArray(Arr::pull($data, 'product_ids', []));
        $categoryIds = $this->integerArray(Arr::pull($data, 'category_ids', []));
        $comboItems = collect(Arr::pull($data, 'combo_items', []))
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item, int $index): array => [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'sort_order' => $index,
            ])
            ->values()
            ->all();

        $image = Arr::pull($data, 'image');
        $mediaImageId = Arr::pull($data, 'media_image_id');
        $removeImage = (bool) Arr::pull($data, 'remove_image', false);

        $name = trim((string) $data['name']);
        $submittedSlug = trim((string) ($data['slug'] ?? ''));
        $slugBase = Str::slug($submittedSlug !== '' ? $submittedSlug : $name);
        $kind = OfferKind::from((string) $data['kind']);
        $method = DiscountMethod::from((string) $data['discount_method']);
        $currency = Str::upper((string) $data['currency']);

        $this->validateBusinessRules(
            $kind,
            $method,
            (string) $data['discount_value'],
            $productIds,
            $categoryIds,
            $comboItems,
            $data['maximum_discount'] ?? null,
            $data['usage_limit'] ?? null,
            $data['per_customer_limit'] ?? null,
        );

        $imagePath = $offer?->image;

        if ($kind === OfferKind::Combo) {
            $this->validateComboConfiguration(
                $comboItems,
                $currency,
                $method,
                (string) $data['discount_value']
            );
            $productIds = [];
            $categoryIds = [];

            if ($removeImage) {
                if ($imagePath && Str::startsWith($imagePath, 'offers/')) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = null;
            }

            if ($image instanceof UploadedFile) {
                if ($imagePath && Str::startsWith($imagePath, 'offers/')) {
                    Storage::disk('public')->delete($imagePath);
                }
                $directory = 'offers/' . now()->format('Y/m');
                $imagePath = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $image,
                    $directory,
                    'public',
                    1200,
                    1200,
                    85,
                    'webp'
                );
            } elseif (!empty($mediaImageId)) {
                $media = Media::find($mediaImageId);
                if ($media && filled($media->path)) {
                    if ($imagePath && Str::startsWith($imagePath, 'offers/')) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $imagePath = $media->path;
                }
            }
        } else {
            $this->validateProductCurrencies($productIds, $currency);
            $comboItems = [];
        }

        $attributes = Arr::only($data, [
            'name',
            'kind',
            'publisher_id',
            'status',
            'discount_method',
            'discount_value',
            'currency',
            'minimum_subtotal',
            'minimum_quantity',
            'maximum_discount',
            'applies_to_sale_products',
            'custom_delivery_charge',
            'delivery_charge_inside_dhaka',
            'delivery_charge_sub_area',
            'delivery_charge_outside_dhaka',
            'delivery_charge_sundarban',
            'delivery_charge_sundarban_inside_dhaka',
            'delivery_charge_sundarban_sub_area',
            'delivery_charge_sundarban_outside_dhaka',
            'badge_text',
            'description',
            'priority',
            'is_featured',
            'usage_limit',
            'per_customer_limit',
            'starts_at',
            'ends_at',
        ]);

        $attributes['name'] = $name;
        $attributes['slug'] = $this->uniqueSlug($slugBase, $offer?->getKey());
        $attributes['currency'] = $currency;
        $attributes['image'] = $imagePath;

        foreach ([
            'publisher_id',
            'minimum_subtotal',
            'maximum_discount',
            'custom_delivery_charge',
            'delivery_charge_inside_dhaka',
            'delivery_charge_sub_area',
            'delivery_charge_outside_dhaka',
            'delivery_charge_sundarban',
            'delivery_charge_sundarban_inside_dhaka',
            'delivery_charge_sundarban_sub_area',
            'delivery_charge_sundarban_outside_dhaka',
            'usage_limit',
            'per_customer_limit',
            'starts_at',
            'ends_at',
        ] as $nullableAttribute) {
            $value = $attributes[$nullableAttribute] ?? null;
            $attributes[$nullableAttribute] = $value === '' ? null : $value;
        }

        return [$attributes, $productIds, $categoryIds, $comboItems];
    }

    private function syncRelations(
        Offer $offer,
        array $productIds,
        array $categoryIds,
        array $comboItems
    ): void {
        $offer->products()->sync($productIds);
        $offer->categories()->sync($categoryIds);
        $offer->comboItems()->delete();

        if ($comboItems !== []) {
            $offer->comboItems()->createMany($comboItems);
        }
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $base = $base !== '' ? $base : 'offer';
        $slug = $base;
        $suffix = 2;

        while (
            Offer::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $query): Builder => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }


    /**
     * @param array<int, int> $productIds
     * @param array<int, int> $categoryIds
     * @param array<int, array{product_id:int, quantity:int, sort_order:int}> $comboItems
     */
    private function validateBusinessRules(
        OfferKind $kind,
        DiscountMethod $method,
        string $discountValue,
        array $productIds,
        array $categoryIds,
        array $comboItems,
        mixed $maximumDiscount,
        mixed $usageLimit,
        mixed $perCustomerLimit,
    ): void {
        if (
            $method === DiscountMethod::Percentage
            && (float) $discountValue > 100
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'A percentage discount cannot exceed 100%.',
            ]);
        }

        if (
            $method === DiscountMethod::FixedPrice
            && $maximumDiscount !== null
            && $maximumDiscount !== ''
        ) {
            throw ValidationException::withMessages([
                'maximum_discount' => 'A maximum discount cannot be combined with a fixed promotional price.',
            ]);
        }

        if (
            $usageLimit !== null
            && $usageLimit !== ''
            && $perCustomerLimit !== null
            && $perCustomerLimit !== ''
            && (int) $perCustomerLimit > (int) $usageLimit
        ) {
            throw ValidationException::withMessages([
                'per_customer_limit' => 'The per-customer limit cannot exceed the total usage limit.',
            ]);
        }

        if (
            $kind === OfferKind::SpecialDiscount
            && $productIds === []
            && $categoryIds === []
        ) {
            throw ValidationException::withMessages([
                'product_ids' => 'Select at least one product or category for this discount.',
            ]);
        }

        if ($kind === OfferKind::SpecialDiscount && count($productIds) > 1) {
            $targetedProducts = Product::query()->whereKey($productIds)->with('preOrderConfiguration')->get();
            $preOrderCount = $targetedProducts->filter(fn ($p) => $this->preOrders->isPreOrder($p))->count();
            $regularCount = $targetedProducts->count() - $preOrderCount;

            if ($preOrderCount > 0 && $regularCount > 0) {
                throw ValidationException::withMessages([
                    'product_ids' => 'একটি অফারে কেবল এক ধরণের বই নির্বাচন করতে হবে— হয় সবগুলো সাধারণ (রেগুলার) বই, অথবা সবগুলো প্রি-অর্ডার বই। দুটো একসাথে মেশানো যাবে না।',
                ]);
            }
        }

        if ($kind !== OfferKind::Combo) {
            return;
        }

        $comboProductIds = collect($comboItems)->pluck('product_id');
        $hasInvalidQuantity = collect($comboItems)
            ->contains(fn (array $item): bool => $item['quantity'] < 1);

        if (
            count($comboItems) < 2
            || $comboProductIds->unique()->count() !== count($comboItems)
            || $hasInvalidQuantity
        ) {
            throw ValidationException::withMessages([
                'combo_items' => 'A combo must contain at least two different products with valid quantities.',
            ]);
        }
    }

    /**
     * @param array<int, array{product_id:int, quantity:int, sort_order:int}> $comboItems
     */
    private function validateComboConfiguration(
        array $comboItems,
        string $currency,
        DiscountMethod $method,
        string $discountValue
    ): void {
        $products = Product::query()
            ->whereKey(collect($comboItems)->pluck('product_id'))
            ->get(['id', 'name', 'price', 'currency'])
            ->keyBy('id');
        $decimals = (int) config("offers.currency_decimals.{$currency}", 2);
        $regularSetMinor = 0;
        $preOrderCount = 0;
        $regularCount = 0;

        foreach ($comboItems as $item) {
            $product = $products->get($item['product_id']);

            if ($product === null || $product->currency !== $currency) {
                throw ValidationException::withMessages([
                    'combo_items' => 'Every combo product must use the offer currency.',
                ]);
            }

            if ($this->preOrders->isPreOrder($product)) {
                $preOrderCount++;
            } else {
                $regularCount++;
            }

            $regularSetMinor += Money::toMinor($product->price, $decimals)
                * $item['quantity'];
        }

        if ($preOrderCount > 0 && $regularCount > 0) {
            throw ValidationException::withMessages([
                'combo_items' => 'একটি কম্বো প্যাকেজে কেবল এক ধরণের বই যুক্ত করা যাবে— হয় সবগুলো সাধারণ (রেগুলার) বই, অথবা সবগুলো প্রি-অর্ডার বই। দুটো একসাথে মেশানো যাবে না।',
            ]);
        }

        $discountMinor = Money::toMinor($discountValue, $decimals);

        if (
            $method === DiscountMethod::FixedPrice
            && $discountMinor >= $regularSetMinor
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'The fixed combo price must be lower than the regular combo subtotal.',
            ]);
        }

        if (
            $method === DiscountMethod::FixedAmount
            && $discountMinor > $regularSetMinor
        ) {
            throw ValidationException::withMessages([
                'discount_value' => 'The fixed combo discount cannot exceed the regular combo subtotal.',
            ]);
        }
    }

    /** @param array<int, int> $productIds */
    private function validateProductCurrencies(array $productIds, string $currency): void
    {
        if ($productIds === []) {
            return;
        }

        $hasMismatch = Product::query()
            ->whereKey($productIds)
            ->where('currency', '!=', $currency)
            ->exists();

        if ($hasMismatch) {
            throw ValidationException::withMessages([
                'product_ids' => 'Every directly selected product must use the offer currency.',
            ]);
        }
    }

    private function integerArray(array $values): array
    {
        return collect($values)
            ->filter(fn (mixed $value): bool => is_numeric($value))
            ->map(fn (mixed $value): int => (int) $value)
            ->unique()
            ->values()
            ->all();
    }

    private function clearCache(): void
    {
        $key = (string) config('offers.cache.version_key', 'catalog:offers:version');

        if (! Cache::has($key)) {
            Cache::forever($key, 2);
        } else {
            Cache::increment($key);
        }

        Cache::increment('catalog:version');
    }
}
