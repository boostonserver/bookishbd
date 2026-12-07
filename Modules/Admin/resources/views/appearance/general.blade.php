@extends('adminlte::page')

@section('title', 'General Appearance (সাইট পরিচিতি ও লোগো)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-paint-brush mr-2 text-primary"></i>General Appearance (সাইট পরিচিতি ও লোগো)
            </h1>
            <small class="text-muted">
                সাইটের নাম, ট্যাগলাইন, ব্র্যান্ড লোগো, ফেভিকন, টাইমজোন ও ভাষা পরিচালনা করুন।
            </small>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold shadow-sm">
            <i class="fas fa-external-link-alt mr-1"></i> View Live Store
        </a>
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

    <form action="{{ route('admin.appearance.general.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Left Column: Site Identity & Regional --}}
            <div class="col-lg-7">
                {{-- Site Identity --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-id-card mr-2 text-primary"></i>Site Identity (সাইট পরিচিতি)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="site_name" class="font-weight-bold text-dark">
                                Site Name (সাইটের নাম) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="settings[site_name]" id="site_name"
                                   class="form-control"
                                   value="{{ old('settings.site_name', data_get($settings, 'site_name.value', 'Granthobazar')) }}"
                                   placeholder="Granthobazar" required>
                            <small class="form-text text-muted">এটি ব্রাউজার ট্যাব, মেটা ট্যাগ ও ইনভয়েসে প্রধান নাম হিসেবে প্রদর্শিত হবে।</small>
                        </div>

                        <div class="form-group mb-0">
                            <label for="site_tagline" class="font-weight-bold text-dark">
                                Site Tagline (ট্যাগলাইন / স্লোগান)
                            </label>
                            <input type="text" name="settings[site_tagline]" id="site_tagline"
                                   class="form-control"
                                   value="{{ old('settings.site_tagline', data_get($settings, 'site_tagline.value', '')) }}"
                                   placeholder="বাংলাদেশের বিশ্বস্ত অনলাইন বইয়ের দোকান">
                            <small class="form-text text-muted">সাইটের মূল ভাব বা স্লোগান।</small>
                        </div>
                    </div>
                </div>

                {{-- Localization & Formats --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-globe-asia mr-2 text-success"></i>Timezone & Localization (সময় ও ভাষা)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="timezone" class="font-weight-bold text-dark">
                                    Timezone (টাইমজোন) <span class="text-danger">*</span>
                                </label>
                                <select name="settings[timezone]" id="timezone" class="form-control">
                                    @php $currentTz = data_get($settings, 'timezone.value', 'Asia/Dhaka'); @endphp
                                    <option value="Asia/Dhaka" {{ $currentTz === 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (GMT+6 - Bangladesh)</option>
                                    <option value="UTC" {{ $currentTz === 'UTC' ? 'selected' : '' }}>UTC (GMT+0)</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="default_locale" class="font-weight-bold text-dark">
                                    Default Language (ডিফল্ট ভাষা) <span class="text-danger">*</span>
                                </label>
                                <select name="settings[default_locale]" id="default_locale" class="form-control">
                                    @php $currentLocale = data_get($settings, 'default_locale.value', 'en'); @endphp
                                    <option value="bn" {{ $currentLocale === 'bn' ? 'selected' : '' }}>বাংলা (Bangla)</option>
                                    <option value="en" {{ $currentLocale === 'en' ? 'selected' : '' }}>English (ইংরেজি)</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group mb-0">
                                <label for="date_format" class="font-weight-bold text-dark">
                                    Date Format (তারিখের ফরম্যাট)
                                </label>
                                <select name="settings[date_format]" id="date_format" class="form-control">
                                    @php $currentDateFormat = data_get($settings, 'date_format.value', 'd M Y'); @endphp
                                    <option value="d M Y" {{ $currentDateFormat === 'd M Y' ? 'selected' : '' }}>16 Jul 2026 (d M Y)</option>
                                    <option value="d/m/Y" {{ $currentDateFormat === 'd/m/Y' ? 'selected' : '' }}>16/07/2026 (d/m/Y)</option>
                                    <option value="Y-m-d" {{ $currentDateFormat === 'Y-m-d' ? 'selected' : '' }}>2026-07-16 (Y-m-d)</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group mb-0">
                                <label for="time_format" class="font-weight-bold text-dark">
                                    Time Format (সময়ের ফরম্যাট)
                                </label>
                                <select name="settings[time_format]" id="time_format" class="form-control">
                                    @php $currentTimeFormat = data_get($settings, 'time_format.value', 'h:i A'); @endphp
                                    <option value="h:i A" {{ $currentTimeFormat === 'h:i A' ? 'selected' : '' }}>12-hour (06:30 PM)</option>
                                    <option value="H:i" {{ $currentTimeFormat === 'H:i' ? 'selected' : '' }}>24-hour (18:30)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Storefront Grid & Display Settings --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-th-large mr-2 text-warning"></i>Storefront Product Display & Grid (বই ও পণ্য প্রদর্শন সেটিংস)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="homepage_newly_released_limit" class="font-weight-bold text-dark">
                                    Homepage New Books Count (হোমপেজে নতুন প্রকাশিত বই) <span class="text-danger">*</span>
                                </label>
                                @php $currentHomeLimit = (int) data_get($settings, 'homepage_newly_released_limit.value', 12); @endphp
                                <select name="settings[homepage_newly_released_limit]" id="homepage_newly_released_limit" class="form-control">
                                    <option value="6" {{ $currentHomeLimit === 6 ? 'selected' : '' }}>৬ টি বই (১ লাইন)</option>
                                    <option value="12" {{ $currentHomeLimit === 12 ? 'selected' : '' }}>১২ টি বই (২ লাইন - প্রস্তাবিত)</option>
                                    <option value="18" {{ $currentHomeLimit === 18 ? 'selected' : '' }}>১৮ টি বই (৩ লাইন)</option>
                                    <option value="24" {{ $currentHomeLimit === 24 ? 'selected' : '' }}>২৪ টি বই (৪ লাইন)</option>
                                </select>
                                <small class="form-text text-muted">ডেস্কটপে প্রতি লাইনে ৬টি বই থাকায় কোনো ফাঁকা গ্যাপ এড়াতে এটি সর্বদা ৬ এর গুণিতকে প্রদর্শিত হয়।</small>
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="catalog_products_per_page" class="font-weight-bold text-dark">
                                    Catalog Pages Per Page (ক্যাটাগরি ও আর্কাইভ পেজে বই) <span class="text-danger">*</span>
                                </label>
                                @php $currentCatalogPerPage = (int) data_get($settings, 'catalog_products_per_page.value', 24); @endphp
                                <select name="settings[catalog_products_per_page]" id="catalog_products_per_page" class="form-control">
                                    <option value="12" {{ $currentCatalogPerPage === 12 ? 'selected' : '' }}>১২ টি বই (২ লাইন)</option>
                                    <option value="18" {{ $currentCatalogPerPage === 18 ? 'selected' : '' }}>১৮ টি বই (৩ লাইন)</option>
                                    <option value="24" {{ $currentCatalogPerPage === 24 ? 'selected' : '' }}>২৪ টি বই (৪ লাইন - প্রস্তাবিত)</option>
                                    <option value="30" {{ $currentCatalogPerPage === 30 ? 'selected' : '' }}>৩০ টি বই (৫ লাইন)</option>
                                    <option value="36" {{ $currentCatalogPerPage === 36 ? 'selected' : '' }}>৩৬ টি বই (৬ লাইন)</option>
                                    <option value="48" {{ $currentCatalogPerPage === 48 ? 'selected' : '' }}>৪৮ টি বই (৮ লাইন)</option>
                                </select>
                                <small class="form-text text-muted">ক্যাটাগরি, লেখক, প্রকাশনী ও সার্চ রেজাল্ট পেজে প্রতি পৃষ্ঠায় কতটি বই লোড হবে।</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Logo & Favicon Assets --}}
            <div class="col-lg-5">
                {{-- Site Logo Card --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-image mr-2 text-info"></i>Site Logo (সাইট লোগো)
                        </h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        @php
                            $logoPath = data_get($settings, 'site_logo.value');
                            $logoUrl = $logoPath ? asset('storage/' . $logoPath) : asset('images/logo.png');
                        @endphp
                        <input type="hidden" name="settings[site_logo]" id="setting_site_logo" value="{{ $logoPath }}">

                        <div class="p-3 mb-3 border rounded bg-white d-flex align-items-center justify-content-center" style="min-height: 100px;">
                            <img src="{{ $logoUrl }}" alt="Site Logo" id="logoPreview" style="max-height: 70px; max-width: 100%; object-fit: contain;">
                        </div>

                        {{-- Browse Media Library Button --}}
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-logo-media-picker">
                                <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                            </button>
                        </div>

                        <div class="text-muted small font-weight-bold text-center mb-2">— অথবা কম্পিউটার থেকে আপলোড —</div>

                        <div class="custom-file text-left">
                            <input type="file" name="files[site_logo]" id="site_logo"
                                   class="custom-file-input" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                   onchange="previewDirectFile(this, '#logoPreview', '#setting_site_logo');">
                            <label class="custom-file-label" for="site_logo">Choose from computer</label>
                        </div>
                        <small class="form-text text-muted text-left mt-2">
                            প্রস্তাবিত সাইজ: 250x60px (PNG, SVG, WebP বা JPG - সর্বোচ্চ 2MB)।
                        </small>
                    </div>
                </div>

                {{-- Favicon Card --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-window-maximize mr-2 text-warning"></i>Site Favicon (ফেভিকন আইকন)
                        </h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        @php
                            $faviconPath = data_get($settings, 'favicon.value');
                            $faviconUrl = $faviconPath ? asset('storage/' . $faviconPath) : asset('favicon.ico');
                        @endphp
                        <input type="hidden" name="settings[favicon]" id="setting_favicon" value="{{ $faviconPath }}">

                        {{-- Browser Tab Mockup --}}
                        <div class="p-2 mb-3 border rounded bg-light d-flex align-items-center" style="max-width: 260px; margin: 0 auto;">
                            <div class="bg-white px-3 py-1 rounded shadow-xs border d-flex align-items-center text-truncate" style="font-size: 12px; width: 100%;">
                                <img src="{{ $faviconUrl }}" alt="Favicon" id="faviconPreview" style="width: 18px; height: 18px; object-fit: contain; margin-right: 8px;">
                                <span class="text-truncate font-weight-bold text-dark">{{ data_get($settings, 'site_name.value', 'Granthobazar') }}</span>
                            </div>
                        </div>

                        {{-- Browse Media Library Button --}}
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-favicon-media-picker">
                                <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                            </button>
                        </div>

                        <div class="text-muted small font-weight-bold text-center mb-2">— অথবা কম্পিউটার থেকে আপলোড —</div>

                        <div class="custom-file text-left">
                            <input type="file" name="files[favicon]" id="favicon"
                                   class="custom-file-input" accept="image/x-icon,image/png,image/svg+xml"
                                   onchange="previewDirectFile(this, '#faviconPreview', '#setting_favicon');">
                            <label class="custom-file-label" for="favicon">Choose from computer</label>
                        </div>
                        <small class="form-text text-muted text-left mt-2">
                            প্রস্তাবিত সাইজ: 32x32px বা 64x64px (ICO, PNG, SVG - সর্বোচ্চ 512KB)।
                        </small>
                    </div>
                </div>
            </div>

            {{-- Submit Footer --}}
            <div class="col-12 text-right">
                <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm" style="font-size: 15px;">
                    <i class="fas fa-save mr-1"></i> Save Appearance Settings (সংরক্ষণ করুন)
                </button>
            </div>
        </div>
    </form>

    @include('admin::media.partials.picker-modal')
@stop

@section('js')
    <script>
        function previewDirectFile(input, previewSelector, hiddenInputSelector) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $(previewSelector).attr('src', e.target.result);
                    $(hiddenInputSelector).val(''); // Reset media library hidden value when direct file is chosen
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }

        // Logo Media Picker
        document.getElementById('btn-open-logo-media-picker')?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Site Logo from Media Library',
                    buttonText: 'Set as Site Logo',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            var path = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                            $('#setting_site_logo').val(path);
                            $('#logoPreview').attr('src', selectedItem.url);
                            $('#site_logo').val('');
                            $('#site_logo').next('.custom-file-label').text('Selected: ' + (selectedItem.file_name || 'Media Logo'));
                        }
                    }
                });
            }
        });

        // Favicon Media Picker
        document.getElementById('btn-open-favicon-media-picker')?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Favicon from Media Library',
                    buttonText: 'Set as Favicon',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            var path = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                            $('#setting_favicon').val(path);
                            $('#faviconPreview').attr('src', selectedItem.url);
                            $('#favicon').val('');
                            $('#favicon').next('.custom-file-label').text('Selected: ' + (selectedItem.file_name || 'Media Favicon'));
                        }
                    }
                });
            }
        });
    </script>
@stop
