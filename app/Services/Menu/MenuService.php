<?php

declare(strict_types=1);

namespace App\Services\Menu;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MenuService
{
    private const CACHE_PREFIX = 'catalog:menu:';

    /**
     * In-memory request level cache to avoid duplicate DB queries in the same HTTP request.
     *
     * @var array<string, ?Menu>
     */
    private static array $requestCache = [];

    public function getMenuByLocation(string $location): ?Menu
    {
        if (array_key_exists($location, self::$requestCache)) {
            return self::$requestCache[$location];
        }

        // Clean any stale cache item if it was serialized previously
        try {
            Cache::forget(self::CACHE_PREFIX . $location);
        } catch (\Throwable) {
            // Ignore cache forget errors
        }

        $menu = Menu::query()
            ->where('location', $location)
            ->where('is_active', true)
            ->with([
                'rootItems' => function ($query): void {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->with([
                            'children' => function ($subQuery): void {
                                $subQuery->where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->with([
                                        'children' => function ($q): void {
                                            $q->where('is_active', true)->orderBy('sort_order');
                                        },
                                    ]);
                            },
                        ]);
                },
            ])
            ->first();

        return self::$requestCache[$location] = $menu;
    }

    public function clearCache(?string $location = null): void
    {
        self::$requestCache = [];

        try {
            if ($location) {
                Cache::forget(self::CACHE_PREFIX . $location);
            } else {
                $locations = Menu::query()->pluck('location')->filter()->all();
                foreach ($locations as $loc) {
                    Cache::forget(self::CACHE_PREFIX . $loc);
                }
                Cache::forget(self::CACHE_PREFIX . 'primary_header');
            }
        } catch (\Throwable) {
            // Ignore cache exceptions
        }
    }

    /**
     * Rebuild and save menu items from tree/flat structure.
     *
     * @param array<int, array<string, mixed>> $itemsData
     */
    public function saveMenuTree(Menu $menu, array $itemsData): void
    {
        DB::transaction(function () use ($menu, $itemsData): void {
            // Keep existing IDs that are in the update
            $submittedIds = $this->collectItemIds($itemsData);

            // Delete removed items
            MenuItem::query()
                ->where('menu_id', $menu->id)
                ->whereNotIn('id', $submittedIds)
                ->delete();

            // Recursively save items
            $this->persistBranch($menu->id, $itemsData, null);
        });

        $this->clearCache($menu->location);
    }

    /**
     * @param array<int, array<string, mixed>> $branch
     */
    private function persistBranch(int $menuId, array $branch, ?int $parentId): void
    {
        foreach ($branch as $index => $itemData) {
            $id = ! empty($itemData['id']) && is_numeric($itemData['id']) ? (int) $itemData['id'] : null;

            $payload = [
                'menu_id' => $menuId,
                'parent_id' => $parentId,
                'title' => trim((string) ($itemData['title'] ?? 'Menu Item')),
                'url' => trim((string) ($itemData['url'] ?? '#')),
                'type' => (string) ($itemData['type'] ?? 'custom'),
                'target' => (string) ($itemData['target'] ?? '_self') === '_blank' ? '_blank' : '_self',
                'icon' => filled($itemData['icon'] ?? null) ? trim((string) $itemData['icon']) : null,
                'badge_text' => filled($itemData['badge_text'] ?? null) ? trim((string) $itemData['badge_text']) : null,
                'badge_color' => filled($itemData['badge_color'] ?? null) ? trim((string) $itemData['badge_color']) : null,
                'sort_order' => (int) ($itemData['sort_order'] ?? ($index + 1)),
                'is_active' => isset($itemData['is_active']) ? (bool) $itemData['is_active'] : true,
            ];

            if ($id && MenuItem::query()->where('id', $id)->where('menu_id', $menuId)->exists()) {
                $menuItem = MenuItem::query()->where('id', $id)->first();
                $menuItem->update($payload);
            } else {
                $menuItem = MenuItem::query()->create($payload);
            }

            if (! empty($itemData['children']) && is_array($itemData['children'])) {
                $this->persistBranch($menuId, $itemData['children'], $menuItem->id);
            }
        }
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @return array<int, int>
     */
    private function collectItemIds(array $items): array
    {
        $ids = [];
        foreach ($items as $item) {
            if (! empty($item['id']) && is_numeric($item['id'])) {
                $ids[] = (int) $item['id'];
            }
            if (! empty($item['children']) && is_array($item['children'])) {
                $ids = array_merge($ids, $this->collectItemIds($item['children']));
            }
        }

        return array_values(array_unique($ids));
    }
}
