<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('location', 60)->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('title', 160);
            $table->string('url', 500);
            $table->string('type', 40)->default('custom'); // custom, category, author, publisher, offer, page
            $table->string('target', 20)->default('_self'); // _self, _blank
            $table->string('icon', 100)->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->string('badge_color', 30)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['menu_id', 'parent_id', 'sort_order']);
        });

        // Seed default Primary Header menu
        $menuId = DB::table('menus')->insertGetId([
            'name' => 'Main Header Menu',
            'location' => 'primary_header',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $defaultItems = [
            [
                'title' => 'হোম',
                'url' => '/',
                'type' => 'page',
                'target' => '_self',
                'icon' => null,
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 1,
            ],
            [
                'title' => 'বইয়ের বিষয়',
                'url' => '/categories',
                'type' => 'page',
                'target' => '_self',
                'icon' => null,
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 2,
            ],
            [
                'title' => 'জনপ্রিয় লেখকগণ',
                'url' => '/authors',
                'type' => 'page',
                'target' => '_self',
                'icon' => null,
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 3,
            ],
            [
                'title' => 'প্রকাশনীসমূহ',
                'url' => '/publishers',
                'type' => 'page',
                'target' => '_self',
                'icon' => null,
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 4,
            ],
            [
                'title' => 'আজকের অফার',
                'url' => '/offers',
                'type' => 'offer',
                'target' => '_self',
                'icon' => '🔥',
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 5,
            ],
            [
                'title' => 'প্রি-অর্ডার',
                'url' => '/pre-orders',
                'type' => 'page',
                'target' => '_self',
                'icon' => '⚡',
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 6,
            ],
            [
                'title' => 'অর্ডার ট্র্যাক করুন',
                'url' => '/orders/track-order',
                'type' => 'page',
                'target' => '_self',
                'icon' => null,
                'badge_text' => null,
                'badge_color' => null,
                'sort_order' => 7,
            ],
        ];

        foreach ($defaultItems as $item) {
            DB::table('menu_items')->insert([
                'menu_id' => $menuId,
                'parent_id' => null,
                'title' => $item['title'],
                'url' => $item['url'],
                'type' => $item['type'],
                'target' => $item['target'],
                'icon' => $item['icon'],
                'badge_text' => $item['badge_text'],
                'badge_color' => $item['badge_color'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
