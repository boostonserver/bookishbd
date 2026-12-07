@php
    $editing = isset($publisher) && $publisher;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the highlighted fields.</strong>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="form-group">
            <label for="name">Publisher Name / প্রকাশনীর নাম <span class="text-danger">*</span></label>
            <input id="name" type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $publisher?->name) }}" maxlength="255" required autofocus
                   placeholder="e.g. Prothoma Prokashan">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="email">Official Email <span class="text-danger">*</span></label>
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $publisher?->email) }}" maxlength="255" required autocomplete="email"
                           placeholder="publisher@example.com">
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="phone">Phone / Hotline Number</label>
                    <input id="phone" type="text" name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $publisher?->phone) }}" maxlength="50"
                           placeholder="e.g. 017xxxxxxxx">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="address">Office Address / ঠিকানা</label>
            <textarea id="address" name="address" rows="2"
                      class="form-control @error('address') is-invalid @enderror"
                      maxlength="1000" placeholder="e.g. 38/2 Ka, Banglabazar, Dhaka-1100">{{ old('address', $publisher?->address) }}</textarea>
            @error('address')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">About Publisher (English)</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror"
                      maxlength="10000" placeholder="About the publisher, history and books publication details...">{{ old('description', $publisher?->description) }}</textarea>
            @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description_bn">প্রকাশনী সম্পর্কিত তথ্য (বাংলা)</label>
            <textarea id="description_bn" name="description_bn" rows="4"
                      class="form-control @error('description_bn') is-invalid @enderror"
                      maxlength="10000" placeholder="প্রকাশনীর সংক্ষিপ্ত পরিচিতি ও ইতিহাস...">{{ old('description_bn', $publisher?->description_bn) }}</textarea>
            @error('description_bn')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="card card-outline card-secondary mt-4">
            <div class="card-header py-2">
                <h3 class="card-title font-weight-bold"><i class="fas fa-key mr-1"></i> Account Password</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label for="password">Password {{ $editing ? '' : '*' }}</label>
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   {{ $editing ? '' : 'required' }} autocomplete="new-password">
                            @if ($editing)
                                <small class="form-text text-muted">Leave blank to keep the current password.</small>
                            @endif
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label for="password_confirmation">Confirm Password {{ $editing ? '' : '*' }}</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" {{ $editing ? '' : 'required' }} autocomplete="new-password">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-group">
            <label for="photo">Publisher Logo / Photo</label>

            {{-- Preview Container --}}
            <div id="publisher-photo-preview-box" class="mb-2 {{ ($editing && $publisher->photo) ? '' : 'd-none' }}">
                <img id="publisher-photo-preview"
                     src="{{ $editing && $publisher->photo ? $publisher->photo_url : '' }}"
                     alt="{{ $publisher?->name }}"
                     class="img-thumbnail"
                     style="width:120px;height:120px;object-fit:cover;">
            </div>

            <input type="hidden" name="media_photo_path" id="media_photo_path" value="">

            <div class="mb-2">
                <button type="button" class="btn btn-outline-primary btn-sm btn-block shadow-sm" id="btn-browse-publisher-media">
                    <i class="fas fa-images mr-1"></i> Choose from Media Library
                </button>
            </div>

            <div class="custom-file">
                <input id="photo" type="file" name="photo"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="custom-file-input @error('photo') is-invalid @enderror">
                <label class="custom-file-label" for="photo">or upload from computer</label>
            </div>
            <small class="form-text text-muted">JPG, PNG or WebP. Maximum 3 MB.</small>

            @error('photo')
                <span class="d-block text-danger small mt-1">{{ $message }}</span>
            @enderror

            @if ($editing && $publisher->photo)
                <input type="hidden" name="remove_photo" value="0">
                <div class="custom-control custom-checkbox mt-2">
                    <input id="remove_photo" type="checkbox" name="remove_photo" value="1"
                           class="custom-control-input" {{ old('remove_photo') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="remove_photo">
                        Remove current logo/photo
                    </label>
                </div>
            @else
                <input type="hidden" name="remove_photo" value="0">
            @endif
        </div>

        <div class="form-group">
            <label for="website">Website / Official Page</label>
            <input id="website" type="url" name="website"
                   class="form-control @error('website') is-invalid @enderror"
                   value="{{ old('website', $publisher?->website) }}" maxlength="2048"
                   placeholder="https://example.com">
            @error('website')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="card card-outline card-info mt-4">
            <div class="card-header py-2">
                <h3 class="card-title font-weight-bold"><i class="fas fa-shield-alt mr-1"></i> Verification & Status</h3>
            </div>
            <div class="card-body">
                <input type="hidden" name="is_verified" value="0">
                <div class="custom-control custom-switch mb-3">
                    <input id="is_verified" type="checkbox" name="is_verified" value="1"
                           class="custom-control-input"
                           {{ old('is_verified', $publisher?->is_verified ?? false) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-success" for="is_verified">
                        <i class="fas fa-check-circle mr-1"></i> Verified Publisher Badge
                    </label>
                    <small class="form-text text-muted">Displays official verified badge on storefront.</small>
                </div>

                <input type="hidden" name="email_verified" value="0">
                <div class="custom-control custom-switch mb-3">
                    <input id="email_verified" type="checkbox" name="email_verified" value="1"
                           class="custom-control-input"
                           {{ old('email_verified', ($publisher?->email_verified_at !== null) || ($publisher?->is_verified ?? false)) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="email_verified">
                        Mark Email as Verified
                    </label>
                </div>

                <hr>

                <input type="hidden" name="is_active" value="0">
                <div class="custom-control custom-switch">
                    <input id="is_active" type="checkbox" name="is_active" value="1"
                           class="custom-control-input"
                           {{ old('is_active', $publisher?->is_active ?? true) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="is_active">
                        Account Active
                    </label>
                    <small class="form-text text-muted">Active publishers and their catalogs are visible to customers.</small>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin::media.partials.picker-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnBrowse = document.getElementById('btn-browse-publisher-media');
    const mediaPathInput = document.getElementById('media_photo_path');
    const previewBox = document.getElementById('publisher-photo-preview-box');
    const previewImg = document.getElementById('publisher-photo-preview');
    const fileInput = document.getElementById('photo');

    btnBrowse?.addEventListener('click', function () {
        if (window.wpMediaPicker) {
            window.wpMediaPicker.open({
                mode: 'single',
                title: 'Select Publisher Logo / Photo',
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

    fileInput?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewBox.classList.remove('d-none');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
