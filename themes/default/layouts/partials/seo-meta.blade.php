@php
    $seoService = app(\App\Services\SeoService::class);
    $defaultTitle = $seoService->get('seo_meta_title');
    $defaultDesc = $seoService->get('seo_meta_description');
    $defaultKeywords = $seoService->get('seo_meta_keywords');
    $defaultOgImage = !empty($seoService->get('seo_og_image')) ? asset('storage/' . $seoService->get('seo_og_image')) : asset('images/og-default.jpg');
    
    // 1. Contextual computations
    if (isset($product) && $product instanceof \App\Models\Product) {
        $authorsStr = $product->authors->pluck('name')->implode(', ');
        $bindingSuffix = ($product->binding && !str_contains($product->name, $product->binding)) ? ' (' . $product->binding . ')' : '';
        $computedTitle = $product->meta_title ?: ($product->name . $bindingSuffix . ($authorsStr ? ' - ' . $authorsStr : ''));
        $metaTitle = $computedTitle . ' | ' . $defaultTitle;
        $metaDesc = $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string)($product->short_description ?: $product->description)), 155, '...');
        $metaKeywords = $product->name . ', ' . $authorsStr . ', ' . $defaultKeywords;
        $primaryImg = $product->primaryImage?->image_url ?? $product->images->first()?->image_url;
        $computedOgImage = $primaryImg ?: $defaultOgImage;
        $computedOgType = 'book';
    } elseif (isset($category) && $category instanceof \App\Models\Category) {
        $metaTitle = $category->name . ' বইসমূহ | ' . $defaultTitle;
        $metaDesc = $category->description ?: ($category->name . ' বিভাগের সকল বই সেরা মূল্যে কিনুন গ্রন্থবাজার থেকে।');
        $metaKeywords = $category->name . ', ' . $defaultKeywords;
        $computedOgImage = $defaultOgImage;
        $computedOgType = 'website';
    } elseif (isset($author) && $author instanceof \App\Models\Author) {
        $metaTitle = $author->name . ' এর সকল বই | ' . $defaultTitle;
        $metaDesc = $author->bio ?: ($author->name . ' এর সকল জনপ্রিয় ও পছন্দের বই কিনুন গ্রন্থবাজার থেকে।');
        $metaKeywords = $author->name . ', ' . $defaultKeywords;
        $computedOgImage = !empty($author->photo) ? asset('storage/' . $author->photo) : $defaultOgImage;
        $computedOgType = 'profile';
    } elseif (isset($publisher) && $publisher instanceof \App\Models\Publisher) {
        $metaTitle = $publisher->name . ' এর সকল বই ও প্রকাশনা | ' . $defaultTitle;
        $metaDesc = $publisher->description ?: ($publisher->name . ' এর প্রকাশিত সকল বই সেরা মূল্যে কিনুন গ্রন্থবাজার থেকে।');
        $metaKeywords = $publisher->name . ', ' . $defaultKeywords;
        $computedOgImage = !empty($publisher->photo) ? asset('storage/' . $publisher->photo) : $defaultOgImage;
        $computedOgType = 'website';
    } elseif (!empty($pageTitle)) {
        $metaTitle = $pageTitle . ' | ' . $defaultTitle;
        $metaDesc = $pageDescription ?? $defaultDesc;
        $metaKeywords = $pageKeywords ?? $defaultKeywords;
        $computedOgImage = $ogImage ?? $defaultOgImage;
        $computedOgType = $ogType ?? 'website';
    } else {
        $metaTitle = $defaultTitle;
        $metaDesc = $defaultDesc;
        $metaKeywords = $defaultKeywords;
        $computedOgImage = $defaultOgImage;
        $computedOgType = 'website';
    }

    $metaRobots = $seoService->get('seo_meta_robots', 'index, follow');
    $canonical = $canonicalUrl ?? url()->current();

    $ogTitleVal = $ogTitle ?? $metaTitle;
    $ogDescVal = $ogDescription ?? $metaDesc;
    $ogImageVal = $ogImage ?? $computedOgImage;
    $ogTypeVal = $ogType ?? $computedOgType ?? 'website';

    $twitterHandle = $seoService->get('seo_twitter_handle', '@granthobazar');
    $twitterCardType = $seoService->get('seo_twitter_card_type', 'summary_large_image');

    $googleVerify = $seoService->get('seo_google_verification');
    $bingVerify = $seoService->get('seo_bing_verification');
    $pinterestVerify = $seoService->get('seo_pinterest_verification');

    $ga4Id = $seoService->get('seo_ga4_id');
    $gtmId = $seoService->get('seo_gtm_id');
    $fbPixel = $seoService->get('seo_facebook_pixel');
    $customHeadScripts = $seoService->get('seo_custom_head_scripts');
