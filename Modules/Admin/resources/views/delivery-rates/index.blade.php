@extends('adminlte::page')
@section('title', 'ডেলিভারি চার্জ ও জোন কনফিগারেশন')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
    <div>
        <h1 class="mb-1 font-weight-bold text-dark" style="font-size: 22px;">
            <i class="fas fa-shipping-fast text-primary mr-2"></i>স্বয়ংক্রিয় ওজন ও জোনভিত্তিক ডেলিভারি সিস্টেম
        </h1>
        <p class="text-muted mb-0 small">
            Dynamic Weight & Zone Delivery Rate Engine (Inside Dhaka, Sub-Area & Outside Dhaka Rules)
        </p>
    </div>
    <div class="d-flex align-items-center mt-2 mt-md-0">
        <button type="button" class="btn btn-info btn-sm shadow-sm px-3 mr-2 font-weight-bold" data-toggle="modal" data-target="#deliveryCalculationGuideModal">
            <i class="fas fa-question-circle mr-1"></i> কীভাবে হিসাব হয়? (ডেলিভারি গাইডলাইন)
        </button>
        <form action="{{ route('admin.delivery-rates.reset-defaults') }}" method="POST" class="d-inline mr-2" onsubmit="return confirm('অফিসিয়াল ডিফল্ট রেট চার্টে রিসেট করতে চান? (Inside Dhaka 80/50, Sub-Area 100/60, Outside Dhaka 120/60)')">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm shadow-sm px-3">
                <i class="fas fa-undo-alt mr-1"></i> অফিসিয়াল চার্ট রিসেট
            </button>
        </form>
        @can('delivery-charge.create')
            <a href="{{ route('admin.delivery-rates.create') }}" class="btn btn-primary btn-sm shadow-sm px-3">
                <i class="fas fa-plus mr-1"></i> নতুন রুল যোগ করুন
            </a>
        @endcan
    </div>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 8px;">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Active Delivery Calculation Rule Switcher Card -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <span class="bg-primary text-white rounded-circle p-2 mr-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="fas fa-sliders-h" style="font-size: 14px;"></i>
            </span>
            <h5 class="mb-0 font-weight-bold text-dark" style="font-size: 16px;">
                কোন নিয়মে ডেলিভারি চার্জ হিসাব হবে? (সক্রিয় রুল নির্বাচন)
            </h5>
        </div>
        <span class="badge badge-pill badge-success px-3 py-2 mt-2 mt-md-0 font-weight-bold shadow-sm" style="font-size: 13px;">
            <i class="fas fa-check-circle mr-1"></i> বর্তমানে সক্রিয়: {{ $activeMode === 'primary' ? '১. প্রাইমারি রুল' : '২. কাস্টম রুল' }}
        </span>
    </div>
    <div class="card-body bg-light p-4">
        <form action="{{ route('admin.delivery-rates.update-mode') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Option 1: Primary Rule -->
                <div class="col-lg-6 col-md-12 mb-3">
                    <label class="delivery-mode-card card h-100 p-3 shadow-sm border mb-0 cursor-pointer {{ $activeMode === 'primary' ? 'active-mode-card' : 'bg-white' }}" style="border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <div class="d-flex align-items-start">
                            <div class="custom-radio-wrapper mr-3 mt-1">
                                <input type="radio" name="mode" value="primary" class="custom-mode-radio" @checked($activeMode === 'primary') onchange="this.form.submit()">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-dark" style="font-size: 16px;">১. প্রাইমারি রুল (Primary Rule)</strong>
                                    @if($activeMode === 'primary')
                                        <span class="badge badge-primary px-2.5 py-1 font-weight-bold"><i class="fas fa-check mr-1"></i> সক্রিয়</span>
                                    @endif
                                </div>
                                <div class="text-secondary small" style="line-height: 1.6;">
                                    <div class="mb-1"><span class="text-dark font-weight-bold">• ১টি বই:</span> বইটির ওজন অনুযায়ী চার্জ হবে।</div>
                                    <div class="mb-1"><span class="text-dark font-weight-bold">• একাধিক বই:</span> শুধু <strong>সর্বোচ্চ ওজনের ১টি বইয়ের চার্জ</strong> ধরা হবে, বাকি সব বইয়ের ডেলিভারি চার্জ সম্পূর্ণ <strong>মাইনাস/ফ্রি (০ টাকা)</strong>।</div>
                                    <div><span class="text-dark font-weight-bold">• অফার প্রায়োরিটি:</span> কম্বো বা প্রকাশনী অফারের ডেলিভারি চার্জ ১ম অগ্রাধিকার পাবে।</div>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Option 2: Custom Weight Rule -->
                <div class="col-lg-6 col-md-12 mb-3">
                    <label class="delivery-mode-card card h-100 p-3 shadow-sm border mb-0 cursor-pointer {{ $activeMode === 'custom' ? 'active-mode-card' : 'bg-white' }}" style="border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <div class="d-flex align-items-start">
                            <div class="custom-radio-wrapper mr-3 mt-1">
                                <input type="radio" name="mode" value="custom" class="custom-mode-radio" @checked($activeMode === 'custom') onchange="this.form.submit()">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-dark" style="font-size: 16px;">২. কাস্টম রুল (Custom Weight Chart)</strong>
                                    @if($activeMode === 'custom')
                                        <span class="badge badge-primary px-2.5 py-1 font-weight-bold"><i class="fas fa-check mr-1"></i> সক্রিয়</span>
                                    @endif
                                </div>
                                <div class="text-secondary small" style="line-height: 1.6;">
                                    <div class="mb-1"><span class="text-dark font-weight-bold">• ১ম কেজি বেস চার্জ:</span> ঢাকা ৮০/৫০, সাব-এরিয়া ১০০/৬০, বাইরে ১২০/৬০ টাকা।</div>
                                    <div class="mb-1"><span class="text-dark font-weight-bold">• অতিরিক্ত ওজন:</span> মোট ওজনে ১ম কেজির পর <strong>প্রতি অতিরিক্ত কেজিতে</strong> নির্ধারিত রেট (+২০ / +১৫ টাকা) বাড়বে।</div>
                                    <div><span class="text-dark font-weight-bold">• কাস্টমাইজেশন:</span> নিচের চার্ট থেকে যেকোনো রেট এডিট করা যাবে।</div>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="text-right mt-2">
                <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-4 shadow-sm" style="border-radius: 6px;">
                    <i class="fas fa-save mr-1"></i> নির্বাচিত রুল পরিবর্তন সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Clean Grouped 3-Zone Delivery Rate Cards -->
