<x-layouts.app
    :title="$page->meta_title ?: $page->title . ' - Granthobazar'"
    :description="$page->meta_description ?: 'Granthobazar-এর ' . $page->title . ' সংক্রান্ত তথ্যাদি ও বিস্তারিত নীতিমালা।'">

    <main class="mx-auto w-full max-w-[1250px] flex-1 px-4 py-8 sm:px-6 md:px-12">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-[13px] font-semibold text-[#6B5E50] mb-6" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-[#C4B7A6]">/</span>
            <span class="text-[#6B5E50]">পলিসি ও তথ্য</span>
            <span class="text-[#C4B7A6]">/</span>
            <span class="font-bold text-[#181512]">{{ $page->title }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Sidebar Navigation (Policy Tabs) -->
            <aside class="lg:col-span-4 space-y-4">
                <div class="rounded-2xl border border-[#E6D7B8] bg-[#FAF5EA]/60 p-5 shadow-xs">
                    <h3 class="font-sans text-base font-bold text-[#181512] mb-3 pb-2 border-b border-[#E6D7B8] flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span>প্রয়োজনীয় নীতিমালা</span>
                    </h3>

                    <nav class="flex flex-col space-y-1.5" aria-label="Policy pages">
                        <a href="{{ route('pages.terms') }}"
                           class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-bold transition {{ $page->slug === 'terms' ? 'bg-[#181512] text-[#FAF5EA] shadow-xs' : 'text-[#5C5243] hover:bg-[#FAF5EA] hover:text-[#9A7318]' }}"
                           style="text-decoration: none;">
                            <span>শর্তাবলী ও নিয়মাবলী</span>
                            <span class="text-[11px] opacity-70">Terms →</span>
                        </a>

                        <a href="{{ route('pages.privacy') }}"
                           class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-bold transition {{ $page->slug === 'privacy-policy' ? 'bg-[#181512] text-[#FAF5EA] shadow-xs' : 'text-[#5C5243] hover:bg-[#FAF5EA] hover:text-[#9A7318]' }}"
                           style="text-decoration: none;">
                            <span>গোপনীয়তা নীতি</span>
                            <span class="text-[11px] opacity-70">Privacy →</span>
                        </a>

                        <a href="{{ route('pages.returns') }}"
                           class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-bold transition {{ $page->slug === 'return-policy' ? 'bg-[#181512] text-[#FAF5EA] shadow-xs' : 'text-[#5C5243] hover:bg-[#FAF5EA] hover:text-[#9A7318]' }}"
                           style="text-decoration: none;">
                            <span>রিটার্ন ও রিফান্ড পলিসি</span>
                            <span class="text-[11px] opacity-70">Refund →</span>
                        </a>
                    </nav>

                    <div class="mt-5 pt-4 border-t border-[#E6D7B8] text-center">
                        <p class="text-[11.5px] text-[#7A6C5B] mb-2">কোনো সহায়তার প্রয়োজন?</p>
                        <a href="tel:+8801712345678" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8C6314] hover:underline" style="text-decoration: none;">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>হটলাইন: ০১৭৯৯-০০০০০০</span>
                        </a>
                    </div>
                </div>
            </aside>

            <!-- Main Page Content Card -->
            <article class="lg:col-span-8">
                <div class="rounded-3xl border border-[#E6D7B8] bg-white p-6 sm:p-10 shadow-xs space-y-6">
                    <!-- Page Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 border-b border-[#EFE8DC] gap-4">
                        <div>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#8C6314] mb-1">
                                Granthobazar Information
                            </span>
                            <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512]">
                                {{ $page->title }}
                            </h1>
                            <p class="text-xs text-[#8C7E6D] mt-1">
                                সর্বশেষ পরিমার্জন: {{ $page->updated_at ? $page->updated_at->format('d M Y') : 'সম্প্রতি' }}
                            </p>
                        </div>

                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 self-start rounded-full border border-[#DFCEB4] bg-[#FAF8F5] px-4 py-2 text-xs font-bold text-[#5C5243] hover:bg-[#FAF5EA] hover:text-[#181512] transition shadow-2xs">
                            <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span>প্রিন্ট করুন</span>
                        </button>
                    </div>

                    <!-- Page Body Content -->
                    <div class="bb-page-body prose prose-stone max-w-none text-[#2D251D] text-sm sm:text-[15px] leading-relaxed">
                        {!! $page->content !!}
                    </div>
                </div>
            </article>
        </div>
    </main>

    <style>
        .bb-page-body h2 {
            font-size: 18px;
            font-weight: 700;
            color: #181512;
            margin-top: 28px;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #FAF0D8;
        }
        .bb-page-body h3 {
            font-size: 16px;
            font-weight: 700;
            color: #382F25;
            margin-top: 20px;
            margin-bottom: 8px;
        }
        .bb-page-body p {
            margin-bottom: 14px;
            line-height: 1.8;
            color: #3E342A;
        }
        .bb-page-body ul, .bb-page-body ol {
            margin-bottom: 16px;
            padding-left: 24px;
        }
        .bb-page-body li {
            margin-bottom: 6px;
            line-height: 1.7;
        }
        .bb-page-body strong {
            color: #181512;
        }
        @media print {
            aside, nav[aria-label="Breadcrumb"], .bb-footer, .bb-main-header, button {
                display: none !important;
            }
            main {
                max-width: 100% !important;
                padding: 0 !important;
            }
            article {
                width: 100% !important;
            }
            .rounded-3xl {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
        }
    </style>
</x-layouts.app>
