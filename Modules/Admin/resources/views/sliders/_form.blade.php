<div class="row">
    {{-- Left Column: Content & Image --}}
    <div class="col-lg-8">
        {{-- Banner Image Card --}}
        <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-image mr-2 text-info"></i>Slider Banner Image (স্লাইডারের ছবি)
                </h5>
            </div>
            <div class="card-body p-4">
                <input type="hidden" name="image_path" id="slider_image_path" value="{{ old('image_path', $slider->exists ? $slider->image : '') }}">

                {{-- Live Preview Box --}}
                <div class="p-2 mb-3 border rounded bg-light d-flex align-items-center justify-content-center position-relative text-center" style="min-height: 220px; background: #0f172a10 !important;">
                    @if ($slider->exists && $slider->image)
                        <img src="{{ $slider->image_url }}" alt="{{ $slider->image_alt ?: $slider->title }}" id="sliderImagePreview"
                             style="max-height: 240px; max-width: 100%; object-fit: contain; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
                    @else
                        <div id="sliderPlaceholder" class="text-muted p-4">
                            <i class="fas fa-images fa-3x mb-2 text-secondary"></i>
                            <p class="mb-0 small">কোনো ব্যানার নেই। মিডিয়া লাইব্রেরি থেকে বাছাই বা কম্পিউটার থেকে আপলোড করুন।</p>
                        </div>
                        <img src="" alt="Slider Preview" id="sliderImagePreview" class="d-none"
                             style="max-height: 240px; max-width: 100%; object-fit: contain; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
                    @endif
                </div>

                {{-- Browse Media Library Button --}}
                <div class="d-flex align-items-center justify-content-center mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-slider-media-picker">
                        <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                    </button>
                </div>

                <div class="text-muted small font-weight-bold text-center mb-2">— অথবা কম্পিউটার থেকে সরাসরি আপলোড —</div>

                <div class="custom-file text-left mb-2">
                    <input type="file" name="image" id="slider_image"
                           class="custom-file-input @error('image') is-invalid @enderror"
                           accept="image/png,image/jpeg,image/webp,image/avif"
                           onchange="previewSliderDirectFile(this);">
                    <label class="custom-file-label" for="slider_image">or choose from computer (কম্পিউটার থেকে আপলোড)</label>
                </div>
                @error('image')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                @error('image_path')<span class="text-danger small d-block">{{ $message }}</span>@enderror

                <small class="form-text text-muted">
                    📐 <strong>প্রস্তাবিত সাইজ:</strong> ১৬০০ × ৭০০ পিক্সেল বা ১২০০ × ৫০০ পিক্সেল (WebP/PNG/JPG - সর্বোচ্চ 5MB)।
                </small>

                <div class="form-group mt-3 mb-0">
                    <label for="image_alt" class="font-weight-bold text-dark small">Image Alt Text (এসইও অল্টারনেটিভ টেক্সট - ঐচ্ছিক)</label>
                    <input type="text" name="image_alt" id="image_alt" class="form-control form-control-sm"
                           value="{{ old('image_alt', $slider->image_alt) }}"
                           placeholder="ব্যানারের সংক্ষিপ্ত বর্ণনা">
                </div>
            </div>
        </div>

        {{-- Content & Destination Card --}}
        <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-edit mr-2 text-primary"></i>Slider Details & Link (স্লাইডারের লেখা ও লিংক)
                </h5>
            </div>
            <div class="card-body p-4">
                {{-- Graphic Banner Notice --}}
                <div class="alert alert-info border-info mb-4" style="border-radius: 8px;">
                    <div class="d-flex">
                        <div class="mr-3 pt-1"><i class="fas fa-info-circle fa-2x text-info"></i></div>
                        <div>
                            <strong class="d-block mb-1" style="font-size: 14px;">💡 রেডিমেড ডিজাইন করা ব্যানারের জন্য সহজ নিয়ম (যেমন: রকমারি/ওয়াফিলাইফ স্টাইল):</strong>
                            <p class="mb-1 small">
                                আপনি যদি ফটোশপ বা ক্যানভায় তৈরি করা রেডিমেড ব্যানার (যাতে অফার ও বইয়ের ছবি অলরেডি আঁকা আছে) ব্যবহার করেন, তবে নিচের <strong>ব্যাজ, শিরোনাম (Headline), বিবরণ (Subtitle) ও বাটন টেক্সট সম্পূর্ণ খালি রাখুন</strong>।
                            </p>
                            <p class="mb-0 small text-dark">
                                ✅ এতে কোনো লেখা বা ডার্ক শ্যাডো ব্যানারের উপর আসবে না— ব্যানারটি ১০০% ঝকঝকে ক্লিয়ার দেখাবে এবং শুধুমাত্র <strong>Destination URL</strong> দিলেই পুরো ব্যানারে ক্লিক করে অফারে যাওয়া যাবে।
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label for="badge" class="font-weight-bold text-dark">
                            Badge Text (ব্যাজ / হাইলাইট ট্যাগ)
                        </label>
                        <input type="text" name="badge" id="badge" class="form-control"
                               value="{{ old('badge', $slider->badge) }}"
                               placeholder="যেমন: প্রিমিয়াম বইমেলা অফার">
                    </div>

                    <div class="col-md-8 form-group mb-3">
                        <label for="title" class="font-weight-bold text-dark">
                            Headline / Title (প্রধান শিরোনাম)
                        </label>
                        <input type="text" name="title" id="title" class="form-control"
                               value="{{ old('title', $slider->title) }}"
                               placeholder="যেমন: ঘরে বসেই অর্ডার করুন সেরা পছন্দের বই">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="subtitle" class="font-weight-bold text-dark">
                        Subtitle / Short Description (উপশিরোনাম বা সংক্ষিপ্ত বিবরণ)
                    </label>
                    <textarea name="subtitle" id="subtitle" rows="3" class="form-control"
                              placeholder="ব্যানারের আকর্ষণীয় বিবরণ">{{ old('subtitle', $slider->subtitle) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-5 form-group mb-3">
                        <label for="button_text" class="font-weight-bold text-dark">
                            Button Text (বাটন টেক্সট)
                        </label>
                        <input type="text" name="button_text" id="button_text" class="form-control"
                               value="{{ old('button_text', $slider->button_text) }}"
                               placeholder="অর্ডার করুন / Explore Now">
                    </div>

                    <div class="col-md-7 form-group mb-3">
                        <label for="button_url" class="font-weight-bold text-dark">
                            Destination URL (বাটনে বা ব্যানারে ক্লিক করলে যে পেজে যাবে)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-link text-primary"></i></span>
                            </div>
                            <input type="text" name="button_url" id="button_url" class="form-control"
                                   value="{{ old('button_url', $slider->button_url) }}"
                                   placeholder="/categories/books বা /offers">
                        </div>
                    </div>
                </div>

                <div class="custom-control custom-checkbox mb-0">
                    <input type="hidden" name="open_in_new_tab" value="0">
                    <input type="checkbox" class="custom-control-input" id="open_in_new_tab"
                           name="open_in_new_tab" value="1"
                           {{ old('open_in_new_tab', $slider->open_in_new_tab) ? 'checked' : '' }}>
                    <label class="custom-control-label text-dark font-weight-normal" for="open_in_new_tab" style="cursor: pointer;">
                        Open button link in a new tab (নতুন ট্যাবে লিংক খুলুন)
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column: Visibility, Schedule & Save --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-sliders-h mr-2 text-warning"></i>Visibility & Schedule (স্ট্যাটাস ও সময়সূচী)
                </h5>
            </div>
            <div class="card-body p-4">
                {{-- Active Status Switch --}}
                <div class="custom-control custom-switch mb-4 p-3 bg-light rounded border d-flex align-items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="custom-control-input" id="is_active"
                           name="is_active" value="1"
                           {{ old('is_active', $slider->exists ? $slider->is_active : true) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-dark ml-2" for="is_active" style="font-size: 15px; cursor: pointer;">
                        Active on Storefront (সক্রিয় রাখুন)
                    </label>
                </div>

                {{-- Sort Order --}}
                <div class="form-group mb-3">
                    <label for="sort_order" class="font-weight-bold text-dark">
                        Display Order (প্রদর্শন ক্রম) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control"
                           value="{{ old('sort_order', $slider->sort_order ?? 1) }}"
                           min="0" max="9999" required>
                    <small class="form-text text-muted">কম সংখ্যাটি আগে দেখাবে (যেমন: ১, ২, ৩...)।</small>
                </div>

                <hr>

                {{-- Schedule Start / End --}}
                <div class="form-group mb-3">
                    <label for="starts_at" class="font-weight-bold text-dark small">
                        Start Date (ক্যাম্পেইন শুরুর তারিখ - ঐচ্ছিক)
                    </label>
                    <input type="datetime-local" name="starts_at" id="starts_at" class="form-control form-control-sm"
                           value="{{ old('starts_at', $slider->starts_at?->format('Y-m-d\TH:i')) }}">
                </div>

                <div class="form-group mb-0">
                    <label for="ends_at" class="font-weight-bold text-dark small">
                        End Date (ক্যাম্পেইন শেষের তারিখ - ঐচ্ছিক)
                    </label>
                    <input type="datetime-local" name="ends_at" id="ends_at" class="form-control form-control-sm"
                           value="{{ old('ends_at', $slider->ends_at?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>
        </div>

        {{-- Actions Card --}}
        <div class="card shadow-sm border p-3 mb-4" style="border-radius: 8px;">
            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm" style="font-size: 15px;">
                <i class="fas fa-save mr-1"></i> {{ $slider->exists ? 'Update Slider (আপডেট করুন)' : 'Save Slider (সংরক্ষণ করুন)' }}
            </button>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-default btn-block font-weight-bold mt-2">
                <i class="fas fa-arrow-left mr-1"></i> Cancel (বাতিল)
            </a>
        </div>
    </div>
</div>

@include('admin::media.partials.picker-modal')
