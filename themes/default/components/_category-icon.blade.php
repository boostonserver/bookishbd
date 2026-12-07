@php
    $hasImage = filled($imageUrl ?? null) && !\Illuminate\Support\Str::contains((string)$imageUrl, ['placeholder', 'fallback']);
    $catName = (string) ($name ?? '');
    $nameLower = mb_strtolower($catName, 'UTF-8');
@endphp

@if ($hasImage)
    <img src="{{ image_thumb($imageUrl, 100, 100, 75, 'webp') }}" alt="{{ $catName }}"
        class="h-full w-full object-cover transition duration-300 group-hover:scale-110"
        loading="lazy" decoding="async" width="48" height="48">
@else
    @php
        // 1. Islamic / Religious
        if (str_contains($nameLower, 'ইসলাম') || str_contains($nameLower, 'কোরআন') || str_contains($nameLower, 'হাদিস') || str_contains($nameLower, 'ধর্ম')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path><path d="M19 3v4"></path><path d="M21 5h-4"></path></svg>';
        }
        // 2. Self-Help / Motivation / Meditation
        elseif (str_contains($nameLower, 'আত্ম-উন্নয়ন') || str_contains($nameLower, 'মোটিভেশন') || str_contains($nameLower, 'মেডিটেশন') || str_contains($nameLower, 'জীবন')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"></path></svg>';
        }
        // 3. Detective / Mystery / Thriller / গোয়েন্দা / রূপসা
        elseif (str_contains($nameLower, 'গোয়েন্দা') || str_contains($nameLower, 'রহস্য') || str_contains($nameLower, 'থ্রিলার') || str_contains($nameLower, 'রূপসা')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><path d="M11 8v6"></path><path d="M8 11h6"></path></svg>';
        }
        // 4. History / Heritage / ঐতিহ্য / মুক্তিযুদ্ধ
        elseif (str_contains($nameLower, 'ইতিহাস') || str_contains($nameLower, 'ঐতিহ্য') || str_contains($nameLower, 'মুক্তিযুদ্ধ') || str_contains($nameLower, 'সংগ্রাম')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>';
        }
        // 5. English / Foreign Language / আরবী / ভাষা
        elseif (str_contains($nameLower, 'ইংরেজি') || str_contains($nameLower, 'ভাষা') || str_contains($nameLower, 'english') || str_contains($nameLower, 'আরবী')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>';
        }
        // 6. Science / Technology / সায়েন্স ফিকশন
        elseif (str_contains($nameLower, 'বিজ্ঞান') || str_contains($nameLower, 'প্রযুক্তি') || str_contains($nameLower, 'সায়েন্স') || str_contains($nameLower, 'রোবট')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path><path d="m4.93 4.93 2.12 2.12m9.9 9.9 2.12 2.12M4.93 19.07l2.12-2.12m9.9-9.9 2.12-2.12"></path></svg>';
        }
        // 7. Law / Justice / আইন ও বিচার
        elseif (str_contains($nameLower, 'আইন') || str_contains($nameLower, 'বিচার') || str_contains($nameLower, 'অধিকার')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h18"></path></svg>';
        }
        // 8. Children / Comics / কিশোর / ছড়া
        elseif (str_contains($nameLower, 'শিশু') || str_contains($nameLower, 'কিশোর') || str_contains($nameLower, 'কমিকস') || str_contains($nameLower, 'ছড়া')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
        }
        // 9. Poetry / কবিতা / সাহিত্য
        elseif (str_contains($nameLower, 'কবিতা') || str_contains($nameLower, 'কাব্য') || str_contains($nameLower, 'সাহিত্য')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle></svg>';
        }
        // 10. Academic / Career / Computer / ব্যবসা
        elseif (str_contains($nameLower, 'একাডেমিক') || str_contains($nameLower, 'ক্যারিয়ার') || str_contains($nameLower, 'কম্পিউটার') || str_contains($nameLower, 'ফ্রিল্যান্সিং') || str_contains($nameLower, 'ব্যবসা')) {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>';
        }
        // 11. Novel / Fiction / গল্প ও উপন্যাস / চিরায়ত উপন্যাস (Default high-end Open Book)
        else {
            $iconSvg = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path><path d="M12 6v6"></path><path d="M9 9h6"></path></svg>';
        }
    @endphp
    {!! $iconSvg !!}
@endif
