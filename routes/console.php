<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('preorder:release-expired')
    ->everyFifteenMinutes()
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('clear', function () {
    app(\App\Services\CategoryService::class)->clearCache();

    $this->info('Category cache cleared successfully.');
})->purpose('Clear category service cache');

Artisan::command('debug:product {slug}', function ($slug) {
    $product = \App\Models\Product::where('slug', $slug)->first();
    if (! $product) {
        $this->error("Product not found with slug: {$slug}");
        $all = \App\Models\Product::where('slug', 'like', "%{$slug}%")->orWhere('name', 'like', "%{$slug}%")->get(['id', 'name', 'slug', 'status', 'published_at']);
        $this->table(['id', 'name', 'slug', 'status', 'published_at'], $all->toArray());
        return;
    }
    $this->info("Product ID: {$product->id}, Name: {$product->name}, Status: {$product->status->value}, PublishedAt: {$product->published_at}");
    $published = \App\Models\Product::query()->published()->whereKey($product->id)->first();
    $this->info("Is Published Scope Match: " . ($published ? 'YES' : 'NO'));
    $categories = $product->categories()->get(['categories.id', 'categories.name', 'categories.is_active']);
    $this->table(['Category ID', 'Name', 'Is Active'], $categories->toArray());
});

Artisan::command('catalog:clean-slugs', function () {
    $products = \App\Models\Product::all();
    $updated = 0;

    foreach ($products as $product) {
        $oldSlug = $product->slug;
        if (preg_match('/(-2)+$/', $oldSlug)) {
            $cleanSlug = preg_replace('/(-2)+$/', '', $oldSlug);
            $base = $cleanSlug;
            $suffix = 2;
            while (\App\Models\Product::where('slug', $cleanSlug)->where('id', '!=', $product->id)->exists()) {
                $cleanSlug = $base . '-' . $suffix;
                $suffix++;
            }
            $product->slug = $cleanSlug;
            $product->saveQuietly();
            $this->info("Updated Product #{$product->id}: {$oldSlug} -> {$cleanSlug}");
            $updated++;
        }
    }

    \Illuminate\Support\Facades\Cache::increment(config('catalog.cache_version_key', 'catalog:products:version'));
    $this->info("Total {$updated} products cleaned successfully.");
})->purpose('Clean accidentally duplicated slug suffixes');

Artisan::command('debug:offers', function () {
    $offers = \App\Models\Offer::all(['id', 'name', 'slug', 'kind', 'status', 'applies_to_sale_products']);
    $this->table(['ID', 'Name', 'Slug', 'Kind', 'Status', 'Applies To Sale'], $offers->toArray());
});

Artisan::command('debug:product-categories {id}', function ($id) {
    $product = \App\Models\Product::with('categories.parent')->find($id);
    if (! $product) {
        $this->error("Product not found with ID: {$id}");
        return;
    }
    $rows = [];
    foreach ($product->categories as $c) {
        $rows[] = [
            'ID' => $c->id,
            'Name' => $c->name,
            'Slug' => $c->slug,
            'Parent ID' => $c->parent_id ?? 'None',
            'Parent Name' => $c->parent ? $c->parent->name : 'None',
        ];
    }
    $this->table(['ID', 'Name', 'Slug', 'Parent ID', 'Parent Name'], $rows);
});

Artisan::command('catalog:sync-bestsellers', function () {
    $bestsellerService = app(\App\Services\Product\BestsellerService::class);
    $popularityService = app(\App\Services\Product\ProductPopularityService::class);

    $products = \App\Models\Product::query()->orderBy('id')->get();
    $synced = 0;

    foreach ($products as $product) {
        $realSoldQuantity = (int) \App\Models\OrderItem::where('product_id', $product->id)->sum('quantity');
        $realOrders = (int) \App\Models\OrderItem::where('product_id', $product->id)->distinct('order_id')->count('order_id');

        $metric = \App\Models\ProductMetric::firstOrCreate(
            ['product_id' => $product->id],
            [
                'views' => 0,
                'cart_adds' => 0,
                'wishlist_adds' => 0,
                'orders' => 0,
                'sold_quantity' => 0,
                'rating_average' => 0,
                'rating_count' => 0,
                'popularity_score' => 0,
            ]
        );

        $metric->update([
            'sold_quantity' => $realSoldQuantity,
            'orders' => $realOrders,
        ]);

        $popularityService->update($metric);
        $synced++;
    }

    $bestsellerService->clearCategoryCache();
    $this->info("Bestseller sync completed: All {$synced} products synced with real sales. Demo data wiped.");
})->purpose('Synchronize product sales metrics strictly from real orders and clear bestseller ranking caches');

Artisan::command('debug:bestseller {slug}', function ($slug) {
    $product = \App\Models\Product::where('slug', $slug)->first();
    if (! $product) {
        $this->error("Product not found: {$slug}");
        return;
    }
    $bestsellerService = app(\App\Services\Product\BestsellerService::class);
    $bestsellerData = $bestsellerService->getProductBestsellerRank($product);
    $this->info("Product: {$product->name} (ID: {$product->id})");
    $cats = $product->categories()->where('categories.is_active', true)->get(['categories.id', 'categories.name', 'categories.slug', 'categories.parent_id']);
    foreach ($cats as $cat) {
        $ranks = $bestsellerService->getCategoryBestsellerRanks($cat->id);
        $rankInCat = $ranks[$product->id] ?? 'NOT IN TOP 20';
        $this->line(" - Category: {$cat->name} (ID: {$cat->id}): Rank = {$rankInCat}, Total top: " . count($ranks));
    }
    $this->info("Resolved Badge: " . json_encode($bestsellerData, JSON_UNESCAPED_UNICODE));
});