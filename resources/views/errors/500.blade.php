<x-layouts.app page-title="৫০০ - সার্ভারে সাময়িক সমস্যা | Granthobazar">
    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 my-auto">
        <div class="w-full max-w-[620px] bg-white border border-[#DFCEB4] rounded-2xl p-7 sm:p-10 text-center shadow-xs">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A8382C] bg-[#FDF2F0] border border-[#F5C2BC] px-3.5 py-1 rounded-full mb-5 uppercase tracking-wide">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>ত্রুটি ৫০০ | সার্ভারে সাময়িক সমস্যা</span>
            </span>

            <div class="mb-3">
                <div class="text-6xl sm:text-7xl font-extrabold text-[#181512] flex items-center justify-center gap-2 tracking-tight">
                    <span>৫</span>
                    <span class="text-[#C9A84C]">০</span>
                    <span>০</span>
                </div>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-[#181512] mb-2.5">
                সার্ভারে সাময়িক ত্রুটি দেখা দিয়েছে
            </h1>
            <p class="text-xs sm:text-sm text-[#6B5E4D] leading-relaxed max-w-md mx-auto mb-6" style="font-family: 'Hind Siliguri', sans-serif;">
                আমরা আন্তরিকভাবে দুঃখিত। সার্ভারে একটি অপ্রত্যাশিত সমস্যা দেখা দিয়েছে। আমাদের টেকনিক্যাল টিম বিষয়টি সমাধানে দ্রুত কাজ করছে।
            </p>

            <!-- Action Buttons -->
            <div class="flex items-center justify-center flex-wrap gap-3 mb-6">
                <button type="button" onclick="window.location.reload();" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg text-xs sm:text-sm font-bold bg-[#181512] text-[#E8C96A] border border-[#181512] hover:bg-[#382F26] hover:text-[#FFFFFF] transition cursor-pointer">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 4 23 10 17 10"></polyline>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                    </svg>
                    <span>পুনরায় চেষ্টা করুন</span>
                </button>
                <a href="{{ route('index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg text-xs sm:text-sm font-bold bg-[#FAF8F5] text-[#181512] border border-[#DFCEB4] hover:bg-[#FAF5EA] hover:border-[#C9A84C] hover:text-[#8C6314] transition" style="text-decoration: none;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>হোমপেজে ফিরে যান</span>
                </a>
            </div>

            <!-- Quick Links -->
            <div class="pt-5 border-t border-[#EFE8DC] text-xs text-[#7A6C5B]">
                <span class="font-bold">জরুরি প্রয়োজনে হটলাইন:</span>
                <a href="tel:01338710422" class="text-[#8C6314] font-bold hover:underline mx-1.5" style="text-decoration: none;">০১৩৩৮-৭১০৪২২</a>
            </div>
        </div>
    </main>
</x-layouts.app>
