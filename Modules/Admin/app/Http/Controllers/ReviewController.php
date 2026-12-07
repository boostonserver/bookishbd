<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');
        $rating = $request->query('rating');

        $counts = [
            'all' => ProductReview::count(),
            'pending' => ProductReview::where('status', 'pending')->count(),
            'approved' => ProductReview::where('status', 'approved')->count(),
            'rejected' => ProductReview::where('status', 'rejected')->count(),
            'avg_rating' => round((float) (ProductReview::where('status', 'approved')->avg('rating') ?: 0), 2),
        ];

        $query = ProductReview::query()
            ->with(['customer', 'product.primaryImage']);

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($rating && is_numeric($rating) && (int) $rating >= 1 && (int) $rating <= 5) {
            $query->where('rating', (int) $rating);
        }

        if (filled($search)) {
            $search = trim((string) $search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $reviews = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin::reviews.index', compact('reviews', 'counts', 'status', 'search', 'rating'));
    }

    public function show(string $publicId): JsonResponse
    {
        $review = ProductReview::query()
            ->with(['customer', 'product.primaryImage'])
            ->where('public_id', $publicId)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'review' => [
                'id' => $review->id,
                'public_id' => $review->public_id,
                'rating' => $review->rating,
                'title' => $review->title,
                'body' => $review->body,
                'status' => $review->status,
                'is_verified_purchase' => (bool) $review->is_verified_purchase,
                'created_at' => $review->created_at?->format('d M Y, h:i A'),
                'customer' => [
                    'name' => $review->customer?->name ?: 'Unknown Customer',
                    'email' => $review->customer?->email ?: 'N/A',
                    'phone' => $review->customer?->phone ?: 'N/A',
                    'avatar' => $review->customer?->photo_url ?: null,
                ],
                'product' => [
                    'id' => $review->product?->id,
                    'name' => $review->product?->name ?: 'Deleted Product',
                    'slug' => $review->product?->slug,
                    'price' => $review->product?->price,
                    'image' => $review->product?->primaryImage?->image_url ?? asset('images/placeholder-product.png'),
                ],
            ],
        ]);
    }

    public function update(Request $request, string $publicId): RedirectResponse
    {
        $review = ProductReview::where('public_id', $publicId)->firstOrFail();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ]);

        if ($validated['status'] === 'approved' && $review->published_at === null) {
            $validated['published_at'] = now();
        }

        $review->update($validated);
        $review->product?->recalculateRating();

        return back()->with('success', 'Review updated successfully.');
    }

    public function approve(string $publicId): RedirectResponse
    {
        $review = ProductReview::where('public_id', $publicId)->firstOrFail();

        $review->update([
            'status' => 'approved',
            'published_at' => $review->published_at ?? now(),
        ]);

        $review->product?->recalculateRating();

        return back()->with('success', 'Review approved successfully and is now visible on storefront.');
    }

    public function reject(string $publicId): RedirectResponse
    {
        $review = ProductReview::where('public_id', $publicId)->firstOrFail();

        $review->update([
            'status' => 'rejected',
        ]);

        $review->product?->recalculateRating();

        return back()->with('success', 'Review rejected successfully.');
    }

    public function destroy(string $publicId): RedirectResponse
    {
        $review = ProductReview::where('public_id', $publicId)->firstOrFail();
        $product = $review->product;
        $review->delete();
        $product?->recalculateRating();

        return back()->with('success', 'Review deleted successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:approve,reject,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:product_reviews,id'],
        ]);

        $action = $validated['action'];
        $ids = $validated['ids'];
        $count = count($ids);
        $productIds = ProductReview::whereIn('id', $ids)->pluck('product_id')->filter()->unique();

        if ($action === 'delete') {
            ProductReview::whereIn('id', $ids)->delete();
            $message = "{$count} review(s) deleted successfully.";
        } elseif ($action === 'approve') {
            ProductReview::whereIn('id', $ids)->update([
                'status' => 'approved',
                'published_at' => now(),
            ]);
            $message = "{$count} review(s) approved successfully.";
        } elseif ($action === 'reject') {
            ProductReview::whereIn('id', $ids)->update([
                'status' => 'rejected',
            ]);
            $message = "{$count} review(s) rejected successfully.";
        }

        foreach ($productIds as $prodId) {
            Product::find($prodId)?->recalculateRating();
        }

        return back()->with('success', $message ?? 'Bulk action completed successfully.');
    }
}
