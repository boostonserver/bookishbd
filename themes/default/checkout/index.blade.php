<x-layouts.app>
    <style>
        #checkout-form input[type="text"],
        #checkout-form input[type="tel"],
        #checkout-form input[type="email"],
        #checkout-form select,
        #checkout-form textarea {
            padding: 10px 14px !important;
            box-sizing: border-box !important;
        }
        #checkout-form input[type="text"]#coupon-code {
            padding: 8px 32px 8px 12px !important;
        }
        .bb-radio-card {
            padding: 14px 16px !important;
            gap: 12px !important;
            box-sizing: border-box !important;
            border-radius: 16px !important;
            border: 2px solid #E5D7B7 !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: flex-start !important;
            transition: all 0.2s ease-in-out !important;
        }
        .bb-radio-card:hover {
            border-color: #C9A84C !important;
            background-color: #FAF5EA !important;
        }
        .bb-radio-card:has(input:checked) {
            border-color: #C9A84C !important;
            background-color: #FAF5EA !important;
            box-shadow: 0 2px 8px -2px rgba(201, 168, 76, 0.25) !important;
        }
        .bb-radio-card input[type="radio"] {
            accent-color: #C9A84C !important;
            margin-top: 3px !important;
            cursor: pointer !important;
        }
        .bb-checkout-due-card {
            padding: 12px 14px !important;
            box-sizing: border-box !important;
            border-radius: 14px !important;
        }
        .bb-checkout-due-card span {
            display: block !important;
        }
        .bb-checkout-summary-box {
            padding: 18px 20px !important;
            box-sizing: border-box !important;
            border-radius: 20px !important;
        }
        .bb-checkout-coupon-box {
            padding: 14px 16px !important;
            box-sizing: border-box !important;
            border-radius: 14px !important;
        }
        .bb-checkout-wallet-box {
            padding: 14px 16px !important;
            box-sizing: border-box !important;
            border-radius: 14px !important;
            background-color: #FFFFFF !important;
            border: 2px solid rgba(201, 168, 76, 0.45) !important;
            transition: all 0.2s ease-in-out !important;
        }
        .bb-checkout-wallet-box:hover,
        .bb-checkout-wallet-box:has(input:checked) {
            border-color: #C9A84C !important;
            background-color: #FAF5EA !important;
            box-shadow: 0 2px 8px -2px rgba(201, 168, 76, 0.25) !important;
        }
        .bb-checkout-wallet-box input[type="checkbox"] {
            accent-color: #C9A84C !important;
            width: 18px !important;
            height: 18px !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
        }
        .bb-checkout-wallet-badge {
            background: #FAF5EA !important;
            border: 1px solid rgba(201, 168, 76, 0.4) !important;
            border-radius: 10px !important;
            padding: 4px 10px !important;
            text-align: right !important;
            display: inline-block !important;
            flex-shrink: 0 !important;
        }
        .bb-checkout-terms-box {
            padding: 12px 14px !important;
            box-sizing: border-box !important;
            border-radius: 14px !important;
        }
        .bb-checkout-item-price-col {
            min-width: 90px !important;
            text-align: right !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            padding-left: 8px !important;
        }
        .bb-checkout-item-price-col strong {
            white-space: nowrap !important;
            display: inline-block !important;
            font-size: 13.5px !important;
        }
        @media (max-width: 640px) {
            .bb-radio-card {
                padding: 11px 12px !important;
                gap: 10px !important;
                border-radius: 14px !important;
            }
            .bb-checkout-coupon-box {
                padding: 11px 12px !important;
            }
            .bb-checkout-wallet-box {
                padding: 11px 12px !important;
            }
            .bb-checkout-summary-box {
                padding: 14px 14px !important;
            }
            .bb-checkout-wallet-badge {
                padding: 3px 8px !important;
                font-size: 10px !important;
            }
        }
    </style>
    <main class="mx-auto max-w-[1250px] flex-1 px-3 py-6 sm:px-6 md:px-12 md:py-10">
        <div class="overflow-hidden rounded-2xl sm:rounded-3xl border-2 border-borderGold bg-white p-3.5 sm:p-6 md:p-8 shadow-2xl">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-borderGold pb-5">
                <div class="flex items-center space-x-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#181512] border border-[#C9A84C]/60 text-[#E8C96A] shadow-xs">
                        <svg class="h-6 w-6 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-sans text-lg sm:text-xl font-bold text-textBrown">নিরাপদ চেকআউট</h1>
                        <p class="mt-0.5 text-[11px] text-gray-500">
                            সঠিক ঠিকানা ও তথ্য প্রদান করে নিরাপদে আপনার বইয়ের অর্ডার নিশ্চিত করুন
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-[10px] font-extrabold uppercase">
                    @if($cartData['contains_preorder'])
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#D4C3A3] bg-[#FAF5EA] px-3 py-1 text-[#6B4B18] shadow-2xs font-bold">
                            <svg class="h-3 w-3 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Pre-order</span>
                        </span>
                    @endif
                    @if($cartData['contains_combo'])
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#D4C3A3] bg-[#FAF5EA] px-3 py-1 text-[#8C6314] shadow-2xs font-bold">
                            <svg class="h-3 w-3 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/></svg>
                            <span>Combo</span>
                        </span>
                    @endif
                    <span class="rounded-full border border-[#D4C3A3] bg-[#FAF5EA] px-3 py-1 text-[#181512] shadow-2xs flex items-center gap-1.5 font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                        <svg class="h-3 w-3 text-[#8C6314]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>SSL সিকিউরড</span>
                    </span>
                </div>
            </div>

            <form id="checkout-form"
                  data-quote-url="{{ route('checkout.quote') }}"
                  data-store-url="{{ route('checkout.store') }}"
                  class="space-y-6">
                @csrf
                <input type="hidden" name="idempotency_key" id="idempotency-key" value="{{ $idempotencyKey }}">

                @foreach($cartItems as $index => $item)
                    <input type="hidden" name="items[{{ $index }}][type]" value="{{ $item['kind'] }}">
                    @if($item['kind'] === 'combo')
                        <input type="hidden" name="items[{{ $index }}][offer_id]" value="{{ $item['id'] }}">
                    @else
                        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item['id'] }}">
                    @endif
                    <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                @endforeach

                <div id="checkout-errors" class="hidden rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700"></div>

                @if($cartData['contains_preorder'])
                    <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-4 text-xs text-indigo-900 shadow-2xs">
                        <div class="flex items-center gap-2 font-extrabold text-indigo-950">
                            <svg class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span>প্রি-অর্ডার পেমেন্ট সংক্রান্ত তথ্য:</span>
                        </div>
                        <p class="mt-1 leading-5 text-indigo-900/90 text-[11.5px]">
                            প্রি-অর্ডার বইয়ের ক্ষেত্রে নিয়ম অনুযায়ী নির্ধারিত অগ্রিম বুকিং বা ডেলিভারি ফি অনলাইনে পরিশোধ করতে হবে। অবশিষ্ট মূল্য বই হাতে পাওয়ার পর ক্যাশ অন ডেলিভারিতে প্রদেয়। নিচে “এখন পরিশোধযোগ্য” অংশে বিস্তারিত দেখুন।
                        </p>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <section class="space-y-4 text-xs">
                        <div class="flex items-center gap-2.5 border-b border-borderGold/40 pb-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#181512] text-xs font-bold text-[#E8C96A] shadow-xs">১</span>
                            <h2 class="font-sans text-sm font-bold text-textBrown">ডেলিভারি ও যোগাযোগের ঠিকানা</h2>
                        </div>

                        <div>
                            <label class="mb-1 block font-bold text-gray-600">আপনার পুরো নাম <span class="text-rose-600">*</span></label>
                            <input type="text" name="customer[name]" value="{{ old('customer.name', $customer?->name) }}" required placeholder="আপনার নাম লিখুন" class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-bold text-gray-600">সচল মোবাইল নম্বর <span class="text-rose-600">*</span></label>
                                <input type="tel" name="customer[phone]" value="{{ old('customer.phone', $customer?->phone) }}" required placeholder="01712345678" class="w-full rounded-xl border border-borderGold bg-white p-3 font-mono text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">
                            </div>
                            <div>
                                <label class="mb-1 block font-bold text-gray-600">ইমেইল ঠিকানা <span class="text-[10px] font-normal text-gray-400">(ঐচ্ছিক)</span></label>
                                <input type="email" name="customer[email]" value="{{ old('customer.email', $customer?->email) }}" placeholder="name@example.com" class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block font-bold text-gray-600">জেলা <span class="text-rose-600">*</span></label>
                                @php
                                    $defaultDistrict = old('shipping.district', $customer?->district ?? 'Dhaka');
                                @endphp
                                <select name="shipping[district]" id="shipping-district" required class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">
                                    @foreach(config('bangladesh.districts', ['Dhaka' => 'ঢাকা']) as $district => $districtBn)
                                        <option value="{{ $district }}" {{ $defaultDistrict === $district ? 'selected' : '' }}>{{ $districtBn }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block font-bold text-gray-600">থানা / উপজেলা <span class="text-rose-600">*</span></label>
                                <select name="shipping[area]" id="shipping-area" required class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">
                                    <option value="">থানা / উপজেলা নির্বাচন করুন</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block font-bold text-gray-600">সম্পূর্ণ ঠিকানা (বাসা/রোড/এলাকা) <span class="text-rose-600">*</span></label>
                            <textarea name="shipping[address_line_1]" required rows="2" placeholder="বাড়ি নং, রোড নং, এলাকা বা গ্রামের নাম স্পষ্ট করে লিখুন..." class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition">{{ old('shipping.address_line_1', $customer?->address) }}</textarea>
                        </div>

                        <div class="mt-5">
                            <label class="mb-2 block font-bold text-gray-700">পছন্দের ডেলিভারি মাধ্যম <span class="text-rose-600">*</span></label>
                            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                <label class="bb-radio-card flex cursor-pointer items-start gap-2.5 sm:gap-3 rounded-2xl border-2 border-borderGold/60 bg-white p-3 sm:p-3.5 transition hover:border-gold hover:bg-[#FAF5EA] shadow-2xs">
                                    <input type="radio" name="shipping[method]" value="home_delivery" checked class="mt-1 text-gold focus:ring-gold accent-gold shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAF5EA] border border-[#E5D7B7] text-[#8C6314] shrink-0 mt-0.5">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                            <polyline points="9 22 9 12 15 12 15 22"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="block font-bold text-textBrown text-xs sm:text-[13px] leading-tight">হোম ডেলিভারি</span>
                                        <span class="block text-[10.5px] text-gray-500 mt-0.5 leading-snug">সরাসরি আপনার ঠিকানায় পৌঁছে দেওয়া হবে</span>
                                    </div>
                                </label>
                                <label class="bb-radio-card flex cursor-pointer items-start gap-2.5 sm:gap-3 rounded-2xl border-2 border-borderGold/60 bg-white p-3 sm:p-3.5 transition hover:border-gold hover:bg-[#FAF5EA] shadow-2xs">
                                    <input type="radio" name="shipping[method]" value="courier_sundarban" class="mt-1 text-gold focus:ring-gold accent-gold shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAF5EA] border border-[#E5D7B7] text-[#8C6314] shrink-0 mt-0.5">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="1" y="3" width="15" height="13"/>
                                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                            <circle cx="5.5" cy="18.5" r="2.5"/>
                                            <circle cx="18.5" cy="18.5" r="2.5"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="block font-bold text-textBrown text-xs sm:text-[13px] leading-tight">সুন্দরবন কুরিয়ার</span>
                                        <span class="block text-[10.5px] text-gray-500 mt-0.5 leading-snug">নিকটস্থ সুন্দরবন শাখা থেকে সংগ্রহ করুন</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block font-bold text-gray-600">অর্ডার সংক্রান্ত বিশেষ কোনো নির্দেশনা <span class="text-[10px] font-normal text-gray-400">(ঐচ্ছিক)</span></label>
                            <textarea name="customer_note" rows="2" placeholder="ডেলিভারিম্যান বা অর্ডারের বিষয়ে কিছু জানানোর থাকলে লিখুন..." class="w-full rounded-xl border border-borderGold bg-white p-3 text-xs text-textBrown focus:border-gold focus:ring-1 focus:ring-gold focus:outline-none transition"></textarea>
                        </div>
                    </section>

                    <section class="space-y-4 rounded-2xl sm:rounded-3xl border-2 border-borderGold/60 bg-[#FAF7F0]/80 p-3.5 sm:p-5 md:p-6 text-xs shadow-sm lg:sticky lg:top-24 self-start">
                        <div class="flex items-center justify-between border-b border-borderGold/40 pb-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#181512] text-xs font-bold text-[#E8C96A] shadow-xs">২</span>
                                <h2 class="font-sans text-sm font-bold text-textBrown">অর্ডার সামারি ও পেমেন্ট</h2>
                            </div>
                            <span class="rounded-full bg-amber-100/80 px-2.5 py-0.5 text-[10px] font-bold text-amber-900 border border-amber-200">
                                {{ count($cartItems) }} টি আইটেম
                            </span>
                        </div>

                        <!-- Cart items list with real thumbnails -->
                        <div class="max-h-60 space-y-2.5 overflow-y-auto pr-3 pl-0.5 divide-y divide-borderGold/30 scrollbar-thin">
                            @foreach($cartItems as $item)
                                @php
                                    $badgeClass = match($item['kind']) {
                                        'preorder' => 'border-indigo-200 bg-indigo-50 text-indigo-700',
                                        'combo' => 'border-amber-200 bg-amber-50 text-amber-700',
                                        default => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                    };
                                    $badgeLabel = match($item['kind']) {
                                        'preorder' => 'প্রি-অর্ডার',
                                        'combo' => 'কম্বো অফার',
                                        default => 'ইন-স্টক',
                                    };
                                @endphp
                                <div class="flex items-center gap-3 pt-2.5 first:pt-0">
                                    <div class="h-14 w-11 shrink-0 overflow-hidden rounded-lg border border-borderGold/60 bg-white shadow-2xs">
                                        <img src="{{ $item['image_url'] ?? asset('images/fallback-book.webp') }}"
                                             alt="{{ $item['image_alt'] ?? $item['name'] }}"
                                             class="h-full w-full object-cover"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-bold text-xs text-textBrown line-clamp-1 hover:text-gold transition">
                                             {{ $item['name'] }}
                                        </h4>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full border px-2 py-0.2 text-[8px] font-extrabold {{ $badgeClass }}">
                                                {{ $badgeLabel }}
                                            </span>
                                            <span class="text-[10px] text-gray-500 font-medium">
                                                পরিমাণ: <b class="font-mono text-gray-700">{{ $item['quantity'] }}</b> টি
                                            </span>
                                        </div>
                                        @if($item['expected_release_at'])
                                            <p class="mt-1 text-[9px] font-bold text-indigo-700 flex items-center gap-1">
                                                <svg class="h-2.5 w-2.5 text-indigo-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <span>সম্ভাব্য প্রকাশ: {{ \Illuminate\Support\Carbon::parse($item['expected_release_at'])->format('d M Y') }}</span>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="bb-checkout-item-price-col" style="min-width: 90px !important; text-align: right !important; flex-shrink: 0 !important; white-space: nowrap !important; padding-left: 8px !important;">
                                        <strong class="font-mono text-textBrown" style="font-size: 13.5px !important; font-weight: 800 !important; white-space: nowrap !important; display: inline-block !important;">৳ {{ number_format((float) ($item['line_total'] ?? $item['unit_price'] ?? 0), 0) }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Coupon Code Section -->
                        <div class="bb-checkout-coupon-box rounded-2xl border border-borderGold/50 bg-white shadow-2xs space-y-1.5">
                            <label for="coupon-code" class="block text-[11px] font-bold text-gray-600">কুপন বা ডিসকাউন্ট ভাউচার কোড</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1 min-w-0">
                                    <input type="text" name="coupon_code" id="coupon-code" placeholder="কুপন কোড লিখুন" class="w-full h-10 rounded-xl border border-borderGold bg-[#FAF5EA] px-3 font-mono uppercase text-xs text-[#181512] focus:outline-none focus:ring-1 focus:ring-gold">
                                    <button type="button" id="clear-coupon" class="hidden absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-rose-600 p-1" title="কুপন কোড মুছুন">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </button>
                                </div>
                                <button type="button" id="apply-coupon" class="shrink-0 h-10 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-gold to-[#E8C96A] px-3.5 sm:px-5 font-bold text-[#12100E] text-xs shadow-xs hover:opacity-95 transition whitespace-nowrap">প্রয়োগ করুন</button>
                            </div>
                            <div id="coupon-alert" class="hidden mt-1 text-xs font-bold rounded-lg p-2"></div>
                        </div>

                        <!-- Wallet Card (if logged in and has balance) -->
                        @php
                            $hasPreOrderInCart = $cartItems->contains(fn($i) => ($i['kind'] ?? '') === 'preorder');
                            $customerWalletBalance = (float) ($customer?->wallet_balance ?? 0);
                            $isWalletPaymentEnabled = setting('wallet_enabled', true) && setting('wallet_checkout_enabled', true);
                        @endphp

                        @if($customer && $isWalletPaymentEnabled && $customerWalletBalance > 0)
                            <div class="bb-checkout-wallet-box shadow-2xs">
                                <label class="flex items-start gap-2.5 sm:gap-3 cursor-pointer mb-0 w-full" for="use-wallet-toggle">
                                    <input type="checkbox" name="use_wallet" id="use-wallet-toggle" value="1" class="cursor-pointer mt-1">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAF5EA] border border-[#E5D7B7] text-[#8C6314] shrink-0 mt-0.5">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 12V8H6a2 2 0 0 1-2-2c0-1.1.9-2 2-2h12v4"/>
                                            <path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/>
                                            <circle cx="18" cy="14" r="1"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start sm:items-center justify-between gap-1.5 flex-wrap sm:flex-nowrap">
                                            <span class="font-bold text-textBrown text-xs sm:text-[13px] leading-tight">
                                                ওয়ালেট ব্যালেন্স ব্যবহার করুন
                                            </span>
                                            <div class="bb-checkout-wallet-badge shrink-0 self-start sm:self-auto">
                                                <span class="text-[9px] text-gray-500 font-medium">বর্তমান ব্যালেন্স:</span>
                                                <strong class="font-mono text-textBrown text-xs font-black ml-1">৳ {{ number_format($customerWalletBalance, 0) }}</strong>
                                            </div>
                                        </div>
                                        <span class="block text-[11px] text-gray-500 mt-1 leading-snug">
                                            আপনার বইয়ের বিল থেকে ওয়ালেট ব্যালেন্স স্বয়ংক্রিয়ভাবে কর্তন হবে।
                                        </span>
                                    </div>
                                </label>
                            </div>

                            <div id="wallet-full-paid-notice" class="hidden rounded-xl border border-emerald-300 bg-emerald-50 text-[11px] font-bold text-emerald-900" style="padding: 10px 12px !important; margin-top: 8px !important; border-radius: 12px !important;">
                                <i class="fas fa-check-circle mr-1 text-emerald-600"></i>
                                <span>আপনার অর্ডারের সম্পূর্ণ মূল্য ওয়ালেট ব্যালেন্স থেকে পরিশোধ হবে! অতিরিক্ত কোনো টাকা দিতে হবে না।</span>
                            </div>
                        @endif

                        <!-- Payment Methods Selection (Vertical Full-Width Stack) -->
                        <fieldset class="space-y-2 pt-1">
                            <legend class="block font-bold text-gray-700">পেমেন্ট পদ্ধতি নির্বাচন করুন <span class="text-rose-600">*</span></legend>
                            
                            <!-- Notice for Sundarban Courier -->
                            <div id="sundarban-payment-notice" class="hidden rounded-xl border border-amber-300 bg-amber-50 p-3 text-[11px] font-bold text-amber-900">
                                <svg class="inline-block h-3.5 w-3.5 mr-1 text-amber-700 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                <span>সুন্দরবন কুরিয়ারে ক্যাশ অন ডেলিভারি (COD) প্রযোজ্য নয়। সম্পূর্ণ মূল্য ও কুরিয়ার চার্জ অগ্রিম পরিশোধ করতে হবে।</span>
                            </div>

                            <div class="flex flex-col gap-2.5">
                                <label id="cod-payment-option" class="bb-radio-card flex cursor-pointer items-start gap-2.5 sm:gap-3 rounded-2xl border-2 border-borderGold/60 bg-white p-3 sm:p-3.5 transition hover:border-gold hover:bg-[#FAF5EA] shadow-2xs">
                                    <input type="radio" name="payment_method" value="cod" class="mt-1 text-gold focus:ring-gold accent-gold shrink-0" checked>
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAF5EA] border border-[#E5D7B7] text-[#8C6314] shrink-0 mt-0.5">
                                        @if($hasPreOrderInCart)
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10"/>
                                                <path d="M12 6v6l4 2"/>
                                            </svg>
                                        @else
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="2" y="6" width="20" height="12" rx="2"/>
                                                <circle cx="12" cy="12" r="2"/>
                                                <path d="M6 12h.01M18 12h.01"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        @if($hasPreOrderInCart)
                                            <div class="flex items-start sm:items-center justify-between gap-1.5 flex-wrap sm:flex-nowrap">
                                                <span class="font-bold text-textBrown text-xs sm:text-[13px] leading-tight">অগ্রিম পরিশোধ (বাকি COD)</span>
                                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-800 border border-amber-200 shrink-0 whitespace-nowrap self-start sm:self-auto">প্রি-অর্ডার</span>
                                            </div>
                                            <p class="mt-1 text-[10.5px] font-normal text-gray-500 leading-snug">প্রি-অর্ডার অগ্রিম/ডেলিভারি দিন, বাকি টাকা ডেলিভারির সময় দিন।</p>
                                        @else
                                            <div class="flex items-start sm:items-center justify-between gap-1.5 flex-wrap sm:flex-nowrap">
                                                <span class="font-bold text-textBrown text-xs sm:text-[13px] leading-tight">ক্যাশ অন ডেলিভারি</span>
                                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-800 border border-amber-200 shrink-0 whitespace-nowrap self-start sm:self-auto">হাতে পেয়ে পরিশোধ</span>
                                            </div>
                                            <p class="mt-1 text-[10.5px] font-normal text-gray-500 leading-snug">বই হাতে পেয়ে ডেলিভারিম্যানকে টাকা দিন</p>
                                        @endif
                                    </div>
                                </label>
                                
                                <label id="online-payment-option" class="bb-radio-card flex cursor-pointer items-start gap-2.5 sm:gap-3 rounded-2xl border-2 border-borderGold/60 bg-white p-3 sm:p-3.5 transition hover:border-gold hover:bg-[#FAF5EA] shadow-2xs">
                                    <input type="radio" name="payment_method" value="bkash" class="mt-1 text-gold focus:ring-gold accent-gold shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAF5EA] border border-[#E5D7B7] text-[#8C6314] shrink-0 mt-0.5">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                            <line x1="1" y1="10" x2="23" y2="10"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        @if($hasPreOrderInCart)
                                            <div class="flex items-start sm:items-center justify-between gap-1.5 flex-wrap sm:flex-nowrap">
                                                <span class="font-bold text-textBrown text-xs sm:text-[13px] leading-tight">সম্পূর্ণ মূল্য পরিশোধ (১০০% Paid)</span>
                                                <div class="flex items-center gap-1 shrink-0 self-start sm:self-auto">
                                                    <span class="rounded bg-[#E2136E]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#E2136E] border border-[#E2136E]/20">bKash</span>
                                                    <span class="rounded bg-[#F7941D]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#F7941D] border border-[#F7941D]/20">Nagad</span>
                                                    <span class="rounded bg-[#1A1F71]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#1A1F71] border border-[#1A1F71]/20">Cards</span>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-[10.5px] font-normal text-gray-500 leading-snug">বিকাশ/নগদ দিয়ে পুরো বিল এখনই পরিশোধ করুন।</p>
                                        @else
                                            <div class="flex items-start sm:items-center justify-between gap-1.5 flex-wrap sm:flex-nowrap">
                                                <span class="font-bold text-textBrown text-xs sm:text-[13px] leading-tight">বিকাশ / নগদ / অনলাইন পেমেন্ট</span>
                                                <div class="flex items-center gap-1 shrink-0 self-start sm:self-auto">
                                                    <span class="rounded bg-[#E2136E]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#E2136E] border border-[#E2136E]/20">bKash</span>
                                                    <span class="rounded bg-[#F7941D]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#F7941D] border border-[#F7941D]/20">Nagad</span>
                                                    <span class="rounded bg-[#1A1F71]/10 px-1.5 py-0.5 text-[8.5px] font-extrabold text-[#1A1F71] border border-[#1A1F71]/20">Cards</span>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-[10.5px] font-normal text-gray-500 leading-snug">বিকাশ, নগদ বা কার্ডে ১০০% সুরক্ষিত ডিজিটাল পেমেন্ট</p>
                                        @endif
                                    </div>
                                </label>
                            </div>
                        </fieldset>

                        <div id="preorder-payment-warning" class="hidden rounded-xl border border-orange-200 bg-orange-50 p-3 text-[10px] font-bold text-orange-800">
                            এই pre-order-এর required advance COD দিয়ে নেওয়া যাবে না। Online payment method নির্বাচন করুন।
                        </div>

                        <!-- Price Breakdown (Bengali Labels, exact IDs) -->
                        <div class="bb-checkout-summary-box space-y-2.5 rounded-2xl border border-borderGold/50 bg-white shadow-2xs text-xs">
                            <div class="flex justify-between text-gray-600">
                                <span>বইয়ের মোট মূল্য:</span>
                                <span id="checkout-subtotal" class="font-mono font-bold text-textBrown">৳ 0</span>
                            </div>
                            <div id="checkout-offer-discount-row" class="hidden flex justify-between text-emerald-700">
                                <span>অফার বিশেষ ছাড়:</span>
                                <span id="checkout-offer-discount" class="font-mono font-bold">-৳ 0</span>
                            </div>
                            <div id="checkout-coupon-discount-row" class="hidden flex justify-between text-emerald-700">
                                <span>কুপন ডিসকাউন্ট:</span>
                                <span id="checkout-coupon-discount" class="font-mono font-bold">-৳ 0</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>হোম ডেলিভারি চার্জ:</span>
                                <span id="checkout-regular-shipping" class="font-mono font-bold text-textBrown">৳ 0</span>
                            </div>
                            <div class="flex justify-between text-indigo-700">
                                <span>প্রি-অর্ডার ডেলিভারি চার্জ:</span>
                                <span id="checkout-preorder-shipping" class="font-mono font-bold">৳ 0</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>মোট ডেলিভারি ফি:</span>
                                <span id="checkout-shipping" class="font-mono font-bold text-textBrown">৳ 0</span>
                            </div>
                            <div id="checkout-wallet-row" class="hidden flex justify-between rounded-lg bg-emerald-50 px-2 py-1.5 font-bold text-emerald-800">
                                <span class="flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12V8H6a2 2 0 0 1-2-2c0-1.1.9-2 2-2h12v4"/><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/><circle cx="18" cy="14" r="1"/></svg>
                                    <span>ওয়ালেট থেকে কর্তন:</span>
                                </span>
                                <span id="checkout-wallet-deduction" class="font-mono font-bold text-emerald-700">-৳ 0</span>
                            </div>
                            
                            <div class="border-t border-borderGold/40 pt-2 flex justify-between items-baseline">
                                <span class="font-sans text-sm font-bold text-textBrown">সর্বমোট বিল:</span>
                                <span id="checkout-total" class="font-mono text-xl font-extrabold text-gold">৳ 0</span>
                            </div>

                            <!-- Compact 2-column split card for Due Now vs Due on Delivery -->
                            <div class="grid grid-cols-2 gap-2.5 pt-1">
                                <div class="bb-checkout-due-card rounded-xl border border-emerald-300 bg-emerald-50/90 text-center shadow-2xs">
                                    <span class="block text-[10.5px] font-bold text-emerald-800">এখন পরিশোধ করতে হবে</span>
                                    <span id="checkout-due-now" class="mt-0.5 block font-mono text-base font-black text-emerald-700">৳ 0</span>
                                </div>
                                <div class="bb-checkout-due-card rounded-xl border border-[#D4C3A3] bg-[#FAF5EA] text-center shadow-2xs">
                                    <span class="block text-[10.5px] font-bold text-[#5C4033]">ডেলিভারির সময় প্রদেয়</span>
                                    <span id="checkout-balance" class="mt-0.5 block font-mono text-base font-black text-[#8C6D37]">৳ 0</span>
                                </div>
                            </div>
                        </div>

                        @if ($termsRequired)
                            <label class="bb-checkout-terms-box flex cursor-pointer items-start gap-2 rounded-xl border border-borderGold/60 bg-white text-[10px] leading-5 text-gray-600">
                                <input type="checkbox" name="terms_accepted" value="1" required class="mt-0.5 rounded border-borderGold text-gold focus:ring-gold">
                                <span>আমি গ্রন্থবাজারের নিয়ম ও শর্তাবলি, ডেলিভারি ও রিটার্ন পলিসি পড়ে সম্মত হয়েছি।</span>
                            </label>
                        @endif

                        <button id="submit-order" type="submit" class="w-full rounded-2xl bg-gradient-to-r from-gold via-[#F0D58A] to-gold py-4 text-sm font-extrabold uppercase tracking-wider text-[#12100E] shadow-lg shadow-gold/25 hover:brightness-105 active:scale-[0.99] transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                            <svg class="h-4 w-4 text-[#12100E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>নিরাপদ অর্ডার সম্পন্ন করুন</span>
                        </button>

                        <!-- Trust Reassurance Ribbon -->
                        <div class="grid grid-cols-2 gap-2 pt-2 text-[10px] sm:text-[10.5px] text-gray-600 font-medium">
                            <div class="flex items-center gap-1.5 sm:gap-2 p-1.5 rounded-lg bg-[#FAF5EA]/80 border border-[#EFE7D8]">
                                <div class="w-6 h-6 rounded-md bg-[#FAF5EA] border border-[#E5D7B7] flex items-center justify-center text-[#8C6314] shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        <polyline points="9 12 11 14 15 10"/>
                                    </svg>
                                </div>
                                <span class="leading-tight truncate">১০০% আসল বই</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 p-1.5 rounded-lg bg-[#FAF5EA]/80 border border-[#EFE7D8]">
                                <div class="w-6 h-6 rounded-md bg-[#FAF5EA] border border-[#E5D7B7] flex items-center justify-center text-[#8C6314] shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="1" y="3" width="15" height="13"/>
                                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                        <circle cx="5.5" cy="18.5" r="2.5"/>
                                        <circle cx="18.5" cy="18.5" r="2.5"/>
                                    </svg>
                                </div>
                                <span class="leading-tight truncate">দ্রুত ডেলিভারি</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 p-1.5 rounded-lg bg-[#FAF5EA]/80 border border-[#EFE7D8]">
                                <div class="w-6 h-6 rounded-md bg-[#FAF5EA] border border-[#E5D7B7] flex items-center justify-center text-[#8C6314] shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"/>
                                        <polyline points="1 20 1 14 7 14"/>
                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                                    </svg>
                                </div>
                                <span class="leading-tight truncate">সহজ রিটার্ন</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 p-1.5 rounded-lg bg-[#FAF5EA]/80 border border-[#EFE7D8]">
                                <div class="w-6 h-6 rounded-md bg-[#FAF5EA] border border-[#E5D7B7] flex items-center justify-center text-[#8C6314] shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </div>
                                <span class="leading-tight truncate">নিরাপদ পেমেন্ট</span>
                            </div>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('checkout-form');
        if (!form) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const quoteUrl = form.getAttribute('data-quote-url') || '{{ route("checkout.quote") }}';
        const storeUrl = form.getAttribute('data-store-url') || '{{ route("checkout.store") }}';
        const submitBtn = document.getElementById('submit-order');

        let quoteTimer = null;
        let activeQuoteController = null;

        function formatMoney(amount) {
            const num = Math.round(Number(amount));
            return '৳ ' + (Number.isFinite(num) ? num.toLocaleString('en-US') : '0');
        }

        function getFormData() {
            const fd = new FormData(form);
            const data = {};
            for (const [key, value] of fd.entries()) {
                const parts = key.replace(/\]/g, '').split('[');
                let cursor = data;
                parts.forEach((part, index) => {
                    const isLast = index === parts.length - 1;
                    if (isLast) {
                        cursor[part] = value;
                    } else {
                        if (!cursor[part]) {
                            cursor[part] = /^\d+$/.test(parts[index + 1]) ? [] : {};
                        }
                        cursor = cursor[part];
                    }
                });
            }

            if (Array.isArray(data.items)) {
                data.items = data.items.filter(Boolean).map(item => ({
                    type: String(item.type || 'regular'),
                    product_id: item.product_id ? Number(item.product_id) : null,
                    offer_id: item.offer_id ? Number(item.offer_id) : null,
                    quantity: Number(item.quantity || 1),
                }));
            }

            const useWalletToggle = document.getElementById('use-wallet-toggle');
            if (useWalletToggle) {
                data.use_wallet = useWalletToggle.checked ? 1 : 0;
            }

            return data;
        }

        function updateQuote() {
            if (!csrfToken) return;

            if (activeQuoteController) {
                activeQuoteController.abort();
            }
            activeQuoteController = new AbortController();

            const payload = getFormData();
            const totalEl = document.getElementById('checkout-total');
            if (totalEl) totalEl.classList.add('opacity-50');

            fetch(quoteUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
                signal: activeQuoteController.signal,
            })
            .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
            .then(({ status, ok, data }) => {
                if (totalEl) totalEl.classList.remove('opacity-50');
                const errBox = document.getElementById('checkout-errors');
                const submitBtn = document.getElementById('submit-order') || document.getElementById('submit-order-btn');

                if (!ok || !data) {
                    const couponAlert = document.getElementById('coupon-alert');
                    const couponErrors = data?.errors?.coupon_code;

                    if (couponErrors && couponAlert) {
                        couponAlert.className = 'mt-1.5 text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-lg p-2.5';
                        couponAlert.innerHTML = `<span class="inline-flex items-center gap-1.5"><svg class="h-3.5 w-3.5 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg><span>${Array.isArray(couponErrors) ? couponErrors.join('<br>') : couponErrors}</span></span>`;
                        couponAlert.classList.remove('hidden');
                    }

                    if (errBox) {
                        const otherErrors = { ...(data?.errors || {}) };
                        delete otherErrors.coupon_code;
                        const otherErrorValues = Object.values(otherErrors).flat();

                        if (otherErrorValues.length > 0 || !couponErrors) {
                            errBox.classList.remove('hidden');
                            const msg = data?.message || 'অর্ডারের তথ্যে সমস্যা হয়েছে।';
                            const errs = otherErrorValues.join('<br>');
                            errBox.innerHTML = `<div class="flex items-start gap-2"><svg class="h-4 w-4 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg><div><strong>${msg}</strong>${errs ? '<div class="mt-1">' + errs + '</div>' : ''}</div></div>`;
                        } else {
                            errBox.classList.add('hidden');
                            errBox.innerHTML = '';
                        }
                    }
                    if (submitBtn) submitBtn.disabled = true;
                    return;
                }

                const quote = data.data || data;
                if (!quote || quote.subtotal === undefined) return;

                if (errBox) {
                    errBox.classList.add('hidden');
                    errBox.innerHTML = '';
                }
                if (submitBtn) submitBtn.disabled = false;

                const setText = (id, text) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = text;
                };

                setText('checkout-subtotal', formatMoney(quote.subtotal));
                setText('checkout-shipping', formatMoney(quote.shipping_total));
                setText('checkout-regular-shipping', formatMoney(quote.regular_shipping_total || 0));
                setText('checkout-preorder-shipping', formatMoney(quote.preorder_shipping_total || 0));
                const offerDiscountRow = document.getElementById('checkout-offer-discount-row');
                const offerDiscountVal = parseFloat(quote.offer_discount_total || 0);
                if (offerDiscountRow) {
                    if (offerDiscountVal > 0) {
                        offerDiscountRow.classList.remove('hidden');
                        setText('checkout-offer-discount', '-' + formatMoney(offerDiscountVal));
                    } else {
                        offerDiscountRow.classList.add('hidden');
                    }
                }

                const couponDiscountRow = document.getElementById('checkout-coupon-discount-row');
                const couponDiscountVal = parseFloat(quote.coupon_discount_total || 0);
                if (couponDiscountRow) {
                    if (couponDiscountVal > 0) {
                        couponDiscountRow.classList.remove('hidden');
                        setText('checkout-coupon-discount', '-' + formatMoney(couponDiscountVal));
                    } else {
                        couponDiscountRow.classList.add('hidden');
                    }
                }
                setText('checkout-total', formatMoney(quote.grand_total));
                setText('checkout-due-now', formatMoney(quote.amount_due_now));
                setText('checkout-balance', formatMoney(quote.balance_due));

                const walletRow = document.getElementById('checkout-wallet-row');
                const walletFullPaidNotice = document.getElementById('wallet-full-paid-notice');
                const walletDeduction = parseFloat(quote.wallet_deduction || 0);

                if (walletRow) {
                    if (walletDeduction > 0) {
                        walletRow.classList.remove('hidden');
                        setText('checkout-wallet-deduction', '-' + formatMoney(walletDeduction));
                    } else {
                        walletRow.classList.add('hidden');
                    }
                }

                if (walletFullPaidNotice) {
                    if (quote.is_fully_paid_by_wallet) {
                        walletFullPaidNotice.classList.remove('hidden');
                    } else {
                        walletFullPaidNotice.classList.add('hidden');
                    }
                }

                const couponAlert = document.getElementById('coupon-alert');
                const clearCouponBtn = document.getElementById('clear-coupon');
                if (couponAlert) {
                    if (quote.coupon_code) {
                        couponAlert.className = 'mt-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg p-2.5';
                        couponAlert.innerHTML = `<span class="inline-flex items-center gap-1.5"><svg class="h-3.5 w-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>${quote.coupon_code}</strong> কুপন সফলভাবে প্রয়োগ হয়েছে!</span></span>`;
                        couponAlert.classList.remove('hidden');
                        if (clearCouponBtn) clearCouponBtn.classList.remove('hidden');
                    } else {
                        couponAlert.classList.add('hidden');
                        couponAlert.textContent = '';
                        if (clearCouponBtn) clearCouponBtn.classList.add('hidden');
                    }
                }

                const preorderWarning = document.getElementById('preorder-payment-warning');
                if (preorderWarning) {
                    if (quote.requires_online_payment && payload.payment_method === 'cod') {
                        preorderWarning.classList.remove('hidden');
                    } else {
                        preorderWarning.classList.add('hidden');
                    }
                }
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    console.error('Quote fetch error:', err);
                }
            });
        }

        function triggerQuote(delay = 80) {
            clearTimeout(quoteTimer);
            quoteTimer = setTimeout(updateQuote, delay);
        }

        function handleShippingMethodChange() {
            const sundarbanRadio = document.querySelector('input[name="shipping[method]"][value="courier_sundarban"]');
            const sundarbanSelected = sundarbanRadio ? sundarbanRadio.checked : false;
            const codLabel = document.getElementById('cod-payment-option');
            const sundarbanNotice = document.getElementById('sundarban-payment-notice');
            const onlineRadio = document.querySelector('input[name="payment_method"][value="bkash"]');
            const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');

            if (sundarbanSelected) {
                if (sundarbanNotice) sundarbanNotice.classList.remove('hidden');
                if (codLabel) codLabel.classList.add('opacity-40', 'pointer-events-none');
                if (codRadio) codRadio.disabled = true;
                if (onlineRadio) {
                    onlineRadio.checked = true;
                }
            } else {
                if (sundarbanNotice) sundarbanNotice.classList.add('hidden');
                if (codLabel) codLabel.classList.remove('opacity-40', 'pointer-events-none');
                if (codRadio) codRadio.disabled = false;
            }

            triggerQuote(20);
        }

        document.querySelectorAll('input[name="shipping[method]"]').forEach(function(radio) {
            radio.addEventListener('change', handleShippingMethodChange);
        });

        document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                triggerQuote(20);
            });
        });

        const useWalletToggle = document.getElementById('use-wallet-toggle');
        if (useWalletToggle) {
            useWalletToggle.addEventListener('change', function() {
                triggerQuote(10);
            });
        }

        // Dynamic cascading Upazila / Thana selector for all 64 districts
        const bdUpazilas = @json(config('bangladesh.upazilas', []));
        const districtSelect = document.getElementById('shipping-district');
        const areaSelect = document.getElementById('shipping-area');
        const addressTextarea = document.querySelector('textarea[name="shipping[address_line_1]"]');
        const oldArea = @json(old('shipping.area', $customer?->area ?? ''));

        function populateUpazilas(districtName, selectedValue = '') {
            if (!areaSelect) return;
            areaSelect.innerHTML = '<option value="">থানা / উপজেলা নির্বাচন করুন</option>';
            const list = bdUpazilas[districtName] || [];
            list.forEach(function(upazila) {
                const option = document.createElement('option');
                option.value = upazila;
                option.textContent = upazila;
                if (selectedValue && (selectedValue === upazila)) {
                    option.selected = true;
                }
                areaSelect.appendChild(option);
            });
        }

        if (districtSelect && areaSelect) {
            districtSelect.addEventListener('change', function() {
                populateUpazilas(this.value);
                triggerQuote(50);
            });

            areaSelect.addEventListener('change', function() {
                triggerQuote(50);
            });

            populateUpazilas(districtSelect.value || 'Dhaka', oldArea);
        }

        if (addressTextarea) {
            addressTextarea.addEventListener('input', function() {
                triggerQuote(300);
            });
        }

        const applyCouponBtn = document.getElementById('apply-coupon');
        const couponInput = document.getElementById('coupon-code');
        const clearCouponBtn = document.getElementById('clear-coupon');

        if (applyCouponBtn) {
            applyCouponBtn.addEventListener('click', function() {
                triggerQuote(10);
            });
        }

        if (couponInput) {
            couponInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    triggerQuote(10);
                }
            });
        }

        if (clearCouponBtn) {
            clearCouponBtn.addEventListener('click', function() {
                if (couponInput) {
                    couponInput.value = '';
                    const couponAlert = document.getElementById('coupon-alert');
                    if (couponAlert) {
                        couponAlert.classList.add('hidden');
                        couponAlert.textContent = '';
                    }
                    clearCouponBtn.classList.add('hidden');
                    triggerQuote(10);
                }
            });
        }

        form.addEventListener('submit', function(event) {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (!csrfToken) {
                alert('CSRF token পাওয়া যায়নি। পেজটি রিফ্রেশ করুন।');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'অর্ডার প্রসেস হচ্ছে...';

            const payload = getFormData();

            fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            })
            .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
            .then(({ status, ok, data }) => {
                if (ok && (data.data?.redirect_url || data.data?.tracking_url)) {
                    window.location.assign(data.data.redirect_url || data.data.tracking_url);
                } else {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'কনফার্ম অর্ডার করুন';
                    const msg = data.message || 'অর্ডারটি সম্পন্ন করা যায়নি।';
                    const errs = data.errors ? Object.values(data.errors).flat().join('\n') : '';
                    alert(msg + (errs ? '\n\n' + errs : ''));
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'কনফার্ম অর্ডার করুন';
                alert('সার্ভারে সাময়িক সমস্যা হয়েছে। কিছুক্ষণ পরে আবার চেষ্টা করুন।');
            });
        });

        handleShippingMethodChange();
        triggerQuote(10);
    });
    </script>
</x-layouts.app>
