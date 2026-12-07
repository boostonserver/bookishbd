<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PreOrderPaymentRule;
use App\Enums\PreOrderStatus;
use App\Models\PreOrderConfiguration;
use App\Models\Product;
use App\Services\PreOrder\PreOrderService;
use App\Services\Product\ProductService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Throwable;

final class PreOrderProductSeeder extends Seeder
{
    private const TARGET_PREORDER_PRODUCTS = 16;

    public function __construct(
        private readonly PreOrderService $preOrders,
        private readonly ProductService $products,
    ) {
    }

    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Make sure global pre-order settings exist
        |--------------------------------------------------------------------------
        |
        | PreOrderDeploymentSeeder is configuration-only. It intentionally
        | does NOT create demo pre-order products.
        |
        */
        $this->call(PreOrderSettingSeeder::class);

        $existingVisibleCount = Product::query()
            ->published()
            ->whereHas(
                'preOrderConfiguration',
                static fn ($query) => $query
                    ->whereIn('status', [
                        PreOrderStatus::Active->value,
                        PreOrderStatus::Delayed->value,
                    ])
                    ->where(static fn ($window) => $window
                        ->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()))
                    ->where(static fn ($window) => $window
                        ->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()))
            )
            ->count();

        $required = max(
            0,
            self::TARGET_PREORDER_PRODUCTS - $existingVisibleCount
        );

        if ($required < 1) {
            $this->command?->info(
                "Pre-order demo target already satisfied ({$existingVisibleCount} visible products)."
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Use EXISTING published products
        |--------------------------------------------------------------------------
        |
        | Never overwrite a product that already has any pre-order
        | configuration. Admin-managed rows are preserved.
        |
        */
        $candidates = Product::query()
            ->published()
            ->where('price', '>', 0)
            ->whereDoesntHave('preOrderConfiguration')
            ->with([
                'preOrderConfiguration',
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
            ])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderBy('id')
            ->limit($required * 4)
            ->get();

        if ($candidates->isEmpty()) {
            $this->command?->warn(
                'No eligible published products are available for pre-order demo configuration.'
            );

            $this->command?->warn(
                'Products that already have a pre-order configuration are intentionally preserved.'
            );

            return;
        }

        $selected = $candidates
            ->shuffle()
            ->take($required)
            ->values();

        $created = 0;
        $failed = 0;

        foreach ($selected as $index => $product) {
            try {
                $data = $this->configurationFor(
                    product: $product,
                    index: $index,
                );

                /*
                 * Use the application service instead of inserting the model
                 * directly. This keeps validation and future business rules
                 * authoritative.
                 */
                $this->preOrders->validateConfiguration($data);

                $configuration = $this->preOrders->sync(
                    $product,
                    $data
                );

                if ($configuration === null) {
                    $failed++;
                    $this->command?->warn(
                        "Skipped {$product->name}: configuration was not created."
                    );

                    continue;
                }

                $created++;

                $this->command?->line(
                    sprintf(
                        '  <info>PRE-ORDER</info>  %s [%s / %s]',
                        $product->name,
                        $configuration->status->value,
                        $configuration->payment_rule->value,
                    )
                );
            } catch (Throwable $exception) {
                $failed++;

                $this->command?->error(
                    sprintf(
                        'Failed to configure "%s" as pre-order: %s',
                        $product->name,
                        $exception->getMessage()
                    )
                );
            }
        }

        /*
         * Product listing/card data may be cached elsewhere in the project.
         */
        $this->products->clearCache();

        $visibleCount = $this->visiblePreOrderCount();

        $this->command?->newLine();
        $this->command?->info(
            "{$created} pre-order product(s) configured successfully."
        );

        if ($failed > 0) {
            $this->command?->warn(
                "{$failed} product(s) could not be configured."
            );
        }

        $this->command?->info(
            "{$visibleCount} pre-order product(s) currently match storefront visibility rules."
        );
    }

    /**
     * Build valid data for PreOrderService::validateConfiguration() / sync().
     *
     * @return array<string, mixed>
     */
    private function configurationFor(
        Product $product,
        int $index
    ): array {
        $status = $index % 7 === 6
            ? PreOrderStatus::Delayed
            : PreOrderStatus::Active;

        $startsAt = now()->subDays(
            fake()->numberBetween(1, 10)
        );

        $endsAt = now()->addDays(
            fake()->numberBetween(20, 55)
        );

        $releaseAt = now()->addDays(
            $status === PreOrderStatus::Delayed
                ? fake()->numberBetween(70, 120)
                : fake()->numberBetween(35, 85)
        );

        $cancellationUntil = now()->addDays(
            fake()->numberBetween(7, 18)
        );

        /*
         * Make sure cancellation deadline never exceeds release date.
         */
        if ($cancellationUntil->greaterThanOrEqualTo($releaseAt)) {
            $cancellationUntil = $releaseAt->copy()->subDays(7);
        }

        $rule = match ($index % 4) {
            0 => PreOrderPaymentRule::DeliveryOnly,
            1 => PreOrderPaymentRule::FixedAdvance,
            2 => PreOrderPaymentRule::Percentage,
            default => PreOrderPaymentRule::Full,
        };

        $fixedAdvance = null;
        $advancePercentage = null;

        if ($rule === PreOrderPaymentRule::FixedAdvance) {
            /*
             * Keep the fixed amount reasonable for the selected product.
             * The service itself clamps the required amount to subtotal.
             */
            $fixedAdvance = max(
                50,
                min(
                    500,
                    round((float) $product->price * 0.25, 2)
                )
            );
        }

        if ($rule === PreOrderPaymentRule::Percentage) {
            $advancePercentage = fake()->randomElement([
                10,
                15,
                20,
                25,
                30,
                50,
            ]);
        }

        return [
            'enabled' => true,

            'status' => $status->value,

            /*
             * The current storefront query requires starts_at <= now(),
             * therefore demo Active/Delayed products use already-open windows.
             */
            'starts_at' => $startsAt->toDateTimeString(),
            'ends_at' => $endsAt->toDateTimeString(),
            'expected_release_at' => $releaseAt->toDateTimeString(),

            /*
             * Pre-order allocation is independent from Product::stock_quantity.
             */
            'maximum_quantity' => fake()->randomElement([
                50,
                75,
                100,
                120,
                150,
                200,
                250,
            ]),

            'customer_purchase_limit' => fake()->randomElement([
                1,
                2,
                3,
                4,
                5,
            ]),

            'payment_rule' => $rule->value,

            'fixed_advance_amount' => $fixedAdvance,
            'advance_percentage' => $advancePercentage,

            'required_delivery_charge' => fake()->randomElement([
                60,
                80,
                100,
                120,
                150,
            ]),

            'allow_customer_cancellation' => true,
            'cancellation_until' => $cancellationUntil->toDateTimeString(),
            'cancellation_fee_percentage' => fake()->randomElement([
                0,
                0,
                0,
                5,
                10,
            ]),

            'customer_message' => fake()->randomElement([
                'Pre-order now to reserve your copy before the official release.',
                'Limited allocation is available. Reserve your copy while pre-order remains open.',
                'This title is available for advance reservation and will ship after release.',
                'Secure your copy today. Final fulfillment begins when the title is released.',
            ]),
        ];
    }

    private function visiblePreOrderCount(): int
    {
        return Product::query()
            ->published()
            ->whereHas(
                'preOrderConfiguration',
                static fn ($query) => $query
                    ->whereIn('status', [
                        PreOrderStatus::Scheduled->value,
                        PreOrderStatus::Active->value,
                        PreOrderStatus::Delayed->value,
                    ])
                    ->where(static fn ($window) => $window
                        ->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()))
                    ->where(static fn ($window) => $window
                        ->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()))
            )
            ->count();
    }
}
