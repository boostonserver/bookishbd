@extends('adminlte::page')

@section('title', 'Footer & Trust Bar (ফুটার ও ট্রাস্ট বার সেটিংস)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-columns mr-2 text-primary"></i>Footer & Trust Bar (ফুটার ও ট্রাস্ট বার সেটিংস)
            </h1>
            <small class="text-muted">
                ওয়েবসাইটের নিচের ফুটার, ট্রাস্ট বার, সামাজিক যোগাযোগ লিঙ্ক, মেনু শিরোনাম ও কপিরাইট বার্তা পরিচালনা করুন।
            </small>
        </div>
        <div>
            <a href="{{ route('admin.appearance.menus.index') }}" class="btn btn-sm btn-outline-info font-weight-bold shadow-sm mr-2">
                <i class="fas fa-bars mr-1"></i> Manage Footer Menus
            </a>
            <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold shadow-sm">
                <i class="fas fa-external-link-alt mr-1"></i> View Live Store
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

    <form action="{{ route('admin.appearance.footer.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Main Column --}}
            <div class="col-lg-8">

                {{-- 1. Top Trust Bar Section --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-shield-alt mr-2 text-warning"></i>১. শীর্ষ ট্রাস্ট বার (Top Trust Bar)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $trustBarEnabled = data_get($settings, 'footer_trust_bar_enabled.value', '1') !== '0';
                        @endphp
                        <div class="custom-control custom-switch mb-4 p-2 bg-light rounded border">
                            <input type="checkbox" class="custom-control-input" id="footer_trust_bar_enabled"
                                   name="settings[footer_trust_bar_enabled]" value="1"
                                   {{ $trustBarEnabled ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark ml-2" for="footer_trust_bar_enabled" style="font-size: 15px; cursor: pointer;">
                                Enable Top Trust Bar (ট্রাস্ট বার সক্রিয় রাখুন)
                            </label>
                            <small class="d-block text-muted ml-4">অন থাকলে ফুটারের ঠিক উপরে ৪টি সুবিধার ট্রাস্ট ব্যাজ দৃশ্যমান থাকবে।</small>
                        </div>

                        <div class="row">
                            {{-- Trust Item 1 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light">
                                    <span class="badge badge-warning mb-2 font-weight-bold">ফিচার ১ (ডেলিভারি)</span>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Title (শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_1_title]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_1_title', data_get($settings, 'footer_trust_1_title.value', 'দ্রুত ডেলিভারি')) }}">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="font-weight-bold text-xs text-dark">Subtitle (উপ-শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_1_subtitle]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_1_subtitle', data_get($settings, 'footer_trust_1_subtitle.value', 'সারা দেশে দ্রুততম সময়ে পৌঁছে দেওয়া হয়')) }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Trust Item 2 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light">
                                    <span class="badge badge-warning mb-2 font-weight-bold">ফিচার ২ (আসল পণ্য)</span>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Title (শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_2_title]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_2_title', data_get($settings, 'footer_trust_2_title.value', '১০০% আসল বই')) }}">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="font-weight-bold text-xs text-dark">Subtitle (উপ-শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_2_subtitle]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_2_subtitle', data_get($settings, 'footer_trust_2_subtitle.value', 'সরাসরি প্রকাশনী থেকে সংগৃহীত খাঁটি বই')) }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Trust Item 3 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light">
                                    <span class="badge badge-warning mb-2 font-weight-bold">ফিচার ৩ (নিরাপদ পেমেন্ট)</span>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Title (শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_3_title]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_3_title', data_get($settings, 'footer_trust_3_title.value', 'নিরাপদ পেমেন্ট')) }}">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="font-weight-bold text-xs text-dark">Subtitle (উপ-শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_3_subtitle]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_3_subtitle', data_get($settings, 'footer_trust_3_subtitle.value', 'বিকাশ, নগদ ও কার্ডে ১০০% সিকিউর পে')) }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Trust Item 4 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light">
                                    <span class="badge badge-warning mb-2 font-weight-bold">ফিচার ৪ (রিটার্ন)</span>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Title (শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_4_title]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_4_title', data_get($settings, 'footer_trust_4_title.value', 'সহজ রিটার্ন')) }}">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="font-weight-bold text-xs text-dark">Subtitle (উপ-শিরোনাম)</label>
                                        <input type="text" name="settings[footer_trust_4_subtitle]"
                                               class="form-control form-control-sm"
                                               value="{{ old('settings.footer_trust_4_subtitle', data_get($settings, 'footer_trust_4_subtitle.value', 'কোনো ত্রুটি পেলে দ্রুত পরিবর্তনের সুযোগ')) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Column 1: Brand & About --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-store mr-2 text-primary"></i>২. কলাম ১ - সাইট পরিচিতি ও সোশ্যাল মিডিয়া (Brand Column)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-4">
                            <label for="footer_about_text" class="font-weight-bold text-dark">
                                About Text (সাইট পরিচিতি বিবরণ)
                            </label>
                            <textarea name="settings[footer_about_text]" id="footer_about_text" rows="3" class="form-control"
                                      placeholder="বাংলাদেশের সেরা ও নির্ভরযোগ্য বইয়ের ই-কমার্স প্ল্যাটফর্ম...">{{ old('settings.footer_about_text', data_get($settings, 'footer_about_text.value', 'বাংলাদেশের সেরা ও নির্ভরযোগ্য বইয়ের ই-কমার্স প্ল্যাটফর্ম। বিশুদ্ধ জ্ঞান ও আত্মশুদ্ধির পথচলায় গ্রন্থবাজার সবসময় আপনার পাশে।')) }}</textarea>
                            <small class="form-text text-muted">লোগোর ঠিক নিচে এই সংক্ষিপ্ত পরিচিতি বার্তাটি প্রদর্শিত হয়।</small>
                        </div>

                        <hr class="my-4">
                        <h6 class="font-weight-bold text-dark mb-3">
                            <i class="fas fa-share-alt mr-1 text-info"></i> সোশ্যাল মিডিয়া লিঙ্কসমূহ (Social Media Links)
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-xs text-dark"><i class="fab fa-facebook text-primary mr-1"></i> Facebook Page URL</label>
                                <input type="url" name="settings[social_facebook_url]" class="form-control form-control-sm"
                                       value="{{ old('settings.social_facebook_url', data_get($settings, 'social_facebook_url.value', 'https://facebook.com')) }}"
                                       placeholder="https://facebook.com/yourpage">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-xs text-dark"><i class="fab fa-youtube text-danger mr-1"></i> YouTube Channel URL</label>
                                <input type="url" name="settings[social_youtube_url]" class="form-control form-control-sm"
                                       value="{{ old('settings.social_youtube_url', data_get($settings, 'social_youtube_url.value', 'https://youtube.com')) }}"
                                       placeholder="https://youtube.com/@yourchannel">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-xs text-dark"><i class="fab fa-whatsapp text-success mr-1"></i> WhatsApp Link / Number</label>
                                <input type="text" name="settings[social_whatsapp_url]" class="form-control form-control-sm"
                                       value="{{ old('settings.social_whatsapp_url', data_get($settings, 'social_whatsapp_url.value', 'https://wa.me/8801338710422')) }}"
                                       placeholder="https://wa.me/8801XXXXXXXXX">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-xs text-dark"><i class="fab fa-instagram text-danger mr-1"></i> Instagram URL (ঐচ্ছিক)</label>
                                <input type="url" name="settings[social_instagram_url]" class="form-control form-control-sm"
                                       value="{{ old('settings.social_instagram_url', data_get($settings, 'social_instagram_url.value', '')) }}"
                                       placeholder="https://instagram.com/yourprofile">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-xs text-dark"><i class="fab fa-twitter text-info mr-1"></i> Twitter / X URL (ঐচ্ছিক)</label>
                                <input type="url" name="settings[social_twitter_url]" class="form-control form-control-sm"
                                       value="{{ old('settings.social_twitter_url', data_get($settings, 'social_twitter_url.value', '')) }}"
                                       placeholder="https://x.com/yourprofile">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Columns 2 & 3: Quick Links & Customer Service --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-list mr-2 text-success"></i>৩. কলাম ২ ও ৩ - মেনু লিঙ্ক ও কাস্টমার সাপোর্ট
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            {{-- Col 2 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light h-100">
                                    <h6 class="font-weight-bold text-dark mb-2">কলাম ২ (দ্রুত লিঙ্কসমূহ)</h6>
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-xs text-dark">Column 2 Heading (কলাম শিরোনাম)</label>
                                        <input type="text" name="settings[footer_col2_title]" class="form-control form-control-sm"
                                               value="{{ old('settings.footer_col2_title', data_get($settings, 'footer_col2_title.value', 'দ্রুত লিঙ্কসমূহ')) }}">
                                    </div>
                                    <div class="p-2 bg-white rounded border">
                                        <small class="text-muted d-block mb-1">
                                            <i class="fas fa-info-circle text-info mr-1"></i> এই কলামের লিঙ্কগুলো <strong>Appearance &gt; Menus</strong> থেকে <code>Footer Column 1</code> লোকেশনে মেনু অ্যাসাইন করে ইচ্ছেমতো পরিবর্তন করা যায়।
                                        </small>
                                        <a href="{{ route('admin.appearance.menus.index') }}" class="btn btn-xs btn-outline-primary mt-1">
                                            মেনু বিল্ডার খুলুন &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Col 3 --}}
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light h-100">
                                    <h6 class="font-weight-bold text-dark mb-2">কলাম ৩ (গ্রাহক সেবা ও সহায়তা)</h6>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Column 3 Heading (কলাম শিরোনাম)</label>
                                        <input type="text" name="settings[footer_col3_title]" class="form-control form-control-sm"
                                               value="{{ old('settings.footer_col3_title', data_get($settings, 'footer_col3_title.value', 'গ্রাহক সেবা ও সহায়তা')) }}">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="font-weight-bold text-xs text-dark">Footer Hotline (হটলাইন নম্বর)</label>
                                        <input type="text" name="settings[footer_support_phone]" class="form-control form-control-sm"
                                               value="{{ old('settings.footer_support_phone', data_get($settings, 'footer_support_phone.value', data_get($settings, 'support_phone.value', '০১৩৩৮-৭১০৪২২'))) }}"
                                               placeholder="০১৩৩৮-৭১০৪২২">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-xs text-dark">Footer Email (সাপোর্ট ইমেইল)</label>
                                        <input type="email" name="settings[footer_support_email]" class="form-control form-control-sm"
                                               value="{{ old('settings.footer_support_email', data_get($settings, 'footer_support_email.value', data_get($settings, 'support_email.value', 'support@granthobazar.com'))) }}"
                                               placeholder="support@granthobazar.com">
                                    </div>
                                    <div class="p-2 bg-white rounded border">
                                        <small class="text-muted d-block mb-1">
                                            <i class="fas fa-info-circle text-info mr-1"></i> কাস্টম লিঙ্ক যোগ করতে <strong>Appearance &gt; Menus</strong> থেকে <code>Footer Column 2</code> লোকেশন ব্যবহার করতে পারেন।
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Column 4: Payment & Delivery Partners --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-credit-card mr-2 text-warning"></i>৪. কলাম ৪ - পেমেন্ট ও ডেলিভারি পার্টনার
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="footer_payment_title" class="font-weight-bold text-dark">
                                Column 4 Heading (কলাম শিরোনাম)
                            </label>
                            <input type="text" name="settings[footer_payment_title]" id="footer_payment_title"
                                   class="form-control"
                                   value="{{ old('settings.footer_payment_title', data_get($settings, 'footer_payment_title.value', 'পেমেন্ট ও ডেলিভারি পার্টনার')) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="footer_payment_text" class="font-weight-bold text-dark">
                                Description Text (বিবরণ টেক্সট)
                            </label>
                            <textarea name="settings[footer_payment_text]" id="footer_payment_text" rows="2" class="form-control"
                                      placeholder="বিকাশ, নগদ, রকেট, ডেবিট/ক্রেডিট কার্ড...">{{ old('settings.footer_payment_text', data_get($settings, 'footer_payment_text.value', 'বিকাশ, নগদ, রকেট, ডেবিট/ক্রেডিট কার্ড এবং ক্যাশ অন ডেলিভারির মাধ্যমে সারাদেশে নিরাপদ হোম ডেলিভারি।')) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- 5. Bottom Copyright & Legal Links --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-copyright mr-2 text-secondary"></i>৫. ফুটার বটম বার - কপিরাইট ও পলিসি
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="footer_copyright_text" class="font-weight-bold text-dark">
                                Copyright Text (কপিরাইট বার্তা)
                            </label>
                            <input type="text" name="settings[footer_copyright_text]" id="footer_copyright_text"
                                   class="form-control"
                                   value="{{ old('settings.footer_copyright_text', data_get($settings, 'footer_copyright_text.value', '© {year} Granthobazar (গ্রন্থবাজার). সর্বস্বত্ব সংরক্ষিত।')) }}">
                            <small class="form-text text-muted">টিপ: <code>{year}</code> লিখলে স্বয়ংক্রিয়ভাবে চলতি বছর (যেমন: {{ date('Y') }}) বসে যাবে।</small>
                        </div>

                        @php
                            $policyEnabled = data_get($settings, 'footer_policy_links_enabled.value', '1') !== '0';
                        @endphp
                        <div class="custom-control custom-switch mb-2 p-2 bg-light rounded border">
                            <input type="checkbox" class="custom-control-input" id="footer_policy_links_enabled"
                                   name="settings[footer_policy_links_enabled]" value="1"
                                   {{ $policyEnabled ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark ml-2" for="footer_policy_links_enabled" style="font-size: 14px; cursor: pointer;">
                                Show Legal & Policy Links (শর্তাবলী, গোপনীয়তা ও রিটার্ন পলিসি লিঙ্ক প্রদর্শন করুন)
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Column --}}
            <div class="col-lg-4">
                {{-- Quick Save Card --}}
                <div class="card shadow-sm border mb-4 sticky-top" style="top: 20px; border-radius: 8px; z-index: 10;">
                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="card-title font-weight-bold mb-0" style="font-size: 16px;">
                            <i class="fas fa-save mr-2 text-warning"></i>Actions & Preview
                        </h5>
                    </div>
                    <div class="card-body p-3">
                        <button type="submit" class="btn btn-success btn-block font-weight-bold shadow-sm py-2 mb-2">
                            <i class="fas fa-save mr-1"></i> Save Footer Settings
                        </button>
                        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary btn-block font-weight-bold btn-sm mb-3">
                            <i class="fas fa-eye mr-1"></i> Preview Storefront
                        </a>

                        <hr>
                        <div class="small text-muted">
                            <p class="font-weight-bold text-dark mb-1">
                                <i class="fas fa-lightbulb text-warning mr-1"></i> গুরুত্বপূর্ণ টিপস:
                            </p>
                            <ul class="pl-3 mb-0">
                                <li>ফুটার সেভ করার সাথে সাথে লাইভ স্টোরফ্রন্টে আপডেট প্রতিফলিত হবে।</li>
                                <li>কলাম ২ ও ৩ এর লিঙ্ক কাস্টমাইজ করতে <strong>Appearance &gt; Menus</strong> ব্যবহার করুন।</li>
                                <li>কপিরাইট টেক্সটে <code>{year}</code> ট্যাগ রাখলে প্রতি বছর নিজে থেকেই সাল আপডেট হবে।</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop
