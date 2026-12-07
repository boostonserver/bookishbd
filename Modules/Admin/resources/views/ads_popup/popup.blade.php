@extends('adminlte::page')

@section('title', 'Promotional Popup Manager (প্রমোশনাল পপআপ)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-window-restore mr-2 text-warning"></i>Promotional Popup Manager (প্রমোশনাল পপআপ)
            </h1>
            <small class="text-muted">
                রকমারির মতো আকর্ষণীয় ডিসকাউন্ট ভাউচার, স্পেশাল ক্যাম্পেইন ও অফার পপআপ ব্যানার পরিচালনা করুন।
            </small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-info font-weight-bold shadow-sm mr-2" onclick="openTestModal();">
                <i class="fas fa-eye mr-1"></i> Live Popup Test (প্রিভিউ টেস্ট)
            </button>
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

    <form action="{{ route('admin.ads.popup.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Left Column: Configuration & Smart Triggers --}}
            <div class="col-lg-7">
                {{-- Activation & Details --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-toggle-on mr-2 text-success"></i>Popup Status & Destination
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $isPopupEnabled = ($popupSettings['popup_enabled'] ?? '0') === '1';
                        @endphp
                        <div class="custom-control custom-switch mb-4 p-3 bg-light rounded border d-flex align-items-center">
                            <input type="checkbox" class="custom-control-input" id="popup_enabled"
                                   name="popup_enabled" value="1"
                                   {{ $isPopupEnabled ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark ml-2" for="popup_enabled" style="font-size: 15px; cursor: pointer;">
                                Enable Promotional Popup (পপআপ সক্রিয় রাখুন)
                            </label>
                        </div>

                        <div class="form-group mb-3">
                            <label for="popup_title" class="font-weight-bold text-dark">
                                Campaign / Popup Title (ক্যাম্পেইন বা পপআপের নাম)
                            </label>
                            <input type="text" name="popup_title" id="popup_title"
                                   class="form-control"
                                   value="{{ old('popup_title', $popupSettings['popup_title'] ?? '') }}"
                                   placeholder="ছুটির ঘণ্টা অফার - ফ্রি শিপিং">
                            <small class="form-text text-muted">ইমেজের Alt ট্যাগ ও ইন্টারনাল ট্র্যাকিংয়ের জন্য ব্যবহৃত হবে।</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="popup_link" class="font-weight-bold text-dark">
                                Click Action URL (ব্যানারে ক্লিক করলে যে পেজে যাবে) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-link text-primary"></i></span>
                                </div>
                                <input type="text" name="popup_link" id="popup_link"
                                       class="form-control"
                                       value="{{ old('popup_link', $popupSettings['popup_link'] ?? '/offers') }}"
                                       placeholder="/offers বা https://..." required>
                            </div>
                        </div>

                        <div class="custom-control custom-checkbox mb-0">
                            <input type="checkbox" class="custom-control-input" id="popup_open_new_tab"
                                   name="popup_open_new_tab" value="1"
                                   {{ ($popupSettings['popup_open_new_tab'] ?? '0') === '1' ? 'checked' : '' }}>
                            <label class="custom-control-label text-dark font-weight-normal" for="popup_open_new_tab" style="cursor: pointer;">
                                Open link in a new tab (নতুন ট্যাবে লিংক খুলুন)
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Smart Display Triggers & Frequency --}}
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-stopwatch mr-2 text-warning"></i>Display Rules & Triggers (টাইমিং ও ফ্রিকোয়েন্সি)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="popup_delay_seconds" class="font-weight-bold text-dark">
                                    Popup Delay (কত সেকেন্ড পর ভেসে উঠবে)
                                </label>
                                <div class="input-group">
                                    <input type="number" name="popup_delay_seconds" id="popup_delay_seconds"
                                           class="form-control" min="0" max="60" step="1"
                                           value="{{ old('popup_delay_seconds', $popupSettings['popup_delay_seconds'] ?? '2') }}" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-white">সেকেন্ড</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">প্রস্তাবিত: ১ থেকে ৩ সেকেন্ড।</small>
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="popup_frequency" class="font-weight-bold text-dark">
                                    Display Frequency (কতক্ষণ পর পর দেখাবে)
                                </label>
                                <select name="popup_frequency" id="popup_frequency" class="form-control">
                                    @php $freq = $popupSettings['popup_frequency'] ?? 'session'; @endphp
                                    <option value="always" {{ $freq === 'always' ? 'selected' : '' }}>Always (প্রতিবার পেজ লোডে)</option>
                                    <option value="session" {{ $freq === 'session' ? 'selected' : '' }}>Once per Session (ব্রাউজারে ১ বার)</option>
                                    <option value="once_daily" {{ $freq === 'once_daily' ? 'selected' : '' }}>Once per 24 Hours (প্রতি ২৪ ঘণ্টায় ১ বার)</option>
                                    <option value="once_weekly" {{ $freq === 'once_weekly' ? 'selected' : '' }}>Once per 7 Days (সপ্তাহে ১ বার)</option>
                                </select>
                            </div>

                            <div class="col-12 form-group mb-0">
                                <label for="popup_target_page" class="font-weight-bold text-dark">
                                    Page Targeting (কোন পেজে পপআপটি দেখাবে)
                                </label>
                                <select name="popup_target_page" id="popup_target_page" class="form-control">
                                    @php $target = $popupSettings['popup_target_page'] ?? 'homepage'; @endphp
                                    <option value="homepage" {{ $target === 'homepage' ? 'selected' : '' }}>Only on Homepage (শুধুমাত্র হোমপেজে)</option>
                                    <option value="all" {{ $target === 'all' ? 'selected' : '' }}>All Storefront Pages (সকল পেজে)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Banner Upload & Live Preview --}}
            <div class="col-lg-5">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-image mr-2 text-info"></i>Popup Banner Graphic (রকমারি স্টাইল ব্যানার)
                        </h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        <input type="hidden" name="popup_image_path" id="popup_image_path" value="{{ $popupSettings['popup_image'] ?? '' }}">

                        <div class="p-2 mb-3 border rounded bg-light d-flex align-items-center justify-content-center position-relative" style="min-height: 240px; background: #0f172a15 !important;">
                            @if (!empty($popupImageUrl))
                                <img src="{{ $popupImageUrl }}" alt="Popup Banner" id="popupImagePreview"
                                     style="max-height: 260px; max-width: 100%; object-fit: contain; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                            @else
                                <div id="popupPlaceholder" class="text-muted p-4">
                                    <i class="fas fa-image fa-3x mb-2 text-secondary"></i>
                                    <p class="mb-0 small">কোনো ব্যানার নেই। মিডিয়া লাইব্রেরি থেকে বাছাই বা আপলোড করুন।</p>
                                </div>
                                <img src="" alt="Popup Banner" id="popupImagePreview" class="d-none"
                                     style="max-height: 260px; max-width: 100%; object-fit: contain; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                            @endif
                        </div>

                        {{-- Browse Media Library Button --}}
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-popup-media-picker">
                                <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                            </button>
                        </div>

                        <div class="text-muted small font-weight-bold text-center mb-2">— অথবা কম্পিউটার থেকে আপলোড —</div>

                        <div class="custom-file text-left mb-2">
                            <input type="file" name="popup_image_file" id="popup_image_file"
                                   class="custom-file-input" accept="image/png,image/jpeg,image/webp"
                                   onchange="previewPopupImage(this);">
                            <label class="custom-file-label" for="popup_image_file">or choose from computer (কম্পিউটার থেকে আপলোড)</label>
                        </div>
                        <small class="form-text text-muted text-left">
                            📐 <strong>প্রস্তাবিত সাইজ:</strong> 600x600px (1:1 স্কয়ার) বা 600x700px (WebP/PNG/JPG - সর্বোচ্চ 3MB)।
                        </small>
                    </div>
                </div>

                {{-- Save Button --}}
                <div class="card shadow-sm border p-3" style="border-radius: 8px;">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm" style="font-size: 15px;">
                        <i class="fas fa-save mr-1"></i> Save Popup Settings (সংরক্ষণ করুন)
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Interactive Live Test Modal --}}
    <div id="liveTestModalBackdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center;">
        <div style="position: relative; max-width: 480px; width: 90%; animation: popIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);">
            {{-- Close Button --}}
            <button type="button" onclick="closeTestModal();"
                    style="position: absolute; top: -14px; right: -14px; width: 36px; height: 36px; border-radius: 50%; background: #ffffff; color: #181512; border: 2px solid #EBE1CF; font-size: 20px; font-weight: bold; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(0,0,0,0.25); z-index: 10;">
                &times;
            </button>
            {{-- Banner Image --}}
            <a href="javascript:void(0);" onclick="alert('ব্যানার ক্লিকেবল! লাইভ সাইটে এটি ' + $('#popup_link').val() + ' লিংকে নিয়ে যাবে।');" style="display: block; overflow: hidden; border-radius: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
                <img id="testModalImg" src="{{ $popupImageUrl ?: asset('images/popup-default.jpg') }}" alt="Popup Test" style="width: 100%; height: auto; display: block; border-radius: 18px;">
            </a>
        </div>
    </div>

    @include('admin::media.partials.picker-modal')

    <style>
        @keyframes popIn {
            0% { transform: scale(0.7); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
@stop

@section('js')
    <script>
        function previewPopupImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#popupPlaceholder').addClass('d-none');
                    $('#popupImagePreview').removeClass('d-none').attr('src', e.target.result);
                    $('#testModalImg').attr('src', e.target.result);
                    $('#popup_image_path').val(''); // Reset media library path when direct file is selected
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }

        // Media Library Picker for Popup Banner
        document.getElementById('btn-open-popup-media-picker')?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Promotional Popup Banner',
                    buttonText: 'Use Selected Banner',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            var imgUrl = selectedItem.url;
                            var imgPath = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                            $('#popup_image_path').val(imgPath);
                            $('#popupPlaceholder').addClass('d-none');
                            $('#popupImagePreview').removeClass('d-none').attr('src', imgUrl);
                            $('#testModalImg').attr('src', imgUrl);
                            $('#popup_image_file').val('');
                            $('.custom-file-label').text('Selected: ' + (selectedItem.file_name || 'Media Image'));
                        }
                    }
                });
            }
        });

        function openTestModal() {
            var imgSrc = $('#popupImagePreview').attr('src');
            if (!imgSrc) {
                alert('অনুগ্রহ করে আগে একটি ব্যানার ইমেজ আপলোড বা নির্বাচন করুন!');
                return;
            }
            $('#liveTestModalBackdrop').css('display', 'flex');
        }

        function closeTestModal() {
            $('#liveTestModalBackdrop').hide();
        }

        $(document).on('keyup', function(e) {
            if (e.key === "Escape") {
                closeTestModal();
            }
        });
    </script>
@stop