@php
    $groupedRules = $rules->groupBy('zone_code');
    $zonesConfig = [
        'inside_dhaka' => [
            'title' => '১. ঢাকা সিটি (Inside Dhaka)',
            'badge' => 'ঢাকা মেট্রোপলিটন এলাকা',
            'icon' => 'fas fa-city',
            'color' => 'primary',
            'bg_class' => 'bg-primary-soft',
        ],
        'dhaka_sub_area' => [
            'title' => '২. ঢাকা সাব-এরিয়া (Dhaka Sub-Area)',
            'badge' => 'সাভার, গাজীপুর, কেরানীগঞ্জ, টঙ্গী, নারায়ণগঞ্জ, ধামরাই, আশুলিয়া',
            'icon' => 'fas fa-map-marker-alt',
            'color' => 'info',
            'bg_class' => 'bg-info-soft',
        ],
        'outside_dhaka' => [
            'title' => '৩. ঢাকার বাইরে (Outside Dhaka)',
            'badge' => 'সারা বাংলাদেশ (সকল জেলা)',
            'icon' => 'fas fa-truck',
            'color' => 'success',
            'bg_class' => 'bg-success-soft',
        ],
    ];
@endphp

<div class="row">
    @foreach($zonesConfig as $zoneKey => $zMeta)
        @php
            $zoneRules = $groupedRules->get($zoneKey, collect());
        @endphp
        <div class="col-lg-4 col-md-12 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <span class="badge badge-{{ $zMeta['color'] }} p-2 mr-2 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px;">
                        <i class="{{ $zMeta['icon'] }}" style="font-size: 14px;"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark" style="font-size: 15px;">{{ $zMeta['title'] }}</h5>
                        <small class="text-muted d-block mt-0.5">{{ $zMeta['badge'] }}</small>
                    </div>
                </div>
                <div class="card-body p-3 bg-light">
                    @forelse($zoneRules as $rule)
                        <div class="bg-white p-3 mb-2.5 rounded shadow-2xs border d-flex justify-content-between align-items-center" style="border-radius: 8px !important;">
                            <div class="pr-2">
                                <div class="font-weight-bold mb-1" style="font-size: 14px;">
                                    @if(str_contains($rule->shipping_method, 'home'))
                                        <span class="text-dark"><i class="fas fa-home text-success mr-1.5"></i>হোম ডেলিভারি</span>
                                    @else
                                        <span class="text-dark"><i class="fas fa-box text-primary mr-1.5"></i>সুন্দরবন কুরিয়ার</span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    ১ম কেজি: <strong class="text-dark font-mono font-weight-bold" style="font-size: 14px;">৳ {{ number_format((float)$rule->base_charge, 0) }}</strong>
                                    <span class="mx-1">|</span> 
                                    +কেজি: <strong class="text-primary font-mono">+৳ {{ number_format((float)$rule->incremental_charge_per_kg, 0) }}</strong>
                                </div>
                            </div>
                            <div class="text-right pl-2 d-flex align-items-center">
                                @can('delivery-charge.update')
                                    <a href="{{ route('admin.delivery-rates.edit', $rule) }}" class="btn btn-sm btn-outline-primary shadow-none px-2.5 py-1 mr-1" style="border-radius: 6px; font-size: 12px;">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                @endcan
                                @can('delivery-charge.delete')
                                    <form action="{{ route('admin.delivery-rates.destroy', $rule) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই ডেলিভারি রুলটি ডিলিট করতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-none px-2 py-1" style="border-radius: 6px; font-size: 12px;" title="ডিলিট করুন">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3 small">কোনো মেথড পাওয়া যায়নি।</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Global Dhaka Sub-Area Keywords Management Card -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="badge badge-info p-2 mr-2.5 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px;">
                <i class="fas fa-map-marked-alt" style="font-size: 14px;"></i>
            </span>
            <div>
                <h5 class="mb-0 font-weight-bold text-dark" style="font-size: 16px;">
                    গ্লোবাল ঢাকা সাব-এরিয়া এলাকা কনফিগারেশন (Global Sub-Area Keywords)
                </h5>
                <small class="text-muted">চেকআউটে কাস্টমার এই এলাকাগুলোর যেকোনো নাম লিখলে স্বয়ংক্রিয়ভাবে "ঢাকা সাব-এরিয়া" রেট কার্যকর হবে</small>
            </div>
        </div>
    </div>
    <div class="card-body bg-light p-4">
        <form action="{{ route('admin.delivery-rates.update-sub-areas') }}" method="POST">
            @csrf
            
            <input type="hidden" id="sub_area_keywords" name="sub_area_keywords" value="{{ old('sub_area_keywords', $subAreaKeywords) }}">

            <!-- 1-Click Quick Sub-Area Badge Selector -->
            <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2.5">
                    <label class="font-weight-bold text-dark small mb-0">
                        <i class="fas fa-hand-pointer text-info mr-1"></i> সাব-এরিয়া এলাকা নির্বাচন করুন (১-ক্লিক ব্যাজ টগল):
                    </label>
                    <span class="badge badge-light border text-muted px-2 py-1 font-weight-normal" style="font-size: 11px;">
                        <i class="fas fa-info-circle text-info mr-1"></i> নীল রঙের ব্যাজগুলো বর্তমানে সাব-এরিয়া হিসেবে সক্রিয় আছে
                    </span>
                </div>

                <div class="d-flex flex-wrap align-items-center" id="subAreaQuickBadges" style="gap: 6px;">
                    @php
                        $presetSubAreas = [
                            'সাভার', 'savar', 'ধামরাই', 'dhamrai', 'কেরানীগঞ্জ', 'keraniganj',
                            'আশুলিয়া', 'ashulia', 'হেমায়েতপুর', 'hemayetpur', 'টঙ্গী', 'tongi',
                            'গাজীপুর', 'gazipur', 'গাজীপুর সদর', 'কালিয়াকৈর', 'শ্রীপুর', 'কাপাসিয়া', 'কালীগঞ্জ',
                            'নারায়ণগঞ্জ', 'narayanganj', 'নারায়ণগঞ্জ সদর', 'সিদ্ধিরগঞ্জ', 'ফতুল্লা', 'রূপগঞ্জ', 'rupganj', 'সোনারগাঁও', 'আড়াইহাজার', 'বন্দর',
                            'দোহার', 'নবাবগঞ্জ',
                        ];
                        $currentKeywords = array_values(array_filter(array_map('trim', explode(',', (string) $subAreaKeywords))));
                        // Any custom keywords saved by admin that are not in preset
                        $allDisplayKeywords = array_unique(array_merge($presetSubAreas, $currentKeywords));
                    @endphp

                    @foreach($allDisplayKeywords as $area)
                        @php $isActive = in_array($area, $currentKeywords, true); @endphp
                        <button type="button" class="btn btn-sm sub-area-tag-btn {{ $isActive ? 'btn-info shadow-sm' : 'btn-outline-secondary' }}" data-keyword="{{ $area }}" style="border-radius: 16px; font-size: 12px; font-weight: 600; padding: 4px 11px; transition: all 0.2s ease;">
                            <span class="tag-status-icon">{{ $isActive ? '✓' : '+' }}</span> {{ $area }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Quick Add Custom Area Tag -->
            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <div class="d-flex align-items-center" style="max-width: 380px;">
                    <input type="text" id="customSubAreaInput" class="form-control form-control-sm bg-white" placeholder="অন্য কোনো এলাকা যোগ করতে লিখুন..." style="border-radius: 6px 0 0 6px; font-size: 12px;">
                    <button type="button" id="addCustomSubAreaBtn" class="btn btn-sm btn-outline-info text-nowrap" style="border-radius: 0 6px 6px 0; font-size: 12px; font-weight: 600;">
                        <i class="fas fa-plus mr-1"></i> যোগ করুন
                    </button>
                </div>

                <button type="submit" class="btn btn-info btn-sm font-weight-bold px-4 shadow-sm" style="border-radius: 6px;">
                    <i class="fas fa-save mr-1"></i> সাব-এরিয়া পরিবর্তন সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hiddenInput = document.getElementById('sub_area_keywords');
    const badgeContainer = document.getElementById('subAreaQuickBadges');
    const customInput = document.getElementById('customSubAreaInput');
    const addCustomBtn = document.getElementById('addCustomSubAreaBtn');
    if (!hiddenInput || !badgeContainer) return;

    function getKeywordsList() {
        return hiddenInput.value.split(',').map(s => s.trim()).filter(Boolean);
    }

    function syncBadges() {
        const list = getKeywordsList();
        badgeContainer.querySelectorAll('.sub-area-tag-btn').forEach(btn => {
            const kw = btn.getAttribute('data-keyword');
            const icon = btn.querySelector('.tag-status-icon');
            if (list.includes(kw)) {
                btn.className = 'btn btn-sm sub-area-tag-btn btn-info shadow-sm';
                if (icon) icon.textContent = '✓';
            } else {
                btn.className = 'btn btn-sm sub-area-tag-btn btn-outline-secondary';
                if (icon) icon.textContent = '+';
            }
        });
    }

    badgeContainer.addEventListener('click', function(e) {
        const btn = e.target.closest('.sub-area-tag-btn');
        if (!btn) return;
        const kw = btn.getAttribute('data-keyword');
        let list = getKeywordsList();

        if (list.includes(kw)) {
            list = list.filter(item => item !== kw);
        } else {
            list.push(kw);
        }

        hiddenInput.value = list.join(', ');
        syncBadges();
    });

    function addCustomArea() {
        if (!customInput) return;
        const val = customInput.value.trim();
        if (!val) return;

        let list = getKeywordsList();
        if (!list.includes(val)) {
            list.push(val);
            hiddenInput.value = list.join(', ');

            // Check if button already exists in container
            let existingBtn = badgeContainer.querySelector(`.sub-area-tag-btn[data-keyword="${val}"]`);
            if (!existingBtn) {
                const newBtn = document.createElement('button');
                newBtn.type = 'button';
                newBtn.className = 'btn btn-sm sub-area-tag-btn btn-info shadow-sm';
                newBtn.setAttribute('data-keyword', val);
                newBtn.style.cssText = 'border-radius: 16px; font-size: 12px; font-weight: 600; padding: 4px 11px; transition: all 0.2s ease;';
                newBtn.innerHTML = `<span class="tag-status-icon">✓</span> ${val}`;
                badgeContainer.appendChild(newBtn);
            }
            syncBadges();
        }
        customInput.value = '';
    }

    if (addCustomBtn) {
        addCustomBtn.addEventListener('click', addCustomArea);
    }
    if (customInput) {
        customInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addCustomArea();
            }
        });
    }
});
</script>

