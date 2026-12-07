<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Offer;
use App\Models\Publisher;
use App\Services\Menu\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(
        private readonly MenuService $menuService
    ) {
    }

    public function index(Request $request): View
    {
        $menus = Menu::query()->orderBy('id')->get();

        $selectedMenuId = $request->query('menu_id');
        $selectedMenu = null;

        if ($selectedMenuId) {
            $selectedMenu = $menus->firstWhere('id', (int) $selectedMenuId);
        }

        if (! $selectedMenu) {
            $selectedMenu = $menus->firstWhere('location', 'primary_header') ?: $menus->first();
        }

        if ($selectedMenu) {
            $selectedMenu->load([
                'rootItems' => function ($query): void {
                    $query->with([
                        'allChildren' => function ($subQuery): void {
                            $subQuery->with('allChildren');
                        },
                    ]);
                },
            ]);
        }

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $authors = Author::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(100)
            ->get(['id', 'name', 'name_bn', 'slug']);

        $publishers = Publisher::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(100)
            ->get(['id', 'name']);

        $offers = Offer::query()
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get(['id', 'name', 'slug']);

        $systemPages = [
            ['title' => 'হোম পেজ', 'url' => '/', 'type' => 'page'],
            ['title' => 'বইয়ের বিষয় ও ক্যাটাগরি', 'url' => '/categories', 'type' => 'page'],
            ['title' => 'জনপ্রিয় লেখকগণ', 'url' => '/authors', 'type' => 'page'],
            ['title' => 'প্রকাশনীসমূহ', 'url' => '/publishers', 'type' => 'page'],
            ['title' => 'আজকের অফার', 'url' => '/offers', 'type' => 'offer', 'icon' => '🔥'],
            ['title' => 'প্রি-অর্ডার বইসমূহ', 'url' => '/pre-orders', 'type' => 'page', 'icon' => '⚡'],
            ['title' => 'অর্ডার ট্র্যাক করুন', 'url' => '/orders/track-order', 'type' => 'page'],
            ['title' => 'সকল বইয়ের তালিকা', 'url' => '/products', 'type' => 'page'],
            ['title' => 'শপিং ব্যাগ / কার্ট', 'url' => '/cart', 'type' => 'page'],
        ];

        return view('admin::appearance.menus.index', compact(
            'menus',
            'selectedMenu',
            'categories',
            'authors',
            'publishers',
            'offers',
            'systemPages'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:60'],
        ]);

        if (! empty($validated['location'])) {
            // Remove location from existing menu if reassigning
            Menu::query()->where('location', $validated['location'])->update(['location' => null]);
        }

        $menu = Menu::query()->create([
            'name' => $validated['name'],
            'location' => $validated['location'] ?: null,
            'is_active' => true,
        ]);

        $this->menuService->clearCache();

        return redirect()->route('admin.appearance.menus.index', ['menu_id' => $menu->id])
            ->with('success', 'নতুন মেনু "' . $menu->name . '" সফলভাবে তৈরি হয়েছে।');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $newLocation = $validated['location'] ?: null;

        if ($newLocation && $newLocation !== $menu->location) {
            Menu::query()->where('location', $newLocation)->where('id', '!=', $menu->id)->update(['location' => null]);
        }

        $menu->update([
            'name' => $validated['name'],
            'location' => $newLocation,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->menuService->clearCache();

        return back()->with('success', 'মেনুর প্রাথমিক তথ্য সফলভাবে আপডেট হয়েছে।');
    }

    public function saveStructure(Request $request, Menu $menu): JsonResponse|RedirectResponse
    {
        $items = $request->input('items', []);

        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }

        $this->menuService->saveMenuTree($menu, $items);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'মেনু স্ট্রাকচার সফলভাবে সংরক্ষিত হয়েছে।',
            ]);
        }

        return back()->with('success', 'মেনু স্ট্রাকচার ও সাব-মেনু সফলভাবে সংরক্ষিত হয়েছে।');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $location = $menu->location;
        $name = $menu->name;
        $menu->delete();

        $this->menuService->clearCache($location);

        return redirect()->route('admin.appearance.menus.index')
            ->with('success', 'মেনু "' . $name . '" সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
