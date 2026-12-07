<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Enums\CouponType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Coupon\StoreCouponRequest;
use App\Http\Requests\Admin\Coupon\UpdateCouponRequest;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Product;
use App\Services\Coupon\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class CouponController extends Controller
{
    public function __construct(
        private readonly CouponService $couponService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->input('search'),
            'type' => $request->input('type'),
            'status' => $request->input('status'),
        ];

        $coupons = $this->couponService->paginate($filters, 20);

        $counts = [
            'total' => Coupon::count(),
            'active' => Coupon::active()->count(),
            'expired' => Coupon::whereNotNull('expires_at')->where('expires_at', '<', now())->count(),
            'total_usages' => CouponUsage::count(),
        ];

        return view('admin::coupons.index', compact('coupons', 'counts', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $coupon = new Coupon([
            'type' => CouponType::Percentage,
            'amount' => 0.00,
            'target_type' => 'all',
            'exclude_sale_items' => false,
            'allow_on_combos' => false,
            'allow_on_preorders' => false,
            'individual_use_only' => false,
            'usage_limit_per_user' => 1,
            'is_active' => true,
        ]);

        $selectedProducts = collect();

        return view('admin::coupons.create', compact('coupon', 'categories', 'selectedProducts'));
    }

    public function store(StoreCouponRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user('admin')?->id;

        $coupon = $this->couponService->create($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$coupon->code}' created successfully.");
    }

    public function edit(Coupon $coupon): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $selectedProducts = collect();
        if ($coupon->target_type === 'product' && ! empty($coupon->target_ids)) {
            $selectedProducts = Product::query()
                ->whereIn('id', (array) $coupon->target_ids)
                ->get(['id', 'name', 'price']);
        }

        return view('admin::coupons.edit', compact('coupon', 'categories', 'selectedProducts'));
    }

    public function update(UpdateCouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $this->couponService->update($coupon, $request->validated());

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$coupon->code}' updated successfully.");
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $this->couponService->delete($coupon);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$code}' deleted successfully.");
    }

    public function toggleStatus(Request $request, Coupon $coupon): JsonResponse|RedirectResponse
    {
        $isActive = $this->couponService->toggleActive($coupon);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $isActive,
                'message' => $isActive ? 'Coupon activated.' : 'Coupon deactivated.',
            ]);
        }

        return back()->with('success', $isActive ? 'Coupon activated.' : 'Coupon deactivated.');
    }

    public function usages(Coupon $coupon): View
    {
        $usages = $coupon->usages()
            ->with([
                'order:id,order_number,status,grand_total,created_at',
                'customer:id,name,email,phone',
            ])
            ->orderByDesc('id')
            ->paginate(25);

        return view('admin::coupons.usages', compact('coupon', 'usages'));
    }

    public function productOptions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $products = Product::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            })
            ->orderBy('id', 'desc')
            ->limit(25)
            ->get(['id', 'name', 'price', 'sku']);

        return response()->json([
            'results' => $products->map(fn (Product $p): array => [
                'id' => $p->id,
                'text' => "{$p->name} (৳" . number_format((float) $p->price, 2) . ($p->sku ? " - SKU: {$p->sku}" : '') . ")",
            ]),
        ]);
    }

    public function customerOptions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $customers = Customer::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })
            ->orderBy('id', 'desc')
            ->limit(25)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'results' => $customers->map(fn (Customer $c): array => [
                'id' => $c->id,
                'text' => "{$c->name} ({$c->phone}" . ($c->email ? " | {$c->email}" : '') . ")",
            ]),
        ]);
    }
}
