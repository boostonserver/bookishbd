<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DiscountMethod;
use App\Models\Offer;
use App\Models\Product;
use App\Services\Offer\OfferService;
use Database\Factories\OfferFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

final class OfferSeeder extends Seeder
{
    private const SPECIAL_OFFER_COUNT = 8;
    private const COMBO_OFFER_COUNT = 6;

    public function __construct(
        private readonly OfferService $offers,
    ) {
    }

    public function run(): void
    {
        $products = $this->eligibleProducts();

        if ($products->count() < 2) {
            $this->command?->warn(
                'At least two published, priced and purchasable products are required to seed offers.'
            );

            return;
        }

        /*
         * OfferPricingService requires every item in one offer/combo to use
         * the same currency. Use the currency group with the most products.
         */
        /** @var Collection<int, Product> $products */
        $products = $products
            ->groupBy('currency')
            ->sortByDesc(fn(Collection $group): int => $group->count())
            ->first();

        if (!$products instanceof Collection || $products->count() < 2) {
            $this->command?->warn(
                'No currency group contains enough products for offer seeding.'
            );

            return;
        }

        $currency = strtoupper((string) $products->first()->currency);

        $this->command?->info(
            "Using {$products->count()} existing {$currency} products for demo offers."
        );

        $specialCreated = $this->seedSpecialDiscounts(
            $products,
            $currency
        );

        $comboCreated = $this->seedCombos(
            $products,
            $currency
        );

        $this->clearOfferCache();

        $this->command?->newLine();
        $this->command?->info(
            "{$specialCreated} special discount offer(s) created."
        );
        $this->command?->info(
            "{$comboCreated} combo offer(s) created."
        );
        $this->command?->info(
            'Existing non-demo offers were preserved.'
        );
    }

