@extends('adminlte::page')

@section('title', 'SEO & Webmaster Suite (সার্চ ইঞ্জিন অপটিমাইজেশন)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-search-location mr-2 text-primary"></i>SEO & Webmaster Suite (সার্চ ইঞ্জিন অপটিমাইজেশন)
            </h1>
            <small class="text-muted">
                গুগল ও অন্যান্য সার্চ ইঞ্জিনে গ্রন্থবাজারের দৃশ্যমানতা, মেটা ট্যাগ, রিচ রেজাল্ট, সাইটম্যাপ ও ট্র্যাকিং কোড পরিচালনা করুন।
            </small>
        </div>

        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-sm btn-outline-info font-weight-bold shadow-sm">
                <i class="fas fa-sitemap mr-1"></i> View Sitemap.xml
            </a>
            <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-sm btn-outline-secondary font-weight-bold shadow-sm">
                <i class="fas fa-robot mr-1"></i> View Robots.txt
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (isset($errors) && $errors->any())
        <x-adminlte-alert theme="danger" title="Error" dismissable>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif

    <form action="{{ route('admin.seo.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card card-primary card-outline card-outline-tabs shadow-sm" style="border-radius: 8px;">
            <div class="card-header p-0 border-bottom-0 bg-light">
                <ul class="nav nav-tabs" id="seoTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold text-dark py-3 px-3" id="tab-meta-link" data-toggle="pill" href="#tab-meta" role="tab">
                            <i class="fas fa-tags mr-1 text-primary"></i> ১. গ্লোবাল মেটা ও SERP
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold text-dark py-3 px-3" id="tab-social-link" data-toggle="pill" href="#tab-social" role="tab">
                            <i class="fas fa-share-alt mr-1 text-info"></i> ২. সোশ্যাল ও ওপেনগ্রাফ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold text-dark py-3 px-3" id="tab-webmaster-link" data-toggle="pill" href="#tab-webmaster" role="tab">
                            <i class="fas fa-globe mr-1 text-success"></i> ৩. ওয়েবমাস্টার ও ট্র্যাকিং
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold text-dark py-3 px-3" id="tab-robots-link" data-toggle="pill" href="#tab-robots" role="tab">
                            <i class="fas fa-robot mr-1 text-secondary"></i> ৪. Robots.txt
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold text-dark py-3 px-3" id="tab-sitemap-link" data-toggle="pill" href="#tab-sitemap" role="tab">
                            <i class="fas fa-sitemap mr-1 text-danger"></i> ৫. ডায়নামিক XML সাইটম্যাপ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold text-dark py-3 px-3" id="tab-schema-link" data-toggle="pill" href="#tab-schema" role="tab">
                            <i class="fas fa-code mr-1 text-warning"></i> ৬. Schema.org রিচ রেজাল্ট
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="seoTabsContent">
                    {{-- TAB 1: Global Meta & SERP --}}
                    <div class="tab-pane fade show active" id="tab-meta" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="form-group mb-3">
                                    <label for="seo_meta_title" class="font-weight-bold text-dark">
                                        Default Meta Title (ডিফল্ট সাইট টাইটেল) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="seo_meta_title" id="seo_meta_title"
                                           class="form-control" maxlength="70"
                                           value="{{ old('seo_meta_title', $settings['seo_meta_title'] ?? '') }}"
                                           placeholder="গ্রন্থবাজার — সেরা অনলাইন বইয়ের দোকান">
                                    <div class="d-flex justify-content-between mt-1 small text-muted">
                                        <span>প্রস্তাবিত দৈর্ঘ্য: ৫০-৬০ ক্যারেক্টার</span>
                                        <span id="titleCounter">0 / 60</span>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_meta_description" class="font-weight-bold text-dark">
                                        Default Meta Description (মেটা বিবরণ) <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="seo_meta_description" id="seo_meta_description"
                                              class="form-control" rows="3" maxlength="160"
                                              placeholder="গ্রন্থবাজার থেকে সেরা মূল্যে কিনুন ইসলামিক বই, উপন্যাস ও সাহিত্য...">{{ old('seo_meta_description', $settings['seo_meta_description'] ?? '') }}</textarea>
                                    <div class="d-flex justify-content-between mt-1 small text-muted">
                                        <span>প্রস্তাবিত দৈর্ঘ্য: ১৫০-১৬০ ক্যারেক্টার</span>
                                        <span id="descCounter">0 / 160</span>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_meta_keywords" class="font-weight-bold text-dark">
                                        Meta Keywords (মেটা কি-ওয়ার্ডস)
                                    </label>
                                    <input type="text" name="seo_meta_keywords" id="seo_meta_keywords"
                                           class="form-control"
                                           value="{{ old('seo_meta_keywords', $settings['seo_meta_keywords'] ?? '') }}"
                                           placeholder="বই, গ্রন্থবাজার, granthobazar, ইসলামিক বই, বইমেলা, buy books online">
                                    <small class="form-text text-muted">কমা (,) দিয়ে আলাদা করে কি-ওয়ার্ড লিখুন।</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="seo_meta_robots" class="font-weight-bold text-dark">
                                            Indexing Directive (সার্চ ইঞ্জিন ইনডেক্সিং)
                                        </label>
                                        <select name="seo_meta_robots" id="seo_meta_robots" class="form-control">
                                            <option value="index, follow" {{ ($settings['seo_meta_robots'] ?? '') === 'index, follow' ? 'selected' : '' }}>
                                                ✅ index, follow (স্বাভাবিক লাইভ স্টোর)
                                            </option>
                                            <option value="noindex, follow" {{ ($settings['seo_meta_robots'] ?? '') === 'noindex, follow' ? 'selected' : '' }}>
                                                ⚠️ noindex, follow (ইনডেক্স বন্ধ কিন্তু লিংক ফলো হবে)
                                            </option>
                                            <option value="noindex, nofollow" {{ ($settings['seo_meta_robots'] ?? '') === 'noindex, nofollow' ? 'selected' : '' }}>
                                                🛑 noindex, nofollow (মেইনটেন্যান্স / টেস্ট সাইট)
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 form-group mb-3">
                                        <label for="seo_canonical_url" class="font-weight-bold text-dark">
                                            Custom Canonical Base URL
                                        </label>
                                        <input type="url" name="seo_canonical_url" id="seo_canonical_url"
                                               class="form-control"
                                               value="{{ old('seo_canonical_url', $settings['seo_canonical_url'] ?? '') }}"
                                               placeholder="{{ url('/') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Live SERP Preview Box --}}
                            <div class="col-lg-5">
                                <div class="card bg-light border shadow-sm" style="border-radius: 8px;">
                                    <div class="card-header bg-white py-2 px-3">
                                        <strong class="text-dark small font-weight-bold">
                                            <i class="fab fa-google text-danger mr-1"></i> Google Search Result Live Preview (গুগল সার্চ প্রিভিউ)
                                        </strong>
                                    </div>
                                    <div class="card-body p-3">
                                        {{-- Google Snippet Card --}}
                                        <div class="p-3 bg-white border rounded" style="font-family: Arial, sans-serif;">
                                            <div class="d-flex align-items-center mb-1 text-truncate">
                                                <div class="mr-2" style="width: 26px; height: 26px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; color: #334155;">
                                                    B
                                                </div>
                                                <div>
                                                    <div style="font-size: 13px; color: #202124; line-height: 1.2;">Granthobazar</div>
                                                    <div style="font-size: 11px; color: #4d5156; line-height: 1.2;">{{ url('/') }}</div>
                                                </div>
                                            </div>
                                            <h6 id="serpTitlePreview" class="mb-1 font-weight-normal" style="color: #1a0dab; font-size: 18px; line-height: 1.3; cursor: pointer;">
                                                {{ $settings['seo_meta_title'] ?? 'গ্রন্থবাজার — সেরা অনলাইন বইয়ের দোকান' }}
                                            </h6>
                                            <p id="serpDescPreview" class="mb-0 small" style="color: #4d5156; font-size: 13px; line-height: 1.4;">
                                                {{ $settings['seo_meta_description'] ?? 'গ্রন্থবাজার থেকে ঘরে বসেই অর্ডার করুন ইসলামিক বই, উপন্যাস ও সাহিত্য...' }}
                                            </p>
                                        </div>

                                        <div class="alert alert-info py-2 px-3 small mt-3 mb-0">
                                            <i class="fas fa-info-circle mr-1"></i> বামে টাইটেল ও ডেসক্রিপশন লিখলে গুগলে সার্চ করার পর ব্যবহারকারী ঠিক কীভাবে দেখবে তা রিয়েল-টাইমে এখানে দেখাচ্ছে।
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 2: Social Sharing & OpenGraph --}}
                    <div class="tab-pane fade" id="tab-social" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="form-group mb-3">
                                    <label for="seo_og_title" class="font-weight-bold text-dark">
                                        Social Share Title (OpenGraph Title)
                                    </label>
                                    <input type="text" name="seo_og_title" id="seo_og_title"
                                           class="form-control"
                                           value="{{ old('seo_og_title', $settings['seo_og_title'] ?? '') }}"
                                           placeholder="গ্রন্থবাজার — আপনার প্রিয় বইয়ের নির্ভরযোগ্য ঠিকানা">
                                    <small class="form-text text-muted">Facebook, WhatsApp, Messenger বা LinkedIn-এ লিংক শেয়ার করলে যে টাইটেল শো করবে।</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_og_description" class="font-weight-bold text-dark">
                                        Social Share Description (OpenGraph Description)
                                    </label>
                                    <textarea name="seo_og_description" id="seo_og_description"
                                              class="form-control" rows="3"
                                              placeholder="সেরা মূল্যে পছন্দের সব বই কিনুন গ্রন্থবাজার থেকে...">{{ old('seo_og_description', $settings['seo_og_description'] ?? '') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="seo_twitter_handle" class="font-weight-bold text-dark">
                                            Twitter / X Creator Handle
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white"><i class="fab fa-twitter text-info"></i></span>
                                            </div>
                                            <input type="text" name="seo_twitter_handle" id="seo_twitter_handle"
                                                   class="form-control"
                                                   value="{{ old('seo_twitter_handle', $settings['seo_twitter_handle'] ?? '@granthobazar') }}"
                                                   placeholder="@granthobazar">
                                        </div>
                                    </div>

                                    <div class="col-md-6 form-group mb-3">
                                        <label for="seo_twitter_card_type" class="font-weight-bold text-dark">
                                            Twitter Card Format
                                        </label>
                                        <select name="seo_twitter_card_type" id="seo_twitter_card_type" class="form-control">
                                            <option value="summary_large_image" {{ ($settings['seo_twitter_card_type'] ?? '') === 'summary_large_image' ? 'selected' : '' }}>
                                                Summary with Large Image (বড় ছবি সহ - রিকমেন্ডেড)
                                            </option>
                                            <option value="summary" {{ ($settings['seo_twitter_card_type'] ?? '') === 'summary' ? 'selected' : '' }}>
                                                Standard Summary (ছোট ছবি)
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_og_image_file" class="font-weight-bold text-dark">
                                        Default Social Share Banner (ডিফল্ট শেয়ার ইমেজ)
                                    </label>
                                    <input type="hidden" name="seo_og_image_path" id="seo_og_image_path" value="{{ $settings['seo_og_image'] ?? '' }}">

                                    {{-- Browse Media Library Button --}}
                                    <div class="mb-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-og-media-picker">
                                            <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                                        </button>
                                    </div>

                                    <div class="custom-file">
                                        <input type="file" name="seo_og_image_file" id="seo_og_image_file"
                                               class="custom-file-input"
                                               accept="image/jpeg,image/png,image/jpg,image/webp"
                                               onchange="previewOgImage(this);">
                                        <label class="custom-file-label" for="seo_og_image_file">or choose from computer (কম্পিউটার থেকে আপলোড)</label>
                                    </div>
                                    <small class="form-text text-muted mt-1">প্রস্তাবিত সাইজ: ১২০০ x ৬৩০ পিক্সেল (JPG/PNG/WebP)।</small>
                                </div>
                            </div>

                            {{-- Social Card Preview Box --}}
                            <div class="col-lg-5">
                                <div class="card bg-light border shadow-sm" style="border-radius: 8px;">
                                    <div class="card-header bg-white py-2 px-3">
                                        <strong class="text-dark small font-weight-bold">
                                            <i class="fab fa-facebook text-primary mr-1"></i> Social Feed Share Card Preview
                                        </strong>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="bg-white border rounded overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                            <div style="height: 180px; background: #e2e8f0; position: relative; overflow: hidden;">
                                                @php
                                                    $ogImg = !empty($settings['seo_og_image']) ? asset('storage/' . $settings['seo_og_image']) : 'https://placehold.co/1200x630/1e293b/ffffff?text=Granthobazar+Social+Banner';
                                                @endphp
                                                <img src="{{ $ogImg }}" alt="Social Share Banner" id="ogImagePreview"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div class="p-3 bg-light border-top">
                                                <div class="text-uppercase text-muted" style="font-size: 10.5px; letter-spacing: 0.5px;">{{ request()->getHost() }}</div>
                                                <strong id="ogTitlePreview" class="d-block text-dark text-truncate mt-1" style="font-size: 14px;">
                                                    {{ $settings['seo_og_title'] ?? 'গ্রন্থবাজার — আপনার প্রিয় বইয়ের নির্ভরযোগ্য ঠিকানা' }}
                                                </strong>
                                                <p id="ogDescPreview" class="text-muted small mb-0 text-truncate mt-1" style="font-size: 12px;">
                                                    {{ $settings['seo_og_description'] ?? 'সেরা মূল্যে পছন্দের সব বই কিনুন গ্রন্থবাজার থেকে...' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 3: Webmaster & Analytics --}}
                    <div class="tab-pane fade" id="tab-webmaster" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 form-group mb-4">
                                <label for="seo_google_verification" class="font-weight-bold text-dark">
                                    <i class="fab fa-google text-danger mr-1"></i> Google Search Console Verification Code
                                </label>
                                <input type="text" name="seo_google_verification" id="seo_google_verification"
                                       class="form-control"
                                       value="{{ old('seo_google_verification', $settings['seo_google_verification'] ?? '') }}"
                                       placeholder="google-site-verification=abc123xyz...">
                                <small class="form-text text-muted">HTML Tag ভেরিফিকেশনের জন্য মেটা কোডটি এখানে দিন।</small>
                            </div>

                            <div class="col-md-6 form-group mb-4">
                                <label for="seo_bing_verification" class="font-weight-bold text-dark">
                                    <i class="fab fa-microsoft text-primary mr-1"></i> Bing Webmaster Verification Code
                                </label>
                                <input type="text" name="seo_bing_verification" id="seo_bing_verification"
                                       class="form-control"
                                       value="{{ old('seo_bing_verification', $settings['seo_bing_verification'] ?? '') }}"
                                       placeholder="msvalidate.01=...">
                            </div>

                            <div class="col-md-4 form-group mb-4">
                                <label for="seo_ga4_id" class="font-weight-bold text-dark">
                                    <i class="fas fa-chart-line text-warning mr-1"></i> Google Analytics 4 (GA4) ID
                                </label>
                                <input type="text" name="seo_ga4_id" id="seo_ga4_id"
                                       class="form-control"
                                       value="{{ old('seo_ga4_id', $settings['seo_ga4_id'] ?? '') }}"
                                       placeholder="G-XXXXXXXXXX">
                                <small class="form-text text-muted">যেমন: <code>G-ABC1234567</code></small>
                            </div>

                            <div class="col-md-4 form-group mb-4">
                                <label for="seo_gtm_id" class="font-weight-bold text-dark">
                                    <i class="fas fa-tags text-primary mr-1"></i> Google Tag Manager (GTM) Container ID
                                </label>
                                <input type="text" name="seo_gtm_id" id="seo_gtm_id"
                                       class="form-control"
                                       value="{{ old('seo_gtm_id', $settings['seo_gtm_id'] ?? '') }}"
                                       placeholder="GTM-XXXXXXX">
                                <small class="form-text text-muted">যেমন: <code>GTM-ABCDEF1</code></small>
                            </div>

                            <div class="col-md-4 form-group mb-4">
                                <label for="seo_facebook_pixel" class="font-weight-bold text-dark">
                                    <i class="fab fa-facebook-square text-primary mr-1"></i> Meta / Facebook Pixel ID
                                </label>
                                <input type="text" name="seo_facebook_pixel" id="seo_facebook_pixel"
                                       class="form-control"
                                       value="{{ old('seo_facebook_pixel', $settings['seo_facebook_pixel'] ?? '') }}"
                                       placeholder="123456789012345">
                                <small class="form-text text-muted">১৫-১৬ ডিজিটের ফেসবুক পিক্সেল আইডি দিন।</small>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 4: Robots.txt --}}
                    <div class="tab-pane fade" id="tab-robots" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                            <label for="seo_robots_txt" class="font-weight-bold text-dark mb-0">
                                <i class="fas fa-robot text-secondary mr-1"></i> Robots.txt Content Editor
                            </label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary" onclick="loadRobotsPreset('ecommerce');">
                                    Standard E-Commerce Preset
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="loadRobotsPreset('allow_all');">
                                    Allow All
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="loadRobotsPreset('staging');">
                                    Disallow Staging
                                </button>
                            </div>
                        </div>
                        <textarea name="seo_robots_txt" id="seo_robots_txt"
                                  class="form-control font-monospace" rows="10"
                                  style="font-family: 'Courier New', monospace; font-size: 13px; background: #0f172a; color: #38bdf8; border-radius: 6px;">{{ old('seo_robots_txt', $settings['seo_robots_txt'] ?? '') }}</textarea>
                        <small class="form-text text-muted mt-2">
                            <i class="fas fa-info-circle mr-1"></i> <code>%sitemap_url%</code> ট্যাগটি স্বয়ংক্রিয়ভাবে আপনার লাইভ সাইটম্যাপ URL দিয়ে প্রতিস্থাপিত হবে।
                        </small>
                    </div>

                    {{-- TAB 5: XML Sitemaps Hub --}}
                    <div class="tab-pane fade" id="tab-sitemap" role="tabpanel">
                        <div class="alert alert-info py-2 px-3 small mb-4">
                            <i class="fas fa-check-circle mr-1"></i> গ্রন্থবাজারে সাইটম্যাপ স্বয়ংক্রিয়ভাবে ডাটাবেজ থেকে ডায়নামিক XML ফরম্যাটে তৈরি হয়। নতুন বই বা ক্যাটাগরি যুক্ত হলে সাইটম্যাপ অটো-আপডেট হয়ে যাবে।
                        </div>

                        <div class="row">
                            {{-- Sitemap Index --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-primary"><i class="fas fa-sitemap mr-1"></i> Main Sitemap Index</strong>
                                            <code class="small text-muted">{{ url('/sitemap.xml') }}</code>
                                        </div>
                                        <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-xs btn-outline-primary font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Products Sitemap --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="fas fa-book mr-1 text-success"></i> Products / Books Sitemap</strong>
                                            <span class="badge badge-success px-2 py-1 small">{{ $counts['products'] }} Books Indexed</span>
                                        </div>
                                        <a href="{{ url('/sitemap-products.xml') }}" target="_blank" class="btn btn-xs btn-outline-success font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Categories Sitemap --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="fas fa-folder mr-1 text-warning"></i> Categories Sitemap</strong>
                                            <span class="badge badge-warning px-2 py-1 small">{{ $counts['categories'] }} Categories</span>
                                        </div>
                                        <a href="{{ url('/sitemap-categories.xml') }}" target="_blank" class="btn btn-xs btn-outline-warning font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Authors Sitemap --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="fas fa-user-edit mr-1 text-info"></i> Authors Sitemap</strong>
                                            <span class="badge badge-info px-2 py-1 small">{{ $counts['authors'] }} Authors</span>
                                        </div>
                                        <a href="{{ url('/sitemap-authors.xml') }}" target="_blank" class="btn btn-xs btn-outline-info font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Publishers Sitemap --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="fas fa-building mr-1 text-secondary"></i> Publishers Sitemap</strong>
                                            <span class="badge badge-secondary px-2 py-1 small">{{ $counts['publishers'] }} Publishers</span>
                                        </div>
                                        <a href="{{ url('/sitemap-publishers.xml') }}" target="_blank" class="btn btn-xs btn-outline-secondary font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Static Pages Sitemap --}}
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-none border h-100">
                                    <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block text-dark"><i class="fas fa-file-alt mr-1 text-dark"></i> Core Pages Sitemap</strong>
                                            <span class="badge badge-light border text-muted px-2 py-1 small">{{ $counts['pages'] }} Pages</span>
                                        </div>
                                        <a href="{{ url('/sitemap-pages.xml') }}" target="_blank" class="btn btn-xs btn-outline-dark font-weight-bold">
                                            Open XML
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 6: Schema.org Structured Data --}}
                    <div class="tab-pane fade" id="tab-schema" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="seo_schema_type" class="font-weight-bold text-dark">
                                    Organization / Business Schema Type
                                </label>
                                <select name="seo_schema_type" id="seo_schema_type" class="form-control">
                                    <option value="BookStore" {{ ($settings['seo_schema_type'] ?? '') === 'BookStore' ? 'selected' : '' }}>
                                        📚 BookStore (অনলাইন বইয়ের দোকান - রিকমেন্ডেড)
                                    </option>
                                    <option value="OnlineStore" {{ ($settings['seo_schema_type'] ?? '') === 'OnlineStore' ? 'selected' : '' }}>
                                        🛍️ OnlineStore (সাধারণ অনলাইন শপ)
                                    </option>
                                    <option value="Organization" {{ ($settings['seo_schema_type'] ?? '') === 'Organization' ? 'selected' : '' }}>
                                        🏢 Organization (কোম্পানি / প্রতিষ্ঠান)
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="seo_schema_store_name" class="font-weight-bold text-dark">
                                    Store / Brand Name
                                </label>
                                <input type="text" name="seo_schema_store_name" id="seo_schema_store_name"
                                       class="form-control"
                                       value="{{ old('seo_schema_store_name', $settings['seo_schema_store_name'] ?? 'Granthobazar') }}"
                                       placeholder="Granthobazar">
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="seo_schema_phone" class="font-weight-bold text-dark">
                                    Customer Service Phone
                                </label>
                                <input type="text" name="seo_schema_phone" id="seo_schema_phone"
                                       class="form-control"
                                       value="{{ old('seo_schema_phone', $settings['seo_schema_phone'] ?? '+8801XXXXXXXXX') }}"
                                       placeholder="+8801XXXXXXXXX">
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="seo_schema_price_range" class="font-weight-bold text-dark">
                                    Price Range Currency
                                </label>
                                <input type="text" name="seo_schema_price_range" id="seo_schema_price_range"
                                       class="form-control"
                                       value="{{ old('seo_schema_price_range', $settings['seo_schema_price_range'] ?? '৳ - ৳৳৳') }}"
                                       placeholder="৳ - ৳৳৳">
                            </div>

                            <div class="col-12 form-group mb-3">
                                <label for="seo_schema_address" class="font-weight-bold text-dark">
                                    Physical Address (অফিসের ঠিকানা)
                                </label>
                                <input type="text" name="seo_schema_address" id="seo_schema_address"
                                       class="form-control"
                                       value="{{ old('seo_schema_address', $settings['seo_schema_address'] ?? 'Dhaka, Bangladesh') }}"
                                       placeholder="Dhaka, Bangladesh">
                            </div>

                            <div class="col-md-6">
                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" class="custom-control-input" id="seo_enable_product_schema"
                                           name="seo_enable_product_schema" value="1"
                                           {{ ($settings['seo_enable_product_schema'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold text-dark" for="seo_enable_product_schema">
                                        Enable Product / Book Rich Snippets (বইয়ের স্টার রেটিং ও মূল্য মার্কআপ)
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" class="custom-control-input" id="seo_enable_breadcrumb_schema"
                                           name="seo_enable_breadcrumb_schema" value="1"
                                           {{ ($settings['seo_enable_breadcrumb_schema'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold text-dark" for="seo_enable_breadcrumb_schema">
                                        Enable BreadcrumbList Schema (ক্যাটাগরি ট্রেইল মার্কআপ)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light text-right p-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm" style="font-size: 14px;">
                    <i class="fas fa-save mr-1"></i> Save SEO Settings (সংরক্ষণ করুন)
                </button>
            </div>
        </div>
    </form>

    @include('admin::media.partials.picker-modal')
@stop

@section('js')
    <script>
        function updateCharCounters() {
            var title = $('#seo_meta_title').val() || '';
            var desc = $('#seo_meta_description').val() || '';

            $('#titleCounter').text(title.length + ' / 60');
            $('#descCounter').text(desc.length + ' / 160');

            // Update live SERP preview
            $('#serpTitlePreview').text(title || 'গ্রন্থবাজার — সেরা অনলাইন বইয়ের দোকান');
            $('#serpDescPreview').text(desc || 'গ্রন্থবাজার থেকে ঘরে বসেই অর্ডার করুন ইসলামিক বই...');

            // Update Social preview
            var ogTitle = $('#seo_og_title').val() || title;
            var ogDesc = $('#seo_og_description').val() || desc;
            $('#ogTitlePreview').text(ogTitle);
            $('#ogDescPreview').text(ogDesc);
        }

        function previewOgImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#ogImagePreview').attr('src', e.target.result);
                    $('#seo_og_image_path').val('');
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }

        // OG Image Media Picker
        document.getElementById('btn-open-og-media-picker')?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Social Share Banner from Media Library',
                    buttonText: 'Use as Social Banner',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            var path = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                            $('#seo_og_image_path').val(path);
                            $('#ogImagePreview').attr('src', selectedItem.url);
                            $('#seo_og_image_file').val('');
                            $('#seo_og_image_file').next('.custom-file-label').text('Selected: ' + (selectedItem.file_name || 'Media Image'));
                        }
                    }
                });
            }
        });

        function loadRobotsPreset(type) {
            var content = '';
            if (type === 'ecommerce') {
                content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /checkout/\nDisallow: /customer/\nDisallow: /cart/\n\nSitemap: %sitemap_url%";
            } else if (type === 'allow_all') {
                content = "User-agent: *\nAllow: /\n\nSitemap: %sitemap_url%";
            } else if (type === 'staging') {
                content = "User-agent: *\nDisallow: /";
            }
            $('#seo_robots_txt').val(content);
        }

        $(function () {
            updateCharCounters();

            $('#seo_meta_title, #seo_meta_description, #seo_og_title, #seo_og_description').on('input', function () {
                updateCharCounters();
            });
        });
    </script>
@stop
