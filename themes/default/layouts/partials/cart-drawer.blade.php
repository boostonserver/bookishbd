@php
    $cartItems = session('cart.items', []);
    $cartCombos = session('cart.combos', []);
    $initialCartCount = (is_array($cartItems) ? array_sum(array_map('intval', $cartItems)) : 0)
        + (is_array($cartCombos) ? array_sum(array_map('intval', $cartCombos)) : 0);
@endphp

<div id="cart-drawer"
     class="fixed inset-0 hidden"
     style="z-index: 999999 !important;"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cart-drawer-title"
     aria-hidden="true"
     data-index-url="{{ route('cart.items.index') }}"
     data-store-url="{{ route('cart.items.store') }}"
     data-update-url-template="{{ route('cart.items.update', ['productId' => 'PRODUCT_ID']) }}"
     data-destroy-url-template="{{ route('cart.items.destroy', ['productId' => 'PRODUCT_ID']) }}"
     data-combo-store-url="{{ route('cart.combos.store') }}"
     data-combo-update-url-template="{{ route('cart.combos.update', ['offerId' => 'OFFER_ID']) }}"
     data-combo-destroy-url-template="{{ route('cart.combos.destroy', ['offerId' => 'OFFER_ID']) }}"
     data-checkout-url="{{ route('checkout.show') }}"
     data-shop-url="{{ route('categories.index') }}"
     data-initial-count="{{ $initialCartCount }}">

    <style>
        #cart-drawer {
            z-index: 999999 !important;
        }
        #cart-drawer [data-cart-panel] {
            display: flex !important;
            flex-direction: column !important;
            background-color: #FAF5EA !important;
            box-sizing: border-box !important;
        }
        #cart-drawer header {
            padding: 16px 20px !important;
            background-color: #ffffff !important;
            border-bottom: 1px solid #E6D7B8 !important;
            box-sizing: border-box !important;
        }
        #cart-drawer [data-cart-content] {
            padding: 16px 18px !important;
            box-sizing: border-box !important;
            flex: 1 1 0% !important;
            overflow-y: auto !important;
        }
        #cart-drawer [data-cart-footer] {
            padding: 18px 20px !important;
            background-color: #ffffff !important;
            border-top: 2px solid #EADFCB !important;
            box-sizing: border-box !important;
        }
        .bb-cart-item-card {
            padding: 14px 16px !important;
            margin-bottom: 12px !important;
            border-radius: 16px !important;
            border: 1px solid #E8DFD0 !important;
            background-color: #ffffff !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04) !important;
            box-sizing: border-box !important;
            width: 100% !important;
            display: block !important;
            transition: all 0.2s ease-in-out !important;
        }
        .bb-cart-item-card:hover {
            border-color: rgba(201, 168, 76, 0.6) !important;
            box-shadow: 0 4px 12px -2px rgba(201, 168, 76, 0.12) !important;
        }
        .bb-cart-item-row {
            display: flex !important;
            align-items: flex-start !important;
            gap: 14px !important;
            box-sizing: border-box !important;
        }
        .bb-cart-item-img {
            width: 60px !important;
            height: 84px !important;
            flex-shrink: 0 !important;
            border-radius: 10px !important;
            border: 1px solid #EADFCB !important;
            overflow: hidden !important;
            background-color: #F7F4EE !important;
            display: block !important;
        }
        .bb-cart-item-img img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block !important;
        }
        .bb-cart-item-body {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }
        .bb-cart-stepper {
            display: inline-flex !important;
            align-items: center !important;
            border: 1px solid #DFD5C2 !important;
            background-color: #FAF7F0 !important;
            border-radius: 10px !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
        }
        .bb-cart-stepper button {
            width: 28px !important;
            height: 28px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            background: transparent !important;
            border: none !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            color: #4A3E31 !important;
            transition: background 0.15s ease !important;
        }
        .bb-cart-stepper button:hover {
            background-color: #EFE8D8 !important;
        }
        .bb-cart-stepper span {
            min-width: 30px !important;
            text-align: center !important;
            font-family: monospace !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            color: #2C2213 !important;
        }
        .bb-cart-trust-box {
            padding: 14px 16px !important;
            margin-top: 14px !important;
            border-radius: 16px !important;
            border: 1px solid #EADFCB !important;
            background: linear-gradient(135deg, #FAF7F0, #F5EEDB) !important;
            box-sizing: border-box !important;
        }
    </style>

    <button type="button"
            class="absolute inset-0 h-full w-full cursor-default bg-black/75 backdrop-blur-xs transition-opacity duration-300"
            data-cart-close
            aria-label="কার্ট বন্ধ করুন"></button>

    <section class="absolute inset-y-0 right-0 flex h-full w-full max-w-md translate-x-full flex-col border-l-2 border-[#C9A84C] bg-[#FAF5EA] text-[#2C2213] shadow-2xl transition-transform duration-300 ease-out"
             data-cart-panel>
        <!-- Luxury Drawer Header -->
        <header class="flex items-center justify-between border-b border-[#E6D7B8] bg-white px-5 py-4 shadow-2xs">
            <div class="flex items-center space-x-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-[#C9A84C]/40 bg-gradient-to-br from-[#FAF5EA] to-[#EFE7D8] text-[#9A7318] shadow-2xs">
                    <svg class="h-5 w-5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </div>
                <div>
                    <h2 id="cart-drawer-title" class="font-sans text-base font-bold text-[#2C2213]">
                        আপনার শপিং ব্যাগ
                    </h2>
                    <p class="mt-0.5 inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-[10.5px] font-bold text-amber-800 border border-amber-200" data-cart-summary>
                        {{ $initialCartCount }} টি বই ব্যাগে আছে
                    </p>
                </div>
            </div>

            <button type="button"
                    data-cart-close
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FAF5EA] text-[#6B5E4D] border border-[#E6D7B8] transition-all duration-200 hover:bg-[#181512] hover:text-[#FAF5EA] hover:rotate-90 focus:outline-none"
                    aria-label="কার্ট বন্ধ করুন">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </header>

        <div class="hidden border-b border-red-200 bg-red-50 px-5 py-3 text-xs font-bold text-red-700"
             data-cart-error
             role="alert"></div>

        <!-- Cart Items Scroll Area -->
        <div class="flex-1 overflow-y-auto p-4 md:p-5" data-cart-content>
            <div class="flex min-h-64 items-center justify-center" data-cart-loading>
                <div class="text-center text-xs text-gray-500">
                    <span class="mx-auto mb-3 block h-9 w-9 animate-spin rounded-full border-2 border-[#E6D7B8] border-t-[#C9A84C]"></span>
                    কার্ট লোড হচ্ছে...
                </div>
            </div>
        </div>

        <!-- Luxury Drawer Footer -->
        <footer class="border-t-2 border-[#EADFCB] bg-white p-5 shadow-[0_-8px_20px_-6px_rgba(0,0,0,0.06)]" data-cart-footer>
            <div class="mb-2.5 flex items-center justify-between text-sm font-bold text-[#2C2213]">
                <span class="font-medium text-gray-600">সর্বমোট সাবটোটাল:</span>
                <span class="font-mono text-lg font-black text-[#9A7318]" data-cart-subtotal>৳ 0</span>
            </div>

            <div class="mb-3 hidden items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800"
                 data-cart-savings-row>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>আপনার মোট সাশ্রয়:</span>
                </span>
                <span class="font-mono font-black text-emerald-700" data-cart-savings>৳ 0</span>
            </div>

            <div class="mb-3 flex items-center justify-center gap-1.5 text-[11.5px] text-[#7A6C5B] font-medium">
                <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
                <span>ডেলিভারি চার্জ চেকআউটে যুক্ত হবে</span>
            </div>

            <a href="{{ route('checkout.show') }}"
               data-cart-checkout
               class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#181512] py-3.5 text-xs font-bold text-[#FAF5EA] border border-[#181512] shadow-sm transition hover:bg-[#332B24] active:scale-[0.99] focus:outline-none">
                <span>অর্ডার সম্পন্ন করতে এগিয়ে যান</span>
                <svg class="h-4 w-4 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>

            <button type="button"
                    data-cart-close
                    class="mt-2 w-full text-center text-xs font-bold text-[#8C6D37] hover:text-[#5C4033] py-1.5 transition">
                ← আরও বই দেখুন (শপিং চালিয়ে যান)
            </button>

            <p class="mt-2 hidden text-center text-[10.5px] font-bold text-red-600"
               data-cart-checkout-warning>
                checkout করার আগে কার্টের সমস্যাগুলো সমাধান করুন।
            </p>
        </footer>
    </section>
</div>

<script src="{{ theme_asset('js/cart-drawer.js') }}"></script>
