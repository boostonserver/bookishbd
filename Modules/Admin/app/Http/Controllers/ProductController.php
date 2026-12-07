<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Product\IndexProductRequest;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(IndexProductRequest $request): View
    {
        $this->authorize('viewAny', Product::class);

        app(\App\Services\PreOrder\PreOrderService::class)->releaseExpiredThrottled();

        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? 20);
        $filters = [
            'search' => $validated['search'] ?? null,
            'status' => $validated['status'] ?? null,
            'type' => $validated['type'] ?? null,
            'stock' => $validated['stock'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'featured' => $validated['featured'] ?? null,
            'pre_order' => $validated['pre_order'] ?? null,
            'sort' => $validated['sort'] ?? 'newest',
        ];

        $metrics = (array) \Illuminate\Support\Facades\DB::table('products')
            ->whereNull('deleted_at')
            ->selectRaw("
                COUNT(*) as total,
                COUNT(CASE WHEN is_featured = 1 THEN 1 END) as featured,
                COUNT(CASE WHEN status = 'active' THEN 1 END) as active,
                COUNT(CASE WHEN status = 'draft' THEN 1 END) as draft,
                COUNT(CASE WHEN status = 'inactive' THEN 1 END) as inactive,
                COUNT(CASE WHEN status = 'archived' THEN 1 END) as archived,
                COUNT(CASE WHEN track_inventory = 0 OR stock_quantity > 0 OR allow_backorder = 1 THEN 1 END) as in_stock,
                COUNT(CASE WHEN track_inventory = 1 AND stock_quantity <= 0 AND allow_backorder = 0 THEN 1 END) as out_of_stock,
                COUNT(CASE WHEN track_inventory = 1 AND stock_quantity > 0 AND stock_quantity <= low_stock_threshold THEN 1 END) as low_stock
            ")
            ->first();

        $metrics['preorder'] = (int) \Illuminate\Support\Facades\DB::table('pre_order_configurations')
            ->join('products', 'products.id', '=', 'pre_order_configurations.product_id')
            ->whereNull('products.deleted_at')
            ->where('pre_order_configurations.status', '!=', \App\Enums\PreOrderStatus::Ended->value)
            ->count();

        return view('admin::products.index', [
            'products' => $this->productService->paginate($filters, $perPage),
            'filters' => $filters,
            'perPage' => $perPage,
            'metrics' => $metrics,
            ...$this->productService->formOptions(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('admin::products.create', [
            ...$this->productService->formOptions(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);
        $product = $this->productService->create($request->validated());

        return to_route('admin.products.edit', $product)
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('admin::products.edit', [
            'product' => $this->productService->loadForEdit($product),
            ...$this->productService->formOptions(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $product = $this->productService->update(
            $product,
            $request->validated()
        );

        return to_route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $this->productService->delete($product);

        return to_route('admin.products.index')
            ->with('success', 'Product moved to trash successfully.');
    }

    public function bulkAction(\Illuminate\Http\Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:active,draft,inactive,archived,delete,feature,unfeature'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:products,id'],
            'captcha_answer' => ['nullable', 'string'],
            'captcha_expected' => ['nullable', 'string'],
        ]);

        $action = $validated['action'];
        $ids = $validated['ids'];
        $count = count($ids);

        if ($action === 'delete') {
            $this->authorize('delete', Product::class);

            $answer = trim((string) ($validated['captcha_answer'] ?? ''));
            $expected = trim((string) ($validated['captcha_expected'] ?? ''));
            if ($expected !== '' && $answer !== $expected) {
                return back()->with('error', 'নিরাপত্তা ক্যাপচা সঠিক হয়নি! ডিলিট বাতিল করা হয়েছে।');
            }

            Product::whereIn('id', $ids)->delete();
            $this->productService->clearCache();
            $message = "{$count}টি বই/পণ্য সফলভাবে ডিলিট করা হয়েছে।";
        } elseif ($action === 'feature') {
            $this->authorize('update', Product::class);
            Product::whereIn('id', $ids)->update(['is_featured' => true]);
            $this->productService->clearCache();
            $message = "{$count}টি বই/পণ্য সফলভাবে ফিচার্ড (Featured) করা হয়েছে।";
        } elseif ($action === 'unfeature') {
            $this->authorize('update', Product::class);
            Product::whereIn('id', $ids)->update(['is_featured' => false]);
            $this->productService->clearCache();
            $message = "{$count}টি বই/পণ্য ফিচার্ড তালিকা থেকে বাদ দেওয়া হয়েছে।";
        } else {
            $this->authorize('update', Product::class);
            Product::whereIn('id', $ids)->update(['status' => $action]);
            $this->productService->clearCache();
            $actionLabel = match ($action) {
                'active' => 'সক্রিয় (Active)',
                'draft' => 'খসড়া (Draft)',
                'inactive' => 'নিষ্ক্রিয় (Inactive)',
                'archived' => 'আর্কাইভ (Archived)',
                default => $action,
            };
            $message = "{$count}টি বই/পণ্যের স্ট্যাটাস সফলভাবে '{$actionLabel}' করা হয়েছে।";
        }

        return to_route('admin.products.index')
            ->with('success', $message);
    }

    public function toggleFeatured(Product $product): \Illuminate\Http\JsonResponse
    {
        $this->authorize('update', Product::class);

        $product->is_featured = ! (bool) $product->is_featured;
        $product->save();

        $this->productService->clearCache();

        return response()->json([
            'success' => true,
            'is_featured' => (bool) $product->is_featured,
            'message' => $product->is_featured
                ? "'{$product->name}' সফলভাবে ফিচার্ড করা হয়েছে।"
                : "'{$product->name}' ফিচার্ড তালিকা থেকে বাদ দেওয়া হয়েছে।",
        ]);
    }
}
