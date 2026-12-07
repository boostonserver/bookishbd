@props([
    'title' => null,
    'pageTitle' => null,
    'description' => null,
    'pageDescription' => null,
    'keywords' => null,
    'pageKeywords' => null,
    'canonicalUrl' => null,
    'ogTitle' => null,
    'ogDescription' => null,
    'ogImage' => null,
    'ogType' => null,
    'product' => null,
    'category' => null,
    'author' => null,
    'publisher' => null,
    'faviconUrl' => null,
])
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    
    @include('layouts.partials.seo-meta', [
        'pageTitle' => $pageTitle ?? $title ?? null,
        'pageDescription' => $pageDescription ?? $description ?? null,
        'pageKeywords' => $pageKeywords ?? $keywords ?? null,
        'canonicalUrl' => $canonicalUrl ?? null,
        'ogTitle' => $ogTitle ?? null,
        'ogDescription' => $ogDescription ?? null,
        'ogImage' => $ogImage ?? null,
        'ogType' => $ogType ?? null,
        'product' => $product ?? null,
        'category' => $category ?? null,
        'author' => $author ?? null,
        'publisher' => $publisher ?? null,
    ])

    @if ($faviconUrl ?? null)
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @endif

    <!-- Tailwind CSS Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/frontend.css', 'resources/js/storefront/frontend.js'])
    @else
        @include('layouts.partials.tailwindcss')
    @endif

    <!-- Local Hind Siliguri Preload for Zero-Latency First Paint -->
    <link rel="preload" href="/fonts/hind-siliguri/HindSiliguri-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="/fonts/hind-siliguri/HindSiliguri-SemiBold.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="/fonts/hind-siliguri/HindSiliguri-Bold.ttf" as="font" type="font/ttf" crossorigin>

    <!-- Google Fonts (Noto Sans Bengali digits + Outfit) Asynchronous / Non-Blocking -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&text=%E0%A7%A6%E0%A7%A7%E0%A7%A8%E0%A7%A9%E0%A7%AA%E0%A7%AB%E0%A7%AC%E0%A7%AD%E0%A7%AE%E0%A7%AF&display=swap" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&text=%E0%A7%A6%E0%A7%A7%E0%A7%A8%E0%A7%A9%E0%A7%AA%E0%A7%AB%E0%A7%AC%E0%A7%AD%E0%A7%AE%E0%A7%AF&display=swap">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap">
    </noscript>

    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}">
    @stack('head')
</head>

<body class="bg-royalLight text-textBrown min-h-screen flex flex-col font-sans">
    @include('layouts.partials.admin-top-bar')
    @include('layouts.partials.header')
    @include('layouts.partials.cart-drawer')
    {{ $slot }}
    @include('layouts.partials.promotional-popup')
    @include('layouts.partials.footer')

    <!-- Shared main script -->
    <script src="{{ theme_asset('js/main.js') }}"></script>
    @include('sweetalert::alert')

    {{-- Custom Footer Scripts Injection --}}
    @if(!empty(app(\App\Services\SeoService::class)->get('seo_custom_footer_scripts')))
        {!! app(\App\Services\SeoService::class)->get('seo_custom_footer_scripts') !!}
    @endif
</body>

</html>
