<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Offer\IndexOfferRequest;
use App\Http\Requests\Admin\Offer\SearchOfferProductRequest;
use App\Http\Requests\Admin\Offer\StoreOfferRequest;
use App\Http\Requests\Admin\Offer\UpdateOfferRequest;
use App\Models\Offer;
use App\Services\Offer\OfferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class OfferController extends Controller
{
    public function __construct(
        private readonly OfferService $offers
    ) {}

    public function index(IndexOfferRequest $request): View
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? 20);
        $filters = [
            'search' => $validated['search'] ?? null,
            'kind' => $validated['kind'] ?? null,
            'status' => $validated['status'] ?? null,
            'availability' => $validated['availability'] ?? null,
        ];

        return view('admin::offers.index', [
            'offers' => $this->offers->paginate($filters, $perPage),
            'counts' => $this->offers->dashboardCounts(),
            'filters' => $filters,
            'perPage' => $perPage,
            ...$this->offers->formOptions(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Offer::class);

        return view('admin::offers.create', [
            'selectedProducts' => $this->offers->selectedProducts(
                extraProductIds: $this->oldSelectedProductIds()
            ),
            'offer' => new Offer([
                'status' => 'active',
                'kind' => 'special_discount',
                'discount_method' => 'percentage',
                'currency' => config('offers.default_currency', 'BDT'),
                'minimum_quantity' => 1,
                'priority' => 0,
            ]),
            ...$this->offers->formOptions(),
        ]);
    }

    public function store(StoreOfferRequest $request): RedirectResponse
    {
        $offer = $this->offers->create($request->validated());

        return to_route('admin.offers.edit', $offer)
            ->with('success', 'Offer created successfully.');
    }

    public function edit(Offer $offer): View
    {
        $this->authorize('update', $offer);

        $offer = $this->offers->loadForEdit($offer);

        return view('admin::offers.edit', [
            'offer' => $offer,
            'selectedProducts' => $this->offers->selectedProducts(
                $offer,
                $this->oldSelectedProductIds()
            ),
            ...$this->offers->formOptions(),
        ]);
    }

    public function update(
        UpdateOfferRequest $request,
        Offer $offer
    ): RedirectResponse {
        $offer = $this->offers->update($offer, $request->validated());

        return to_route('admin.offers.edit', $offer)
            ->with('success', 'Offer updated successfully.');
    }

    public function productOptions(
        SearchOfferProductRequest $request
    ): JsonResponse {
        $validated = $request->validated();
        $products = $this->offers->productOptions(
            $validated['q'] ?? null,
            $validated['currency'] ?? null
        );

        return response()->json([
            'results' => $products->getCollection()
                ->map(function ($product): array {
                    $hasDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
                    $regularPrice = (float) ($product->compare_at_price ?: $product->price);
                    $salePrice = (float) $product->price;

                    $priceText = $hasDiscount
                        ? sprintf('Regular: %s %s (Sale: %s)', $product->currency, number_format($regularPrice, 2), number_format($salePrice, 2))
                        : sprintf('Regular: %s %s', $product->currency, number_format($regularPrice, 2));

                    $isPreOrder = $product->preOrderConfiguration?->status && $product->preOrderConfiguration->status !== \App\Enums\PreOrderStatus::Ended;
                    $preOrderBadge = $isPreOrder ? ' [⚠️ প্রি-অর্ডার]' : '';
                    $stockText = $isPreOrder ? 'সীমাহীন' : ($product->track_inventory ? 'মজুদ: ' . $product->stock_quantity . 'টি' : 'ইন-স্টক');

                    return [
                        'id' => $product->getKey(),
                        'text' => sprintf('%s%s · %s · %s · [%s]', $product->name, $preOrderBadge, $product->sku, $priceText, $stockText),
                    ];
                })
                ->values(),
            'pagination' => [
                'more' => $products->hasMorePages(),
            ],
        ]);
    }

    /** @return array<int, int|string> */
    private function oldSelectedProductIds(): array
    {
        return collect(old('product_ids', []))
            ->merge(
                collect(old('combo_items', []))
                    ->filter(fn (mixed $item): bool => is_array($item))
                    ->pluck('product_id')
            )
            ->filter()
            ->values()
            ->all();
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $this->authorize('delete', $offer);
        $this->offers->delete($offer);

        return to_route('admin.offers.index')
            ->with('success', 'Offer moved to trash successfully.');
    }

    public function bulkAction(\Illuminate\Http\Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:active,draft,inactive,archived,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:offers,id'],
        ]);

        $action = $validated['action'];
        $ids = $validated['ids'];
        $count = count($ids);

        if ($action === 'delete') {
            $this->authorize('delete', Offer::class);
            Offer::whereIn('id', $ids)->delete();
            $message = "{$count}টি অফার সফলভাবে ডিলিট করা হয়েছে।";
        } else {
            $this->authorize('update', Offer::class);
            Offer::whereIn('id', $ids)->update(['status' => $action]);
            $actionLabel = match ($action) {
                'active' => 'সক্রিয় (Active)',
                'draft' => 'খসড়া (Draft)',
                'inactive' => 'নিষ্ক্রিয় (Inactive)',
                'archived' => 'আর্কাইভ (Archived)',
                default => $action,
            };
            $message = "{$count}টি অফারের স্ট্যাটাস সফলভাবে '{$actionLabel}' করা হয়েছে।";
        }

        return to_route('admin.offers.index')
            ->with('success', $message);
    }
}
