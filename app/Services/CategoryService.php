<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Category\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CategoryService
{
    private const ACTIVE_TREE_CACHE_KEY = 'catalog:categories:active-tree:v1';

    private const OPTIONS_CACHE_KEY = 'catalog:categories:options:v1';

    private const IMAGE_DISK = 'public';

    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    /**
     * @param  array{search?: string|null, status?: string|null}  $filters
     */
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    /**
     * Build all storefront category context from the cached active tree.
     *
     * @return array{
     *     category: array<string, mixed>,
     *     subcategories: array<int, array<string, mixed>>,
     *     selected_subcategory: array<string, mixed>|null,
     *     category_ids: array<int, int>,
     *     section_nodes: array<int, array<string, mixed>>,
     *     section_map: array<int, int>
     * }
     */
    public function storefrontCatalogContext(
        Category $category,
        ?string $subcategorySlug = null
    ): array {
        $activeTree = $this->activeTree();

        $categoryNode = $this->findTreeNode(
            $activeTree,
            static fn (array $node): bool => (int) $node['id'] === (int) $category->getKey()
        );

        if ($categoryNode === null) {
            throw (new ModelNotFoundException())->setModel(
                Category::class,
                [$category->getKey()]
            );
        }

        $parentCategoryNode = null;
        $selectedSubcategory = null;

        // If the category itself is a subcategory (has parent_id), resolve parent context
        if ($category->parent_id !== null) {
            $parentCategoryNode = $this->findTreeNode(
                $activeTree,
                static fn (array $node): bool => (int) $node['id'] === (int) $category->parent_id
            );

            if ($parentCategoryNode !== null) {
                $rootCategoryNode = $parentCategoryNode;
                $subcategories = $parentCategoryNode['children'] ?? [];
                $selectedSubcategory = $categoryNode;
            } else {
                $rootCategoryNode = $categoryNode;
                $subcategories = $categoryNode['children'] ?? [];
            }
        } else {
            // Root category
            $rootCategoryNode = $categoryNode;
            $subcategories = $categoryNode['children'] ?? [];

            if ($subcategorySlug !== null) {
                $selectedSubcategory = $this->findTreeNode(
                    $categoryNode['children'] ?? [],
                    static fn (array $node): bool => (string) $node['slug'] === $subcategorySlug
                );

                if ($selectedSubcategory === null) {
                    throw (new ModelNotFoundException())->setModel(
                        Category::class,
                        [$subcategorySlug]
                    );
                }
            }
        }

        $filterNode = $selectedSubcategory ?? $rootCategoryNode;
        $sectionNodes = $selectedSubcategory !== null
            ? [$selectedSubcategory]
            : ($rootCategoryNode['children'] !== []
                ? $rootCategoryNode['children']
                : [$rootCategoryNode]);

        $sectionMap = [];

        foreach ($sectionNodes as $sectionNode) {
            foreach ($this->collectTreeNodeIds($sectionNode) as $categoryId) {
                $sectionMap[$categoryId] = (int) $sectionNode['id'];
            }
        }

        return [
            'category' => $rootCategoryNode,
            'parent_category' => $parentCategoryNode,
            'subcategories' => $subcategories,
            'selected_subcategory' => $selectedSubcategory,
            'category_ids' => $this->collectTreeNodeIds($filterNode),
            'section_nodes' => $sectionNodes,
            'section_map' => $sectionMap,
            'root_categories' => $activeTree,
        ];
    }

    /**
     * Storefront-ready nested category data.
     *
     * Active children whose parent is inactive are intentionally hidden.
     *
     * @return array<int, array<string, mixed>>
     */
    public function activeTree(): array
    {
        return Cache::rememberForever(
            self::ACTIVE_TREE_CACHE_KEY,
            function (): array {
                $items = $this->repository
                    ->activeOrdered()
                    ->map(static fn (Category $category): array => [
                        'id' => (int) $category->id,
                        'parent_id' => $category->parent_id !== null
                            ? (int) $category->parent_id
                            : null,
                        'name' => (string) $category->name,
                        'slug' => (string) $category->slug,
                        'description' => $category->description,
                        'image_url' => filled($category->image) && Storage::disk(self::IMAGE_DISK)->exists($category->image)
                            ? image_thumb($category->image, 120, 120, 82, 'webp')
                            : null,
                        'is_featured' => (bool) $category->is_featured,
                        'sort_order' => (int) $category->sort_order,
                        'meta_title' => $category->meta_title,
                        'meta_description' => $category->meta_description,
                    ])
                    ->all();

                return $this->buildTree($items);
            }
        );
    }

    /**
     * Storefront-ready nested category data.
     *
     * Active children whose parent is inactive are intentionally hidden.
     *
     * @return array<int, array<string, mixed>>
     */
    private const FEATURED_CACHE_KEY = 'catalog:categories:featured:v1';

    public function featuredTree(): array
    {
        return Cache::rememberForever(
            self::FEATURED_CACHE_KEY,
            function (): array {
                return $this->repository
                    ->featuredOrdered()
                    ->map(static fn (Category $category): array => [
                        'id' => (int) $category->id,
                        'parent_id' => $category->parent_id !== null
                            ? (int) $category->parent_id
                            : null,
                        'name' => (string) $category->name,
                        'slug' => (string) $category->slug,
                        'description' => $category->description,
                        'image_url' => filled($category->image) && Storage::disk(self::IMAGE_DISK)->exists($category->image)
                            ? image_thumb($category->image, 120, 120, 82, 'webp')
                            : null,
                        'is_featured' => (bool) $category->is_featured,
                        'sort_order' => (int) $category->sort_order,
                        'meta_title' => $category->meta_title,
                        'meta_description' => $category->meta_description,
                    ])
                    ->values()
                    ->all();
            }
        );
    }

    /**
     * @return array<int, array{id: int, label: string}>
     */
    public function parentOptions(?Category $excluding = null): array
    {
        /** @var array<int, array{id: int, parent_id: int|null, name: string}> $items */
        $items = Cache::rememberForever(
            self::OPTIONS_CACHE_KEY,
            fn (): array => $this->repository
                ->allOrderedForOptions()
                ->map(static fn (Category $category): array => [
                    'id' => (int) $category->id,
                    'parent_id' => $category->parent_id !== null
                        ? (int) $category->parent_id
                        : null,
                    'name' => (string) $category->name,
                ])
                ->all()
        );

        $excludedIds = $excluding
            ? $this->categoryAndDescendantIds($items, (int) $excluding->id)
            : [];

        $allowedItems = array_values(array_filter(
            $items,
            static fn (array $item): bool => ! isset($excludedIds[$item['id']])
        ));

        return $this->buildParentOptions($allowedItems);
    }

    public function create(array $data, ?UploadedFile $image = null): Category
    {
        $data = $this->normalizeData($data);
        $this->ensureValidParent(null, $data['parent_id']);

        $newImage = $this->storeImage($image);

        if ($newImage !== null) {
            $data['image'] = $newImage;
        }

        try {
            $category = DB::transaction(
                fn (): Category => $this->repository->create($data)
            );
        } catch (Throwable $exception) {
            $this->deleteLocalImage($newImage);

            throw $exception;
        }

        $this->clearCache();

        return $category;
    }

    public function update(
        Category $category,
        array $data,
        ?UploadedFile $image = null
    ): Category {
        $data = $this->normalizeData($data, (int) $category->id);
        $this->ensureValidParent($category, $data['parent_id']);

        $oldImage = $category->image;
        $newImage = $this->storeImage($image);

        if ($newImage !== null) {
            $data['image'] = $newImage;
        }

        try {
            $category = DB::transaction(
                fn (): Category => $this->repository->update($category, $data)
            );
        } catch (Throwable $exception) {
            $this->deleteLocalImage($newImage);

            throw $exception;
        }

        if ($newImage !== null) {
            $this->deleteLocalImage($oldImage);
        }

        $this->clearCache();

        return $category;
    }

    public function delete(Category $category): void
    {
        if ($this->repository->hasChildren((int) $category->id)) {
            throw ValidationException::withMessages([
                'category' => 'Move or delete this category’s child categories first.',
            ]);
        }

        $image = $category->image;

        DB::transaction(function () use ($category): void {
            $this->repository->delete($category);
        });

        $this->deleteLocalImage($image);
        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::ACTIVE_TREE_CACHE_KEY);
        Cache::forget(self::OPTIONS_CACHE_KEY);
        Cache::forget(self::FEATURED_CACHE_KEY);
        Cache::forget('storefront:homepage:catalog:v4');
        Cache::forget('storefront:homepage:catalog:v5');
        Cache::increment('catalog:version');
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeData(array $data, ?int $ignoreId = null): array
    {
        $data['parent_id'] = filled($data['parent_id'] ?? null)
            ? (int) $data['parent_id']
            : null;
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['sort_order'] = max(0, (int) ($data['sort_order'] ?? 0));

        $slugSource = filled($data['slug'] ?? null)
            ? (string) $data['slug']
            : (string) $data['name'];

        $data['slug'] = $this->makeUniqueSlug($slugSource, $ignoreId);

        return $data;
    }

    private function ensureValidParent(
        ?Category $category,
        ?int $parentId
    ): void {
        if ($parentId === null || $category === null) {
            return;
        }

        if ($this->repository->wouldCreateCycle($category, $parentId)) {
            throw ValidationException::withMessages([
                'parent_id' => 'The selected parent would create a circular category hierarchy.',
            ]);
        }
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'category';
        $slug = $baseSlug;
        $suffix = 2;

        while ($this->repository->slugExists($slug, $ignoreId)) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;

            if ($suffix > 10000) {
                throw new RuntimeException('Unable to generate a unique category slug.');
            }
        }

        return $slug;
    }

    private function storeImage(?UploadedFile $image): ?string
    {
        if (! $image instanceof UploadedFile) {
            return null;
        }

        return app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
            $image,
            'categories',
            self::IMAGE_DISK,
            800,
            800,
            85,
            'webp'
        );
    }

    private function deleteLocalImage(?string $path): void
    {
        if (
            blank($path)
            || Str::startsWith((string) $path, ['http://', 'https://'])
        ) {
            return;
        }

        Storage::disk(self::IMAGE_DISK)->delete((string) $path);
    }

    /**
     * @param  array<int, array<string, mixed>>  $nodes
     * @param  callable(array<string, mixed>): bool  $predicate
     * @return array<string, mixed>|null
     */
    private function findTreeNode(array $nodes, callable $predicate): ?array
    {
        foreach ($nodes as $node) {
            if ($predicate($node)) {
                return $node;
            }

            $match = $this->findTreeNode($node['children'] ?? [], $predicate);

            if ($match !== null) {
                return $match;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<int, int>
     */
    private function collectTreeNodeIds(array $node): array
    {
        $ids = [(int) $node['id']];

        foreach ($node['children'] ?? [] as $child) {
            array_push($ids, ...$this->collectTreeNodeIds($child));
        }

        return array_values(array_unique($ids));
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function buildTree(array $items): array
    {
        $childrenByParent = [];

        foreach ($items as $item) {
            $key = $item['parent_id'] === null
                ? 'root'
                : (string) $item['parent_id'];

            $childrenByParent[$key][] = $item;
        }

        $visited = [];

        $build = function (string $parentKey) use (
            &$build,
            &$visited,
            $childrenByParent
        ): array {
            $nodes = [];

            foreach ($childrenByParent[$parentKey] ?? [] as $item) {
                $id = (int) $item['id'];

                if (isset($visited[$id])) {
                    continue;
                }

                $visited[$id] = true;
                $item['children'] = $build((string) $id);
                $nodes[] = $item;
            }

            return $nodes;
        };

        return $build('root');
    }

    /**
     * @param  array<int, array{id: int, parent_id: int|null, name: string}>  $items
     * @return array<int, array{id: int, label: string}>
     */
    private function buildParentOptions(array $items): array
    {
        $ids = array_fill_keys(
            array_map(static fn (array $item): int => $item['id'], $items),
            true
        );
        $childrenByParent = [];

        foreach ($items as $item) {
            $parentId = $item['parent_id'];
            $key = $parentId === null || ! isset($ids[$parentId])
                ? 'root'
                : (string) $parentId;

            $childrenByParent[$key][] = $item;
        }

        $options = [];
        $visited = [];

        $walk = function (string $parentKey, int $depth = 0) use (
            &$walk,
            &$options,
            &$visited,
            $childrenByParent
        ): void {
            foreach ($childrenByParent[$parentKey] ?? [] as $item) {
                $id = $item['id'];

                if (isset($visited[$id])) {
                    continue;
                }

                $visited[$id] = true;
                $options[] = [
                    'id' => $id,
                    'label' => str_repeat('— ', $depth).$item['name'],
                ];

                $walk((string) $id, $depth + 1);
            }
        };

        $walk('root');

        // Keep corrupted/orphaned records selectable without allowing recursion.
        foreach ($items as $item) {
            if (! isset($visited[$item['id']])) {
                $options[] = [
                    'id' => $item['id'],
                    'label' => $item['name'],
                ];
            }
        }

        return $options;
    }

    /**
     * @param  array<int, array{id: int, parent_id: int|null, name: string}>  $items
     * @return array<int, true>
     */
    private function categoryAndDescendantIds(array $items, int $categoryId): array
    {
        $childrenByParent = [];

        foreach ($items as $item) {
            if ($item['parent_id'] !== null) {
                $childrenByParent[$item['parent_id']][] = $item['id'];
            }
        }

        $excluded = [];
        $queue = [$categoryId];

        while ($queue !== []) {
            $currentId = array_shift($queue);

            if (isset($excluded[$currentId])) {
                continue;
            }

            $excluded[$currentId] = true;

            foreach ($childrenByParent[$currentId] ?? [] as $childId) {
                $queue[] = $childId;
            }
        }

        return $excluded;
    }
}
