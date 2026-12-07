<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Author;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Publisher;
use App\Models\Slider;
use App\Services\Image\ImageOptimizationService;
use Illuminate\Console\Command;

final class OptimizeImagesCommand extends Command
{
    protected $signature = 'images:optimize';

    protected $description = 'Pre-generate optimized WebP thumbnails for all catalog images';

    public function handle(ImageOptimizationService $imageService): int
    {
        $this->info('Starting catalog image WebP optimization...');

        // 1. Product Images
        $productImages = ProductImage::query()->whereNotNull('path')->get();
        $this->info("Processing {$productImages->count()} product images...");
        $bar = $this->output->createProgressBar($productImages->count());
        $bar->start();

        foreach ($productImages as $image) {
            $imageService->thumb($image->path, 320, 426, 82, 'webp');
            $imageService->thumb($image->path, 80, 106, 82, 'webp');
            $bar->advance();
        }
        $bar->finish();
        $this->newLine(2);

        // 2. Categories
        $categories = Category::query()->whereNotNull('image')->get();
        $this->info("Processing {$categories->count()} category images...");
        foreach ($categories as $category) {
            $imageService->thumb($category->image, 120, 120, 82, 'webp');
        }

        // 3. Sliders
        $sliders = Slider::query()->whereNotNull('image')->get();
        $this->info("Processing {$sliders->count()} slider banners...");
        foreach ($sliders as $slider) {
            $imageService->thumb($slider->image, 1250, 460, 85, 'webp');
        }

        // 4. Authors & Publishers
        $authors = Author::query()->whereNotNull('photo')->get();
        $this->info("Processing {$authors->count()} author photos...");
        foreach ($authors as $author) {
            $imageService->thumb($author->photo, 160, 160, 82, 'webp');
        }

        $publishers = Publisher::query()->whereNotNull('photo')->get();
        $this->info("Processing {$publishers->count()} publisher photos...");
        foreach ($publishers as $publisher) {
            $imageService->thumb($publisher->photo, 160, 160, 82, 'webp');
        }

        $this->newLine();
        $this->info('✓ All image thumbnails successfully optimized into WebP!');

        return Command::SUCCESS;
    }
}