    /**
     * Only use storefront products that can actually participate in an
     * immediately displayable offer.
     *
     * @return Collection<int, Product>
     */
    private function eligibleProducts(): Collection
    {
        return Product::query()
            ->published()
            ->where('price', '>', 0)
            ->where(function ($query): void {
                $query
                    ->where('track_inventory', false)
                    ->orWhere('allow_backorder', true)
                    ->orWhere('stock_quantity', '>=', 2);
            })
            ->with([
                'categories:id,name,slug',
            ])
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'sku',
                'currency',
                'price',
                'compare_at_price',
                'track_inventory',
                'stock_quantity',
                'allow_backorder',
                'published_at',
            ]);
    }

    /**
     * @param Collection<int, Product> $products
     */
    private function seedSpecialDiscounts(
        Collection $products,
        string $currency
    ): int {
        $plans = [
            [
                'slug' => 'demo-reader-choice-10',
                'name' => 'Reader Choice — 10% Off',
                'badge' => 'READER CHOICE',
                'discount' => 10,
                'products' => 8,
                'priority' => 120,
                'featured' => true,
                'days' => 30,
            ],
            [
                'slug' => 'demo-bestseller-special-15',
                'name' => 'Bestseller Special — 15% Off',
                'badge' => 'BESTSELLER',
                'discount' => 15,
                'products' => 6,
                'priority' => 115,
                'featured' => true,
                'days' => 25,
            ],
            [
                'slug' => 'demo-weekend-reading-12',
                'name' => 'Weekend Reading Deal — 12% Off',
                'badge' => 'WEEKEND DEAL',
                'discount' => 12,
                'products' => 7,
                'priority' => 105,
                'featured' => true,
                'days' => 21,
            ],
            [
                'slug' => 'demo-knowledge-festival-18',
                'name' => 'Knowledge Festival — 18% Off',
                'badge' => 'SAVE 18%',
                'discount' => 18,
                'products' => 5,
                'priority' => 100,
                'featured' => true,
                'days' => 35,
            ],
            [
                'slug' => 'demo-new-reader-8',
                'name' => 'New Reader Savings — 8% Off',
                'badge' => 'NEW READER',
                'discount' => 8,
                'products' => 10,
                'priority' => 90,
                'featured' => false,
                'days' => 40,
            ],
            [
                'slug' => 'demo-library-builder-20',
                'name' => 'Library Builder — 20% Off',
                'badge' => 'LIBRARY DEAL',
                'discount' => 20,
                'products' => 4,
                'priority' => 85,
                'featured' => false,
                'days' => 28,
            ],
            [
                'slug' => 'demo-monthly-book-fair-7',
                'name' => 'Monthly Book Fair — 7% Off',
                'badge' => 'BOOK FAIR',
                'discount' => 7,
                'products' => 9,
                'priority' => 80,
                'featured' => false,
                'days' => 45,
            ],
            [
                'slug' => 'demo-premium-reader-25',
                'name' => 'Premium Reader Selection — 25% Off',
                'badge' => 'PREMIUM',
                'discount' => 25,
                'products' => 3,
                'priority' => 75,
                'featured' => false,
                'days' => 18,
            ],
        ];

        $created = 0;

        foreach (array_slice($plans, 0, self::SPECIAL_OFFER_COUNT) as $plan) {
            if ($this->offerExists($plan['slug'])) {
                continue;
            }

            $selectedProducts = $products
                ->shuffle()
                ->take(min($plan['products'], $products->count()))
                ->values();

            if ($selectedProducts->isEmpty()) {
                continue;
            }

            $data = OfferFactory::new()
                ->active()
                ->specialDiscount()
                ->forCurrency($currency)
                ->percentage((float) $plan['discount'])
                ->raw([
                    'name' => $plan['name'],
                    'slug' => $plan['slug'],
                    'badge_text' => $plan['badge'],
                    'description' => sprintf(
                        'A curated demo campaign offering %d%% savings on selected published books.',
                        $plan['discount']
                    ),
                    'priority' => $plan['priority'],
                    'is_featured' => $plan['featured'],
                    'minimum_subtotal' => null,
                    'minimum_quantity' => 1,
                    'maximum_discount' => 750,
                    'applies_to_sale_products' => true,
                    'usage_limit' => 1000,
                    'per_customer_limit' => 3,
                    'starts_at' => now()->subDays(2),
                    'ends_at' => now()->addDays($plan['days']),
                ]);

            $data['product_ids'] = $selectedProducts
                ->pluck('id')
                ->map(static fn(mixed $id): int => (int) $id)
                ->all();

            $data['category_ids'] = [];

            if ($this->createSafely($data)) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * @param Collection<int, Product> $products
     */
    private function seedCombos(
        Collection $products,
        string $currency
    ): int {
        $plans = [
            [
                'slug' => 'demo-essential-reading-combo',
                'name' => 'Essential Reading Combo',
                'badge' => 'COMBO DEAL',
                'count' => 2,
                'method' => 'percentage',
                'value' => 12,
                'priority' => 130,
                'featured' => true,
            ],
            [
                'slug' => 'demo-smart-reader-combo',
                'name' => 'Smart Reader 3-Book Combo',
                'badge' => '3 BOOK COMBO',
                'count' => 3,
                'method' => 'percentage',
                'value' => 15,
                'priority' => 125,
                'featured' => true,
            ],
            [
                'slug' => 'demo-family-library-combo',
                'name' => 'Family Library Combo',
                'badge' => 'FAMILY PACK',
                'count' => 4,
                'method' => 'percentage',
                'value' => 18,
                'priority' => 118,
                'featured' => true,
            ],
            [
                'slug' => 'demo-two-book-saver',
                'name' => 'Two Book Saver Combo',
                'badge' => 'SAVE MORE',
                'count' => 2,
                'method' => 'fixed_amount',
                'value' => null,
                'priority' => 110,
                'featured' => true,
            ],
            [
                'slug' => 'demo-scholar-selection-combo',
                'name' => 'Scholar Selection Combo',
                'badge' => 'SCHOLAR PACK',
                'count' => 3,
                'method' => 'fixed_price',
                'value' => null,
                'priority' => 95,
                'featured' => false,
            ],
            [
                'slug' => 'demo-monthly-reading-combo',
                'name' => 'Monthly Reading Combo',
                'badge' => 'MONTHLY PACK',
                'count' => 3,
                'method' => 'percentage',
                'value' => 20,
                'priority' => 90,
                'featured' => false,
            ],
        ];

        $created = 0;

        foreach (array_slice($plans, 0, self::COMBO_OFFER_COUNT) as $plan) {
            if ($this->offerExists($plan['slug'])) {
                continue;
            }

            $itemCount = min(
                max(2, (int) $plan['count']),
                $products->count()
            );

            $selectedProducts = $products
                ->shuffle()
                ->take($itemCount)
                ->values();

            if ($selectedProducts->count() < 2) {
                continue;
            }

            $regularSubtotal = (float) $selectedProducts
                ->sum(fn(Product $product): float => (float) $product->price);

            if ($regularSubtotal <= 0) {
                continue;
            }

            $factory = OfferFactory::new()
                ->active()
                ->combo()
                ->forCurrency($currency);

            if ($plan['method'] === 'fixed_amount') {
                /*
                 * Keep demo discount safely below the normal set subtotal.
                 */
                $discount = max(
                    1,
                    round(min(150, $regularSubtotal * 0.12), 2)
                );

                $factory = $factory->fixedAmount($discount);
                $maximumDiscount = null;
            } elseif ($plan['method'] === 'fixed_price') {
                /*
                 * OfferService requires fixed combo price to be lower than
                 * the normal combo subtotal.
                 */
                $fixedPrice = max(
                    1,
                    round($regularSubtotal * 0.82, 2)
                );

                $factory = $factory->fixedPrice($fixedPrice);
                $maximumDiscount = null;
            } else {
                $factory = $factory->percentage(
                    (float) $plan['value']
                );
                $maximumDiscount = 1000;
            }

            $data = $factory->raw([
                'name' => $plan['name'],
                'slug' => $plan['slug'],
                'badge_text' => $plan['badge'],
                'description' => sprintf(
                    'A professional demo combo containing %d existing published books.',
                    $selectedProducts->count()
                ),
                'priority' => $plan['priority'],
                'is_featured' => $plan['featured'],
                'minimum_subtotal' => null,
                'minimum_quantity' => 1,
                'maximum_discount' => $maximumDiscount,
                'applies_to_sale_products' => true,
                'usage_limit' => 500,
                'per_customer_limit' => 2,
                'starts_at' => now()->subDays(2),
                'ends_at' => now()->addDays(35),
            ]);

            $data['product_ids'] = [];
            $data['category_ids'] = [];
            $data['combo_items'] = $selectedProducts
                ->values()
                ->map(
                    static fn(Product $product): array => [
                        'product_id' => (int) $product->getKey(),
                        'quantity' => 1,
                    ]
                )
                ->all();

            if ($this->createSafely($data)) {
                $created++;
            }
        }

        return $created;
    }

    private function offerExists(string $slug): bool
    {
        return Offer::withTrashed()
            ->where('slug', $slug)
            ->exists();
    }

    /**
     * Keep one bad demo offer from aborting the complete seed operation while
     * still making the validation problem visible in console output.
     */
    private function createSafely(array $data): bool
    {
        try {
            $offer = $this->offers->create($data);

            $this->command?->line(
                sprintf(
                    '  <info>CREATED</info>  %s [%s]',
                    $offer->name,
                    $offer->kind->value
                )
            );

            return true;
        } catch (Throwable $exception) {
            $this->command?->error(
                sprintf(
                    'Failed to seed offer "%s": %s',
                    (string) ($data['name'] ?? 'Unknown'),
                    $exception->getMessage()
                )
            );

            return false;
        }
    }

    private function clearOfferCache(): void
    {
        $versionKey = (string) config(
            'offers.cache.version_key',
            'catalog:offers:version'
        );

        if (!Cache::has($versionKey)) {
            Cache::forever($versionKey, 2);

            return;
        }

        Cache::increment($versionKey);
    }
}