@endphp

{{-- Standard SEO Meta Tags --}}
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
<?php if (!empty($metaKeywords)): ?>
<meta name="keywords" content="{{ $metaKeywords }}">
<?php endif; ?>
<meta name="robots" content="{{ $metaRobots }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Search Engine Verifications --}}
<?php if (!empty($googleVerify)): ?>
<meta name="google-site-verification" content="{{ $googleVerify }}">
<?php endif; ?>
<?php if (!empty($bingVerify)): ?>
<meta name="msvalidate.01" content="{{ $bingVerify }}">
<?php endif; ?>
<?php if (!empty($pinterestVerify)): ?>
<meta name="p:domain_verify" content="{{ $pinterestVerify }}">
<?php endif; ?>

{{-- OpenGraph / Facebook Meta Tags --}}
<meta property="og:type" content="{{ $ogTypeVal }}">
<meta property="og:site_name" content="{{ $seoService->get('seo_schema_store_name', 'Granthobazar') }}">
<meta property="og:title" content="{{ $ogTitleVal }}">
<meta property="og:description" content="{{ $ogDescVal }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImageVal }}">
<meta property="og:locale" content="bn_BD">

{{-- Twitter Cards --}}
<meta name="twitter:card" content="{{ $twitterCardType }}">
<meta name="twitter:site" content="{{ $twitterHandle }}">
<meta name="twitter:title" content="{{ $ogTitleVal }}">
<meta name="twitter:description" content="{{ $ogDescVal }}">
<meta name="twitter:image" content="{{ $ogImageVal }}">

{{-- Organization / Store Schema JSON-LD --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "{{ $seoService->get('seo_schema_type', 'BookStore') }}",
  "name": "{{ $seoService->get('seo_schema_store_name', 'Granthobazar') }}",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('images/logo.png') }}",
  "telephone": "{{ $seoService->get('seo_schema_phone', '+8801XXXXXXXXX') }}",
  "priceRange": "{{ $seoService->get('seo_schema_price_range', '৳ - ৳৳৳') }}",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "{{ $seoService->get('seo_schema_address', 'Dhaka, Bangladesh') }}",
    "addressCountry": "BD"
  }
}
</script>

{{-- Product / Book Schema JSON-LD --}}
<?php if (isset($product) && $product instanceof \App\Models\Product && $seoService->get('seo_enable_product_schema', '1') === '1'): ?>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Book",
  "name": "<?php echo e($product->name); ?>",
  "image": "<?php echo e($ogImageVal); ?>",
  "description": "<?php echo e($metaDesc); ?>",
  "isbn": "<?php echo e($product->isbn ?? ''); ?>",
  "numberOfPages": "<?php echo e($product->number_of_pages ?? ''); ?>",
  "inLanguage": "bn",
  "offers": {
    "@@type": "Offer",
    "price": "<?php echo e((float)$product->price); ?>",
    "priceCurrency": "BDT",
    "availability": "<?php echo e(($product->stock_quantity > 0 || $product->allow_backorder) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'); ?>",
    "url": "<?php echo e(url()->current()); ?>"
  }
}
</script>
<?php endif; ?>

{{-- Google Tag Manager (GTM) --}}
<?php if (!empty($gtmId)): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo e($gtmId); ?>');</script>
<?php endif; ?>

{{-- Google Analytics 4 (GA4) --}}
<?php if (!empty($ga4Id)): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($ga4Id); ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?php echo e($ga4Id); ?>');
</script>
<?php endif; ?>

{{-- Meta Pixel Code --}}
<?php if (!empty($fbPixel)): ?>
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?php echo e($fbPixel); ?>');
fbq('track', 'PageView');
</script>
<?php endif; ?>

{{-- Custom Head Scripts Injection --}}
<?php if (!empty($customHeadScripts)): ?>
<?php echo $customHeadScripts; ?>
<?php endif; ?>
