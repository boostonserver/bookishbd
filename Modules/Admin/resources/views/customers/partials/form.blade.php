@php
    $editing = isset($customer) && $customer;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the highlighted fields.</strong>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="form-group">
            <label for="name">Customer Full Name <span class="text-danger">*</span></label>
            <input id="name" type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $customer?->name) }}" maxlength="255" required autofocus
                   placeholder="e.g. Shakil Ahmed">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="email">Email Address <span class="text-danger">*</span></label>
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $customer?->email) }}" maxlength="255" required autocomplete="email"
                           placeholder="customer@example.com">
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="phone">Phone / Mobile Number</label>
                    <input id="phone" type="text" name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $customer?->phone) }}" maxlength="50"
                           placeholder="e.g. 017xxxxxxxx">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary mt-4">
            <div class="card-header py-2">
                <h3 class="card-title font-weight-bold"><i class="fas fa-key mr-1"></i> Customer Password</h3>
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
                                <small class="form-text text-muted">Leave blank to keep current password.</small>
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
            <label for="photo">Profile Photo / Avatar</label>

            {{-- Preview Container --}}
            <div id="customer-photo-preview-box" class="mb-2 {{ ($editing && $customer->photo) ? '' : 'd-none' }}">
                <img id="customer-photo-preview"
                     src="{{ $editing && $customer->photo ? $customer->photo_url : '' }}"
                     alt="{{ $customer?->name }}"
                     class="img-thumbnail"
                     style="width:120px;height:120px;object-fit:cover;">
            </div>

            <input type="hidden" name="media_photo_path" id="media_photo_path" value="">

            <div class="mb-2">
                <button type="button" class="btn btn-outline-primary btn-sm btn-block shadow-sm" id="btn-browse-customer-media">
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

            @if ($editing && $customer->photo)
                <input type="hidden" name="remove_photo" value="0">
                <div class="custom-control custom-checkbox mt-2">
                    <input id="remove_photo" type="checkbox" name="remove_photo" value="1"
                           class="custom-control-input" {{ old('remove_photo') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="remove_photo">
                        Remove current avatar
                    </label>
                </div>
            @else
                <input type="hidden" name="remove_photo" value="0">
            @endif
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
                           {{ old('is_verified', $customer?->is_verified ?? false) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-success" for="is_verified">
                        <i class="fas fa-check-circle mr-1"></i> Verified Customer
                    </label>
                </div>

                <input type="hidden" name="email_verified" value="0">
                <div class="custom-control custom-switch mb-3">
                    <input id="email_verified" type="checkbox" name="email_verified" value="1"
                           class="custom-control-input"
                           {{ old('email_verified', ($customer?->email_verified_at !== null) || ($customer?->is_verified ?? false)) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="email_verified">
                        Email Verified Status
                    </label>
                </div>

                <hr>

                <input type="hidden" name="is_active" value="0">
                <div class="custom-control custom-switch">
                    <input id="is_active" type="checkbox" name="is_active" value="1"
                           class="custom-control-input"
                           {{ old('is_active', $customer?->is_active ?? true) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="is_active">
                        Account Active
                    </label>
                    <small class="form-text text-muted">Inactive accounts cannot place new orders or log in.</small>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin::media.partials.picker-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnBrowse = document.getElementById('btn-browse-customer-media');
    const mediaPathInput = document.getElementById('media_photo_path');
    const previewBox = document.getElementById('customer-photo-preview-box');
    const previewImg = document.getElementById('customer-photo-preview');
    const fileInput = document.getElementById('photo');

    btnBrowse?.addEventListener('click', function () {
        if (window.wpMediaPicker) {
            window.wpMediaPicker.open({
                mode: 'single',
                title: 'Select Customer Avatar / Photo',
                buttonText: 'Set Avatar',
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