<!-- Delivery Calculation Guide Modal -->
<div class="modal fade" id="deliveryCalculationGuideModal" tabindex="-1" role="dialog" aria-labelledby="deliveryGuideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header bg-gradient-primary text-white py-3 px-4">
                <h5 class="modal-title font-weight-bold" id="deliveryGuideModalLabel" style="font-size: 17px;">
                    <i class="fas fa-lightbulb text-warning mr-2"></i> ডেলিভারি চার্জ হিসাব পদ্ধতি ও রুলস গাইডলাইন
                </h5>
                <button type="button" class="close text-white opacity-90" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" style="background-color: #fbfbfb;">

                {{-- 1. PRIMARY RULE EXPLANATION --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 5px solid #007bff !important;">
                    <div class="card-body p-3.5">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge badge-primary px-2.5 py-1 mr-2"><i class="fas fa-star mr-1"></i> ১. প্রাইমারি রুল (Primary Rule)</span>
                            <span class="badge badge-pill badge-light text-primary border font-weight-bold">সবচেয়ে জনপ্রিয় ও গ্রাহকবান্ধব</span>
                        </div>
                        <p class="text-dark mb-2" style="font-size: 14.5px;">
                            <strong>মূল লজিক:</strong> গ্রাহক একাধিক বই কিনলে যাতে অতিরিক্ত ডেলিভারি চার্জের ভয়ে অর্ডার বাতিল না করে, সেজন্য এই নিয়মটি ব্যবহার করা হয়।
                        </p>

                        <div class="bg-light p-3 rounded border mb-2.5">
                            <h6 class="font-weight-bold text-dark mb-1.5"><i class="fas fa-book mr-1 text-primary"></i> কেস ১: গ্রাহক যখন মাত্র ১টি বই অর্ডার করবেন:</h6>
                            <p class="small text-muted mb-0">গ্রাহকের লোকেশন অনুযায়ী নিচের সংশ্লিষ্ট জোন কার্ডের রেট চার্জ হবে (যেমন: ঢাকা ৮০৳, সাব-এরিয়া ১০০৳, বাইরে ১২০৳)।</p>
                        </div>

                        <div class="bg-light p-3 rounded border">
                            <h6 class="font-weight-bold text-dark mb-1.5"><i class="fas fa-layer-group mr-1 text-success"></i> কেস ২: গ্রাহক যখন একাধিক বই অর্ডার করবেন (যেমন: ৩টি বা ৫টি বই):</h6>
                            <div class="small text-secondary mb-2" style="line-height: 1.6;">
                                মনে করুন কার্টে ৩টি বই আছে: <strong>বই ক (২০০ গ্রাম)</strong>, <strong>বই খ (৪০০ গ্রাম)</strong> এবং <strong>বই গ (৮০০ গ্রাম - সবচেয়ে ভারী)</strong>।
                            </div>
                            <ul class="small mb-2 pl-3 text-dark font-weight-bold">
                                <li>সিস্টেম কোনো বইয়ের ওজন যোগ করবে না! শুধুমাত্র <span class="text-danger">সবচেয়ে ভারী বইটির (৮০০ গ্রাম = ১ম কেজি টায়ার)</span> জন্য চার্জ ধরবে।</li>
                                <li>কার্টের বাকি সব বইয়ের ডেলিভারি চার্জ সম্পূর্ণ <span class="text-success">মাইনাস/ফ্রি (০ টাকা)</span> হয়ে যাবে!</li>
                            </ul>
                            <div class="p-2 rounded bg-white border small text-dark">
                                📍 <strong>গ্রাহকের লোকেশন অনুযায়ী চার্জ হবে:</strong> ঢাকায় হলে <strong>৮০৳</strong> | সাব-এরিয়ায় হলে <strong>১০০৳</strong> | ঢাকার বাইরে হলে <strong>১২০৳</strong>।
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. CUSTOM WEIGHT RULE EXPLANATION --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 5px solid #28a745 !important;">
                    <div class="card-body p-3.5">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge badge-success px-2.5 py-1 mr-2"><i class="fas fa-weight-hanging mr-1"></i> ২. কাস্টম রুল (Custom Weight Chart)</span>
                            <span class="badge badge-pill badge-light text-success border font-weight-bold">প্রকৃত ওজনভিত্তিক হিসাব</span>
                        </div>
                        <p class="text-dark mb-2" style="font-size: 14.5px;">
                            <strong>মূল লজিক:</strong> কার্টের সকল বইয়ের মোট ওজন (Accumulated Weight) যোগ করে ওজন চার্ট অনুযায়ী ধাপে ধাপে চার্জ বৃদ্ধি পাবে।
                        </p>
                        <div class="bg-light p-3 rounded border small text-secondary">
                            <div class="mb-1">• <strong>১ম কেজি বেস চার্জ:</strong> ঢাকা ৮০৳ | সাব-এরিয়া ১০০৳ | ঢাকার বাইরে ১২০৳।</div>
                            <div class="mb-0">• <strong>অতিরিক্ত ওজন:</strong> মোট ওজন ১ কেজি পার হলে পরবর্তী প্রতি অতিরিক্ত ১ কেজির জন্য নির্ধারিত অতিরিক্ত রেট (যেমন: +২০৳ / +১৫৳) মূল চার্জের সাথে যোগ হবে।</div>
                        </div>
                    </div>
                </div>

                {{-- 3. COMPARISON TABLE --}}
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 10px;">
                    <div class="card-header bg-white py-2.5 border-bottom font-weight-bold text-dark" style="font-size: 14.5px;">
                        <i class="fas fa-balance-scale text-purple mr-1.5"></i> দুই নিয়মের পাশাপাশি তুলনা (Quick Comparison):
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0 text-center small">
                                <thead class="bg-light font-weight-bold">
                                    <tr>
                                        <th class="text-left">বৈশিষ্ট্য</th>
                                        <th class="text-primary">১. প্রাইমারি রুল (Primary)</th>
                                        <th class="text-success">২. কাস্টম রুল (Custom)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-left font-weight-bold">জোন কার্ড (ঢাকা, সাব-এরিয়া, বাইরে)</td>
                                        <td><span class="badge badge-success"><i class="fas fa-check mr-1"></i>৩টি কার্ড থেকেই হিসাব হয়</span></td>
                                        <td><span class="badge badge-success"><i class="fas fa-check mr-1"></i>৩টি কার্ড থেকেই হিসাব হয়</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left font-weight-bold">১টি বই অর্ডার করলে</td>
                                        <td>বইটির ওজন অনুযায়ী জোনের রেট</td>
                                        <td>বইটির ওজন অনুযায়ী জোনের রেট</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left font-weight-bold">একাধিক বই অর্ডার করলে</td>
                                        <td><strong class="text-primary">শুধুমাত্র সবচেয়ে ভারী ১টি বইয়ের চার্জ</strong> (বাকি সব বই ফ্রি)</td>
                                        <td><strong class="text-success">সব বইয়ের মোট ওজন যোগ করে</strong> অতিরিক্ত কেজি চার্জ সহ হিসাব</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left font-weight-bold">অফার ডেলিভারি প্রায়োরিটি</td>
                                        <td><span class="badge badge-warning text-dark font-weight-bold">অফারের চার্জ ১ম প্রায়োরিটি</span></td>
                                        <td><span class="badge badge-warning text-dark font-weight-bold">অফারের চার্জ ১ম প্রায়োরিটি</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-white py-2.5 px-4 justify-content-between">
                <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> অ্যাডমিন যেকোনো সময় এক ক্লিকে রুল পরিবর্তন করতে পারবেন।</span>
                <button type="button" class="btn btn-secondary btn-sm px-4 font-weight-bold" data-dismiss="modal">
                    ঠিক আছে, বুঝতে পেরেছি
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.active-mode-card {
    border: 2.5px solid #007bff !important;
    background-color: #f4f8ff !important;
}
.delivery-mode-card:hover {
    border-color: #007bff !important;
}
.custom-mode-radio {
    width: 18px;
    height: 18px;
    cursor: pointer;
}
.shadow-2xs {
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
</style>
@stop
