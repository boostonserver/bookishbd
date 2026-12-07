<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\CategoryCatalogRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\Product\ProductService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
        protected ProductService $productService
    ) {
    }

    /**
     * Handle the incoming request.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $filter = (string) $request->input('filter', 'all');

        $categories = $this->categoryService->activeTree();

        $categoryBookCounts = Cache::remember('storefront:categories:published_counts:v1', now()->addMinutes(10), static function (): array {
            return Category::query()
                ->where('is_active', true)
                ->withCount(['products as published_products_count' => static fn ($q) => $q->published()])
                ->pluck('published_products_count', 'id')
                ->map(static fn ($count): int => (int) $count)
                ->all();
        });

        return view('categories.index', compact('categories', 'categoryBookCounts', 'search', 'filter'));
    }

    public function show(
        CategoryCatalogRequest $request,
        Category $category
    ): View {
        $catalog = $this->categoryService->storefrontCatalogContext(
            $category,
            $request->subcategorySlug()
        );

        $filters = $request->catalogFilters();
        $products = $this->productService->paginateCategoryProducts(
            $catalog['category_ids'],
            $filters,
            $request->perPage()
        );

        $priceBounds = $this->productService->categoryPriceBounds(
            $catalog['category_ids']
        );

        $productSections = $this->buildProductSections(
            $products,
            $catalog
        );

        $featuredCombos = app(\App\Services\Offer\StorefrontOfferService::class)->forCategory((int) $category->id);

        return view('categories.show', [
            'category' => $catalog['category'],
            'parentCategory' => $catalog['parent_category'] ?? null,
            'subcategories' => $catalog['subcategories'],
            'selectedSubcategory' => $catalog['selected_subcategory'],
            'rootCategories' => $catalog['root_categories'] ?? [],
            'products' => $products,
            'productSections' => $productSections,
            'priceBounds' => $priceBounds,
            'filters' => $filters,
            'featuredCombos' => $featuredCombos,
        ]);
    }

    /**
     * Group only the current paginator page. This keeps the query bounded and
     * avoids loading an entire category catalog into memory.
     *
     * @param  array<string, mixed>  $catalog
     * @return array<int, array{id: int|string, name: string, slug: string|null, products: Collection<int, Product>}>
     */
    private function buildProductSections(
        LengthAwarePaginator $products,
        array $catalog
    ): array {
        /** @var array<int, int> $sectionMap */
        $sectionMap = $catalog['section_map'];

        $grouped = $products->getCollection()->groupBy(
            static function (Product $product) use ($sectionMap): int|string {
                foreach ($product->categories as $productCategory) {
                    $categoryId = (int) $productCategory->getKey();

                    if (isset($sectionMap[$categoryId])) {
                        return $sectionMap[$categoryId];
                    }
                }

                return 'general';
            }
        );

        $sections = [];

        foreach ($catalog['section_nodes'] as $sectionNode) {
            $sectionProducts = $grouped->get((int) $sectionNode['id'], collect());

            if ($sectionProducts->isEmpty()) {
                continue;
            }

            $sections[] = [
                'id' => (int) $sectionNode['id'],
                'name' => (string) $sectionNode['name'],
                'slug' => (string) $sectionNode['slug'],
                'products' => $sectionProducts->values(),
            ];
        }

        $generalProducts = $grouped->get('general', collect());

        if ($generalProducts->isNotEmpty()) {
            $sections[] = [
                'id' => 'general',
                'name' => $catalog['selected_subcategory']['name']
                    ?? $catalog['category']['name'],
                'slug' => null,
                'products' => $generalProducts->values(),
            ];
        }

        return $sections;
    }
}
