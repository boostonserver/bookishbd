@if(isset($combos) && is_iterable($combos) && count($combos) > 0)
    <div class="mb-6 rounded-2xl border border-[#E6D7B8] bg-gradient-to-br from-[#FFFDF9] via-[#FAF6ED] to-[#F5EEDB] p-4 sm:p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#EADFCB] flex-wrap gap-2">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#181512] text-[#D4AF37] shadow-xs border border-[#C9A84C]/40">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </span>
                <div>
                    <h3 class="font-sans text-base sm:text-lg font-bold text-[#181512] flex items-center gap-2">
                        <span>{{ $title ?? 'সেরা কম্বো ও বক্সসেট প্যাকেজ' }}</span>
                        <span class="inline-flex items-center rounded-full bg-amber-500/10 px-2 py-0.5 text-[10px] font-extrabold text-amber-700 border border-amber-500/30">
                            {{ count($combos) }}টি প্যাকেজ
                        </span>
                    </h3>
                    <p class="text-[11.5px] text-[#786C5E] mt-0.5">
                        {{ $subtitle ?? 'এক ক্লিকে আকর্ষণীয় সাশ্রয়ী মূল্যে পুরো সেট অর্ডার করুন' }}
                    </p>
                </div>
            </div>
            <a href="{{ route('offers.index', ['kind' => 'combo']) }}" class="text-[11.5px] font-bold text-[#8C6314] hover:text-[#5C400D] transition flex items-center gap-1 hover:underline">
                <span>সব কম্বো দেখুন</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5">
            @foreach ($combos as $offerData)
                @include('offers.partials.card', ['offerData' => $offerData])
            @endforeach
        </div>
    </div>
@endif
