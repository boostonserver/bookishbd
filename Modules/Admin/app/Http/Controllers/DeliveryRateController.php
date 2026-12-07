<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeliveryRate\StoreDeliveryRateRequest;
use App\Http\Requests\Admin\DeliveryRate\UpdateDeliveryRateRequest;
use App\Models\DeliveryZoneRule;
use App\Services\Orders\DeliveryRateService;
use Database\Seeders\DeliveryZoneRuleSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

final class DeliveryRateController extends Controller
{
    public function __construct(private readonly DeliveryRateService $deliveryRates)
    {
    }

    public function index(): View
    {
        $rules = DeliveryZoneRule::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeMode = \App\Models\Setting::query()
            ->where('key', 'delivery_calculation_mode')
            ->value('value') ?? 'custom';

        $subAreaKeywords = \App\Models\Setting::query()
            ->where('key', 'delivery_sub_area_keywords')
            ->value('value');

        if ($subAreaKeywords === null) {
            $subAreaKeywords = 'savar, সাভার, gazipur, গাজীপুর, keraniganj, কেরানীগঞ্জ, tongi, টঙ্গী, narayanganj, নারায়ণগঞ্জ, dhamrai, ধামরাই, ashulia, আশুলিয়া, hemayetpur, হেমায়েতপুর, rupganj, রূপগঞ্জ';
        }

        return view('admin::delivery-rates.index', [
            'rules' => $rules,
            'activeMode' => $activeMode,
            'subAreaKeywords' => $subAreaKeywords,
        ]);
    }

    public function updateMode(\Illuminate\Http\Request $request): RedirectResponse
    {
        $mode = $request->input('mode', 'custom');
        if (! in_array($mode, ['primary', 'custom'], true)) {
            $mode = 'custom';
        }

        \App\Models\Setting::query()->updateOrCreate(
            ['key' => 'delivery_calculation_mode'],
            [
                'group' => 'shipping',
                'value' => $mode,
                'type' => 'text',
                'is_public' => true,
            ]
        );

        $this->clearDeliveryCache();

        $modeName = $mode === 'primary' 
            ? 'প্রাইমারি রুল (সর্বোচ্চ ওজনের ১টি বইয়ের চার্জ, বাকি সব মাইনাস)' 
            : 'কাস্টম রুল (ওজন ভিত্তিক ক্রমবর্ধন চার্ট)';

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', "সক্রিয় ডেলিভারি হিসাব পদ্ধতি পরিবর্তন করা হয়েছে: {$modeName}");
    }

    public function updateSubAreas(\Illuminate\Http\Request $request): RedirectResponse
    {
        $keywords = trim((string) $request->input('sub_area_keywords', ''));

        \App\Models\Setting::query()->updateOrCreate(
            ['key' => 'delivery_sub_area_keywords'],
            [
                'group' => 'shipping',
                'value' => $keywords,
                'type' => 'text',
                'is_public' => true,
            ]
        );

        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'গ্লোবাল ঢাকা সাব-এরিয়া এলাকা কিওয়ার্ড সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    public function create(): View
    {
        return view('admin::delivery-rates.create', [
            'rule' => new DeliveryZoneRule([
                'base_weight_grams' => 1000,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(StoreDeliveryRateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        DeliveryZoneRule::query()->create($data);
        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'ডেলিভারি জোন রুল সফলভাবে তৈরি হয়েছে।');
    }

    public function edit(DeliveryZoneRule $deliveryRate): View
    {
        return view('admin::delivery-rates.edit', [
            'rule' => $deliveryRate,
        ]);
    }

    public function update(UpdateDeliveryRateRequest $request, DeliveryZoneRule $deliveryRate): RedirectResponse
    {
        $data = $request->validated();
        $deliveryRate->update($data);
        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'ডেলিভারি জোন রুল সফলভাবে আপডেট হয়েছে।');
    }

    public function destroy(DeliveryZoneRule $deliveryRate): RedirectResponse
    {
        $deliveryRate->delete();
        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'ডেলিভারি রুল মুছে ফেলা হয়েছে।');
    }

    public function toggleStatus(DeliveryZoneRule $deliveryRate): RedirectResponse
    {
        $deliveryRate->update([
            'is_active' => ! $deliveryRate->is_active,
        ]);
        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'স্ট্যাটাস সফলভাবে পরিবর্তন হয়েছে।');
    }

    public function resetDefaults(): RedirectResponse
    {
        (new DeliveryZoneRuleSeeder())->run();
        $this->clearDeliveryCache();

        return redirect()->route('admin.delivery-rates.index')
            ->with('success', 'সকল ডেলিভারি জোন ও মেথড রুল অফিসিয়াল ডিফল্ট চার্ট অনুযায়ী রিসেট করা হয়েছে।');
    }

    private function clearDeliveryCache(): void
    {
        Cache::flush();
        $this->deliveryRates->clearCache();
    }
}
