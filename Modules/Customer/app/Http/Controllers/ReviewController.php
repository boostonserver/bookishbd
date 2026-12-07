<?php

namespace Modules\Customer\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Customer\Http\Requests\StoreReviewRequest;

final class ReviewController
{
    public function index(Request $request): View
    {
        $reviews = $request->user('customer')
            ->reviews()
            ->with('product.primaryImage')
            ->paginate(20)
            ->withQueryString();

        return view('customer::reviews.index', compact('reviews'));
    }

    public function store(StoreReviewRequest $request, Product $product): mixed
    {
        $customer = $request->user('customer');

        $orderItem = OrderItem::query()
            ->where('product_id', $product->getKey())
            ->whereHas('order', fn ($query) => $query->where('customer_id', $customer->getKey()))
            ->latest('id')
            ->first();

        $customer->reviews()->updateOrCreate(
            ['product_id' => $product->getKey()],
            [
                ...$request->validated(),
                'order_item_id' => $orderItem?->getKey(),
                'status' => 'pending',
                'is_verified_purchase' => $orderItem !== null,
                'published_at' => null,
            ],
        );

        $message = 'ধন্যবাদ! আপনার রিভিউটি সফলভাবে জমা হয়েছে। অ্যাডমিনের অনুমোদনের পর এটি প্রদর্শিত হবে।';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, string $reviewPublicId): RedirectResponse
    {
        /** @var ProductReview $review */
        $review = $request->user('customer')
            ->reviews()
            ->where('public_id', $reviewPublicId)
            ->firstOrFail();

        $product = $review->product;
        $review->delete();
        $product?->recalculateRating();

        return back()->with('status', 'Review removed.');
    }
}
