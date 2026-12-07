@php
    $editing = isset($translator) && $translator;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the highlighted fields.</strong>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="form-group">
            <label for="name">
                Name <span class="text-danger">*</span>
            </label>
            <input
                id="name"
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $translator?->name) }}"
                maxlength="255"
                placeholder="Translator Name (e.g. Onish Das Apu)"
                required
                autofocus>
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="name_bn">Bangla Name (বাংলা নাম)</label>
            <input
                id="name_bn"
                type="text"
                name="name_bn"
                class="form-control @error('name_bn') is-invalid @enderror"
                value="{{ old('name_bn', $translator?->name_bn) }}"
                maxlength="255"
                placeholder="যেমন: অনীশ দাস অপু">
            @error('name_bn')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="slug">Slug</label>
            <input
                id="slug"
                type="text"
                name="slug"
                class="form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug', $translator?->slug) }}"
                maxlength="255"
                placeholder="Leave blank to generate automatically">
            <small class="form-text text-muted">
                Used in clean URLs. Example: <code>onish-das-apu</code>
            </small>
            @error('slug')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="bio">Biography</label>
            <textarea
                id="bio"
                name="bio"
                rows="5"
                class="form-control @error('bio') is-invalid @enderror"
                maxlength="10000"
                placeholder="Short biography or background of the translator...">{{ old('bio', $translator?->bio) }}</textarea>
            @error('bio')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="bio_bn">Bangla Biography (বাংলা পরিচিতি)</label>
            <textarea
                id="bio_bn"
                name="bio_bn"
                rows="5"
                class="form-control @error('bio_bn') is-invalid @enderror"
                maxlength="10000"
                placeholder="অনুবাদকের বাংলা সংক্ষিপ্ত পরিচিতি...">{{ old('bio_bn', $translator?->bio_bn) }}</textarea>
            @error('bio_bn')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-group">
            <label for="photo">Translator Photo</label>

            {{-- Preview Container --}}
            <div id="translator-photo-preview-box" class="mb-2 {{ ($editing && $translator->photo) ? '' : 'd-none' }}">
                <img
                    id="translator-photo-preview"
                    src="{{ $editing && $translator->photo ? $translator->photo_url : '' }}"
                    alt="{{ $translator?->name }}"
                    class="img-thumbnail"
                    style="width:120px;height:120px;object-fit:cover;">
            </div>

            <input type="hidden" name="media_photo_path" id="media_photo_path" value="">

            <div class="mb-2">
                <button type="button" class="btn btn-outline-primary btn-sm btn-block shadow-sm" id="btn-browse-translator-media">
                    <i class="fas fa-images mr-1"></i> Choose from Media Library
                </button>
            </div>

            <div class="custom-file">
                <input
                    id="photo"
                    type="file"
                    name="photo"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="custom-file-input @error('photo') is-invalid @enderror">
                <label class="custom-file-label" for="photo">or upload from computer</label>
            </div>
            <small class="form-text text-muted">JPG, PNG or WebP. Maximum 5 MB.</small>

            @error('photo')
                <span class="d-block text-danger small mt-1">{{ $message }}</span>
            @enderror

            @if ($editing && $translator->photo)
                <input type="hidden" name="remove_photo" value="0">
                <div class="custom-control custom-checkbox mt-2">
                    <input
                        id="remove_photo"
                        type="checkbox"
                        name="remove_photo"
                        value="1"
                        class="custom-control-input"
                        {{ old('remove_photo') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="remove_photo">
                        Remove current photo
                    </label>
                </div>
            @else
                <input type="hidden" name="remove_photo" value="0">
            @endif
        </div>

        <div class="form-group">
            <label for="website">Website</label>
            <input
                id="website"
                type="url"
                name="website"
                class="form-control @error('website') is-invalid @enderror"
                value="{{ old('website', $translator?->website) }}"
                maxlength="2048"
                placeholder="https://example.com">
            @error('website')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="country_code">Country Code</label>
            <input
                id="country_code"
                type="text"
                name="country_code"
                class="form-control text-uppercase @error('country_code') is-invalid @enderror"
                value="{{ old('country_code', $translator?->country_code) }}"
                maxlength="2"
                placeholder="BD">
            <small class="form-text text-muted">ISO 3166-1 alpha-2 code, e.g. BD, US, GB.</small>
            @error('country_code')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="birth_date">Birth Date</label>
                    <input
                        id="birth_date"
                        type="date"
                        name="birth_date"
                        class="form-control @error('birth_date') is-invalid @enderror"
                        value="{{ old('birth_date', $translator?->birth_date?->format('Y-m-d')) }}">
                    @error('birth_date')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-sm-6">
                <div class="form-group">
                    <label for="death_date">Death Date</label>
                    <input
                        id="death_date"
                        type="date"
                        name="death_date"
                        class="form-control @error('death_date') is-invalid @enderror"
                        value="{{ old('death_date', $translator?->death_date?->format('Y-m-d')) }}">
                    @error('death_date')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card card-outline card-info mt-4">
            <div class="card-header py-2">
                <h3 class="card-title font-weight-bold"><i class="fas fa-shield-alt mr-1"></i> Verification & Status</h3>
            </div>
            <div class="card-body">
                <input type="hidden" name="is_verified" value="0">
                <div class="custom-control custom-switch mb-3">
                    <input
                        id="is_verified"
                        type="checkbox"
                        name="is_verified"
                        value="1"
                        class="custom-control-input"
                        {{ old('is_verified', $translator?->is_verified ?? false) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-success" for="is_verified">
                        <i class="fas fa-check-circle mr-1"></i> Verified Translator Badge
                    </label>
                </div>

                <hr>

                <input type="hidden" name="is_active" value="0">
                <div class="custom-control custom-switch">
                    <input
                        id="is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="custom-control-input"
                        {{ old('is_active', $translator?->is_active ?? true) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="is_active">
                        Active and visible in the storefront
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin::media.partials.picker-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnBrowse = document.getElementById('btn-browse-translator-media');
    const mediaPathInput = document.getElementById('media_photo_path');
    const previewBox = document.getElementById('translator-photo-preview-box');
    const previewImg = document.getElementById('translator-photo-preview');

    btnBrowse?.addEventListener('click', function () {
        if (window.wpMediaPicker) {
            window.wpMediaPicker.open({
                mode: 'single',
                title: 'Select Translator Photo',
                buttonText: 'Set Photo',
                onSelect: function (item) {
                    if (item) {
                        mediaPathInput.value = item.path;
                        previewImg.src = item.url;
                        previewBox.classList.remove('d-none');
                    }
                }
            });
        }
    });
});
</script>
