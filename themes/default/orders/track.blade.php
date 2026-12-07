<x-layouts.app :pageTitle="'লাইভ অর্ডার ট্র্যাকিং | ' . config('app.name', 'Granthobazar')">
    <main class="max-w-[1250px] mx-auto px-4 sm:px-6 md:px-12 py-8 sm:py-12 flex-1">
        
        <!-- Breadcrumb Navigation -->
        <nav class="mb-6 flex items-center gap-2 text-xs text-[#8C7E6D]" aria-label="Breadcrumb" style="font-family: 'Hind Siliguri', sans-serif;">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition">হোম</a>
            <span>/</span>
            <span class="text-[#181512] font-semibold">অর্ডার ট্র্যাকিং</span>
        </nav>

        <!-- Main Tracking Section -->
        <div class="rounded-2xl border border-[#EBE1CF] bg-white shadow-xs overflow-hidden" style="background: linear-gradient(180deg, #FFFFFF 0%, #FAF7F0 100%);">
            
            <!-- Section Header -->
            <div class="p-6 sm:p-8 md:p-10 border-b border-[#EBE1CF]/70">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-5">
                    <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl border-2 border-[#E5D5B8] bg-[#FAF5EA] text-[#9A7318] shadow-2xs">
                        <svg class="h-7 w-7 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <div class="inline-flex items-center gap-1.5 rounded-full border border-[#E5D5B8] bg-[#FAF5EA] px-3 py-0.5 text-[11px] font-bold text-[#8C6314] mb-2">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>লাইভ পার্সেল ট্র্যাকিং</span>
                        </div>
                        <h1 class="font-sans text-xl sm:text-2xl md:text-3xl font-bold text-[#181512] leading-tight">
                            আপনার অর্ডারটি কোথায় আছে ট্র্যাক করুন
                        </h1>
                        <p class="mt-1.5 text-xs sm:text-sm text-[#6C5E4E] max-w-2xl" style="font-family: 'Hind Siliguri', sans-serif;">
                            অর্ডারের বর্তমান অবস্থা, কুরিয়ার পার্সেল ট্র্যাকিং ও ডেলিভারি আপডেট তাৎক্ষণিক জানতে আপনার অর্ডার নম্বর ও অর্ডারে ব্যবহৃত মোবাইল নম্বর লিখুন।
                        </p>
                    </div>
                </div>

                @if(session('payment_error'))
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700 flex items-center gap-2.5" style="font-family: 'Hind Siliguri', sans-serif;">
                        <svg class="w-4 h-4 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('payment_error') }}</span>
                    </div>
                @elseif(($paymentQueryStatus ?? '') === 'success')
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800 flex items-center justify-between flex-wrap gap-2" style="font-family: 'Hind Siliguri', sans-serif;">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span><strong>পেমেন্ট সফল হয়েছে!</strong> আপনার অর্ডার নিশ্চিতকরণ প্রক্রিয়ায় রয়েছে।</span>
                        </div>
                        @if(($paymentQueryTrx ?? '') !== '')
                            <span class="font-mono text-[11px] font-semibold bg-white border border-emerald-200 px-2.5 py-0.5 rounded-lg text-emerald-800">TrxID: {{ $paymentQueryTrx }}</span>
                        @endif
                    </div>
                @elseif(($paymentQueryStatus ?? '') === 'submitted')
                    <div class="mt-6 rounded-xl border border-[#E5D5B8] bg-[#FAF5EA] px-4 py-3 text-xs text-[#6B4B10] flex items-center gap-2.5" style="font-family: 'Hind Siliguri', sans-serif;">
                        <svg class="w-4 h-4 shrink-0 text-[#9A7318]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><strong>আপনার পেমেন্ট তথ্য জমা হয়েছে!</strong> আমাদের টিম ট্রানজেকশন যাচাই করে শীঘ্রই অর্ডার কনফার্ম করবে।</span>
                    </div>
                @elseif(($paymentQueryStatus ?? '') === 'cod')
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800 flex items-center gap-2.5" style="font-family: 'Hind Siliguri', sans-serif;">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><strong>পেমেন্ট মাধ্যম পরিবর্তিত হয়েছে!</strong> আপনার অর্ডারটি এখন ক্যাশ অন ডেলিভারিতে (COD) প্রক্রিয়াধীন রয়েছে।</span>
                    </div>
                @endif

                @if(!empty($incompletePaymentUrl))
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-3 text-xs text-[#6B4B10] flex items-center justify-between flex-wrap gap-3" style="font-family: 'Hind Siliguri', sans-serif;">
                        <span>আপনার সর্বশেষ অর্ডারটির অনলাইন বিকাশ পেমেন্ট এখনও সম্পন্ন হয়নি।</span>
                        <a href="{{ $incompletePaymentUrl }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#181512] text-[#E8C96A] border border-[#C9A84C]/50 px-3.5 py-1.5 text-xs font-semibold hover:bg-[#25201A] transition" style="text-decoration: none;">
                            <span>পেমেন্ট সম্পন্ন করুন</span>
                        </a>
                    </div>
                @endif

                <!-- Tracking Form -->
                <form id="tracking-form"
                      action="{{ route('orders.track.lookup') }}"
                      data-auto-lookup="{{ $autoLookup ? 'true' : 'false' }}"
                      class="mt-8 space-y-4"
                      novalidate>
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-end">
                        <!-- Order Number Input -->
                        <div class="md:col-span-5 space-y-1.5">
                            <label for="tracking-order-number" class="block text-xs font-bold text-[#4A3E2D]" style="font-family: 'Hind Siliguri', sans-serif;">
                                অর্ডার নম্বর <span class="text-red-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-[#9A7318] pointer-events-none flex items-center justify-center">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                </span>
                                <input type="text"
                                       id="tracking-order-number"
                                       name="order_number"
                                       value="{{ $prefillOrderNumber }}"
                                       placeholder="যেমন: GB-260729-XXXX"
                                       required
                                       maxlength="32"
                                       autocomplete="off"
                                       class="w-full h-11 pl-10 pr-4 bg-white border border-[#D9CDB8] rounded-xl font-mono text-xs uppercase text-[#181512] placeholder:text-[#A89883] placeholder:font-sans focus:outline-none focus:border-[#C9A84C] focus:ring-2 focus:ring-[#C9A84C]/20 transition">
                            </div>
                        </div>

                        <!-- Mobile Number Input -->
                        <div class="md:col-span-4 space-y-1.5">
                            <label for="tracking-phone" class="block text-xs font-bold text-[#4A3E2D]" style="font-family: 'Hind Siliguri', sans-serif;">
                                মোবাইল নম্বর <span class="text-red-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-[#9A7318] pointer-events-none flex items-center justify-center">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    </svg>
                                </span>
                                <input type="tel"
                                       id="tracking-phone"
                                       name="phone"
                                       value="{{ $prefillPhone }}"
                                       placeholder="যেমন: 017XXXXXXXX"
                                       required
                                       inputmode="tel"
                                       autocomplete="tel"
                                       maxlength="18"
                                       class="w-full h-11 pl-10 pr-4 bg-white border border-[#D9CDB8] rounded-xl font-mono text-xs text-[#181512] placeholder:text-[#A89883] placeholder:font-sans focus:outline-none focus:border-[#C9A84C] focus:ring-2 focus:ring-[#C9A84C]/20 transition">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="md:col-span-3">
                            <button type="submit"
                                    data-tracking-submit
                                    class="w-full h-11 px-6 bg-[#181512] hover:bg-[#25201A] text-[#E8C96A] border border-[#C9A84C]/50 font-bold text-xs rounded-xl shadow-xs hover:shadow-sm transition flex items-center justify-center gap-2 cursor-pointer disabled:cursor-not-allowed disabled:opacity-60"
                                    style="font-family: 'Hind Siliguri', sans-serif;">
                                <svg class="h-4 w-4 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <span>অর্ডার ট্র্যাক করুন</span>
                            </button>
                        </div>
                    </div>

                    @if($prefillOrderNumber && ! $autoLookup)
                        <p class="text-xs text-[#8C6314] bg-[#FAF5EA] border border-[#E5D5B8] rounded-xl px-4 py-2.5 mt-3 flex items-center gap-2" style="font-family: 'Hind Siliguri', sans-serif;">
                            <svg class="w-4 h-4 text-[#9A7318] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>নিরাপত্তার স্বার্থে অর্ডারে ব্যবহৃত মোবাইল নম্বরটি লিখুন।</span>
                        </p>
                    @endif
                </form>

                @if($recentInvoiceUrl)
                    <div class="mt-5 pt-4 border-t border-[#EBE1CF]/60 flex items-center justify-between flex-wrap gap-3">
                        <span class="text-xs text-[#6C5E4E]">সর্বশেষ অর্ডারের চালান প্রিন্ট বা ডাউনলোড করতে চান?</span>
                        <a href="{{ $recentInvoiceUrl }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-[#FAF5EA] hover:bg-[#F3EAD3] border border-[#E5D5B8] text-[#8C6314] text-xs font-bold rounded-xl transition shadow-2xs" style="text-decoration: none;">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            <span>চালান / PDF ইনভয়েস দেখুন</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Tracking Output Area -->
            <div class="p-6 sm:p-8 md:p-10 bg-[#FAF7F0]/40">
                <div id="tracking-error"
                     class="hidden rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700"
                     role="alert"></div>

                <div id="tracking-results"
                     class="space-y-6"
                     aria-live="polite"></div>
            </div>
        </div>

        <!-- Enterprise Trust Badges Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8" style="font-family: 'Hind Siliguri', sans-serif;">
            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-5 shadow-2xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#FAF5EA] border border-[#E5D5B8] text-[#9A7318] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#181512]">রিয়েল-টাইম লাইভ ট্র্যাকিং</h2>
                    <p class="text-xs text-[#6C5E4E] mt-1 leading-relaxed">Steadfast, RedX ও সুন্দরবন কুরিয়ারের সাথে সরাসরি সংযুক্ত থাকায় সঠিক পার্সেল আপডেট পাওয়া যায়।</p>
                </div>
            </div>

            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-5 shadow-2xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#FAF5EA] border border-[#E5D5B8] text-[#9A7318] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#181512]">স্বয়ংক্রিয় SMS নোটিফিকেশন</h2>
                    <p class="text-xs text-[#6C5E4E] mt-1 leading-relaxed">অর্ডার কনফার্ম, প্যাকেজিং ও কুরিয়ারে হস্তান্তরের সাথে সাথে আপনার মোবাইলে SMS পৌঁছে যাবে।</p>
                </div>
            </div>

            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-5 shadow-2xs flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#FAF5EA] border border-[#E5D5B8] text-[#9A7318] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#181512]">২৪/৭ গ্রাহক সেবা সাপোর্ট</h2>
                    <p class="text-xs text-[#6C5E4E] mt-1 leading-relaxed">অর্ডার বা ডেলিভারি নিয়ে যে কোনো তথ্যের জন্য আমাদের হটলাইন 01338710422-এ যোগাযোগ করতে পারেন।</p>
                </div>
            </div>
        </div>
    </main>

    @vite('resources/js/storefront/tracking.js')
</x-layouts.app>
