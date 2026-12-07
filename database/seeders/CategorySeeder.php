<?php

namespace Database\Seeders;

use App\Jobs\DownloadRandomImage;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CategorySeeder extends Seeder
{
    public string $directory = 'categories';

    public function run(): void
    {
        // delete the entire categories directory on the public disk
        Storage::disk('public')->deleteDirectory($this->directory);
        Storage::disk('public')->makeDirectory($this->directory);

        $categories = json_decode(
            file_get_contents(database_path('data/categories.json')),
            true
        );

        foreach ($categories as $category) {
            $this->seedCategory($category);
        }

        app(CategoryService::class)->clearCache();
    }

    private function upsertCategory(array $attributes): Category
    {
        return Category::updateOrCreate(
            ['slug' => $attributes['slug']],
            $attributes
        );
    }

    private function seedCategory(
        array $category,
        ?int $parentId = null,
        int $sortOrder = 0
    ): void {

        $model = $this->upsertCategory([
            'parent_id' => $parentId,
            'name' => $category['name'],
            'slug' => $category['slug'],
            'description' => $category['description'] ?? null,
            'is_active' => true,
            'is_featured' => $category['is_featured'] ?? false,
            'sort_order' => $sortOrder,
        ]);

        if (! $model->image) {
            DownloadRandomImage::dispatch($model, $this->directory, 'image');
        }

        foreach ($category['children'] ?? [] as $index => $child) {

            $this->seedCategory(
                $child,
                $model->id,
                ($index + 1) * 10
            );
        }
    }
}
