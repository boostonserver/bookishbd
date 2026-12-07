<x-layouts.app page-title="৪০৪ - পাতাটি খুঁজে পাওয়া যায়নি | Granthobazar">
    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 my-auto">
        <div class="w-full max-w-[620px] bg-white border border-[#DFCEB4] rounded-2xl p-7 sm:p-10 text-center shadow-xs">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8C6314] bg-[#FAF5EA] border border-[#E6D7B8] px-3.5 py-1 rounded-full mb-5 uppercase tracking-wide">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>ত্রুটি ৪০৪ | পৃষ্ঠা পাওয়া যায়নি</span>
            </span>

            <div class="mb-3">
                <div class="text-6xl sm:text-7xl font-extrabold text-[#181512] flex items-center justify-center gap-2 tracking-tight">
                    <span>৪</span>
                    <span class="text-[#C9A84C]">০</span>
                    <span>৪</span>
                </div>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-[#181512] mb-2.5">
                দুঃখিত, পাতাটি খুঁজে পাওয়া যায়নি
            </h1>
            <p class="text-xs sm:text-sm text-[#6B5E4D] leading-relaxed max-w-md mx-auto mb-6" style="font-family: 'Hind Siliguri', sans-serif;">
                আপনি যে বইটি বা পাতাটি খুঁজছেন তার ঠিকানা হয়তো পরিবর্তিত হয়েছে, লিংকটি ভুল অথবা পাতাটি সাময়িকভাবে সরিয়ে নেওয়া হয়েছে।
            </p>

            <!-- Search Form -->
            <div class="max-w-md mx-auto mb-6">
                <form action="{{ route('search') }}" method="GET" class="flex bg-[#FAF8F5] border border-[#DFCEB4] rounded-xl overflow-hidden focus-within:border-[#C9A84C] focus-within:ring-2 focus-within:ring-[#C9A84C]/20 transition">
                    <input type="text" name="q" placeholder="বই, লেখক বা বিষয় দিয়ে খুঁজুন..." autocomplete="off" class="flex-1 min-w-0 bg-transparent px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm text-[#181512] outline-none" style="font-family: 'Hind Siliguri', sans-serif;">
                    <button type="submit" class="bg-[#181512] text-[#FAF5EA] px-4 sm:px-5 py-2.5 text-xs font-bold hover:bg-[#332B24] transition flex items-center gap-1.5 cursor-pointer shrink-0 whitespace-nowrap">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>খুঁজুন</span>
                    </button>
                </form>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-center flex-wrap gap-3 mb-6">
                <a href="{{ route('index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg text-xs sm:text-sm font-bold bg-[#181512] text-[#E8C96A] border border-[#181512] hover:bg-[#382F26] hover:text-[#FFFFFF] transition" style="text-decoration: none;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>হোমপেজে ফিরে যান</span>
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg text-xs sm:text-sm font-bold bg-[#FAF8F5] text-[#181512] border border-[#DFCEB4] hover:bg-[#FAF5EA] hover:border-[#C9A84C] hover:text-[#8C6314] transition" style="text-decoration: none;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <span>সকল বই ব্রাউজ করুন</span>
                </a>
            </div>

            <!-- Quick Links -->
            <div class="pt-5 border-t border-[#EFE8DC] text-xs text-[#7A6C5B]">
                <span class="font-bold">দ্রুত নেভিগেশন:</span>
                <a href="{{ route('offers.index') }}" class="text-[#8C6314] font-semibold hover:underline mx-1.5" style="text-decoration: none;">আজকের অফার</a>
                <span>•</span>
                <a href="{{ route('categories.index') }}" class="text-[#8C6314] font-semibold hover:underline mx-1.5" style="text-decoration: none;">বইয়ের ক্যাটাগরি</a>
                <span>•</span>
                <a href="{{ route('preorders.index') }}" class="text-[#8C6314] font-semibold hover:underline mx-1.5" style="text-decoration: none;">প্রি-অর্ডার</a>
                <span>•</span>
                <a href="{{ route('pages.terms') }}" class="text-[#8C6314] font-semibold hover:underline mx-1.5" style="text-decoration: none;">শর্তাবলী</a>
            </div>
        </div>
    </main>
</x-layouts.app>
