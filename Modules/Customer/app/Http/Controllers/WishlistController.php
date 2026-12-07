<?php

namespace Modules\Customer\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class WishlistController
{
    public function index(Request $request): View
    {
        $products = $request->user('customer')
            ->wishlistProducts()
            ->published()
            ->with(['primaryImage', 'authors:id,name,name_bn,slug', 'categories:id,name,slug'])
            ->paginate(24)
            ->withQueryString();

        return view('customer::wishlist.index', compact('products'));
    }

    public function store(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'unauthenticated',
                    'message' => 'পছন্দ তালিকায় যুক্ত করতে দয়া করে লগইন করুন।',
                    'login_url' => route('customer.login'),
                ], 401);
            }

            return redirect()->guest(route('customer.login'))
                ->with('warning', 'পছন্দ তালিকায় যুক্ত করতে অনুগ্রহ করে লগইন করুন।');
        }

        $customer->wishlistProducts()->syncWithoutDetaching([$product->getKey()]);
        $count = $customer->wishlistProducts()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'in_wishlist' => true,
                'count' => $count,
                'message' => 'পণ্যটি আপনার পছন্দ তালিকায় যুক্ত করা হয়েছে।',
            ]);
        }

        return back()->with('status', 'Product added to your wishlist.');
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'unauthenticated',
                    'message' => 'অনুগ্রহ করে লগইন করুন।',
                    'login_url' => route('customer.login'),
                ], 401);
            }

            return redirect()->guest(route('customer.login'));
        }

        $customer->wishlistProducts()->detach($product->getKey());
        $count = $customer->wishlistProducts()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'in_wishlist' => false,
                'count' => $count,
                'message' => 'পণ্যটি পছন্দ তালিকা থেকে সরানো হয়েছে।',
            ]);
        }

        return back()->with('status', 'Product removed from your wishlist.');
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'unauthenticated',
                    'message' => 'পছন্দ তালিকায় যুক্ত করতে দয়া করে লগইন করুন।',
                    'login_url' => route('customer.login'),
                ], 401);
            }

            return redirect()->guest(route('customer.login'))
                ->with('warning', 'পছন্দ তালিকায় যুক্ত করতে অনুগ্রহ করে লগইন করুন।');
        }

        $exists = $customer->wishlistProducts()->where('product_id', $product->getKey())->exists();

        if ($exists) {
            $customer->wishlistProducts()->detach($product->getKey());
            $inWishlist = false;
            $message = 'পণ্যটি পছন্দ তালিকা থেকে সরানো হয়েছে।';
        } else {
            $customer->wishlistProducts()->syncWithoutDetaching([$product->getKey()]);
            $inWishlist = true;
            $message = 'পণ্যটি আপনার পছন্দ তালিকায় যুক্ত করা হয়েছে।';
        }

        $count = $customer->wishlistProducts()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'in_wishlist' => $inWishlist,
                'count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
