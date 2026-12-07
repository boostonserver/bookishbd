<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0 bg-white">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-user-edit mr-1 text-primary"></i> Author Information (লেখকের তথ্য)
                </h3>
            </div>
            <div class="card-body">
                {{-- Name & Bangla Name --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label font-weight-bold">
                            Author Name (English) <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $author->name ?? '') }}" 
                               placeholder="e.g. Humayun Ahmed" 
                               required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="name_bn" class="form-label font-weight-bold">
                            লেখকের নাম (বাংলা)
                        </label>
                        <input type="text" 
                               name="name_bn" 
                               id="name_bn" 
                               class="form-control @error('name_bn') is-invalid @enderror" 
                               value="{{ old('name_bn', $author->name_bn ?? '') }}" 
                               placeholder="যেমন: হুমায়ূন আহমেদ">
                        @error('name_bn')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Email & Phone (Author Login Credentials) --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label font-weight-bold">
                            Author Login Email (ইমেইল)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $author->email ?? '') }}" 
                                   placeholder="author@granthobazar.com">
                        </div>
                        <small class="form-text text-muted">লেখক ড্যাশবোর্ডে লগইন করার ইমেইল অ্যাড্রেস</small>
                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label font-weight-bold">
                            Phone / Mobile Number (মোবাইল)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" 
                                   name="phone" 
                                   id="phone" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $author->phone ?? '') }}" 
                                   placeholder="+880 1XXX-XXXXXX">
                        </div>
                        @error('phone')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Slug & Website --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="slug" class="form-label font-weight-bold">Slug</label>
                        <input type="text" 
                               name="slug" 
                               id="slug" 
                               class="form-control @error('slug') is-invalid @enderror" 
                               value="{{ old('slug', $author->slug ?? '') }}" 
                               placeholder="humayun-ahmed">
                        <small class="form-text text-muted">Leave blank to generate automatically.</small>
                        @error('slug')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="website" class="form-label font-weight-bold">Website / Social URL</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-globe"></i></span>
                            </div>
                            <input type="url" 
                                   name="website" 
                                   id="website" 
                                   class="form-control @error('website') is-invalid @enderror" 
                                   value="{{ old('website', $author->website ?? '') }}" 
                                   placeholder="https://author.com">
                        </div>
                        @error('website')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Bio BN --}}
                <div class="mb-3">
                    <label for="bio_bn" class="form-label font-weight-bold">লেখক পরিচিতি / বায়োগ্রাফি (বাংলা)</label>
                    <textarea name="bio_bn" 
                              id="bio_bn" 
                              rows="4" 
                              class="form-control @error('bio_bn') is-invalid @enderror" 
                              placeholder="লেখকের পরিচিতি ও কর্মজীবন...">{{ old('bio_bn', $author->bio_bn ?? '') }}</textarea>
                    @error('bio_bn')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Bio EN --}}
                <div class="mb-3">
                    <label for="bio" class="form-label font-weight-bold">Biography (English)</label>
                    <textarea name="bio" 
                              id="bio" 
                              rows="3" 
                              class="form-control @error('bio') is-invalid @enderror" 
                              placeholder="Short biography in English...">{{ old('bio', $author->bio ?? '') }}</textarea>
                    @error('bio')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Author Login Password Card --}}
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header border-0 bg-white">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-key text-warning mr-1"></i> Author Login Password (লেখক ড্যাশবোর্ড পাসওয়ার্ড)
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label font-weight-bold">Password (পাসওয়ার্ড)</label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="{{ isset($author) ? 'Leave blank to keep current' : 'Min 8 characters' }}">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label font-weight-bold">Confirm Password</label>
                        <input type="password" 
                               name="password_confirmation" 
                               id="password_confirmation" 
                               class="form-control" 
                               placeholder="Re-type password">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Photo & Verification Card --}}
        <div class="card card-outline card-secondary shadow-sm mb-4">
            <div class="card-header border-0 bg-white">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-image text-secondary mr-1"></i> Profile Photo
                </h3>
            </div>
            <div class="card-body text-center">
                @if(isset($author) && $author->photo)
                    <img src="{{ $author->photo_url }}" 
                         alt="{{ $author->name }}" 
                         class="img-circle elevation-2 mb-3" 
                         style="width: 110px; height: 110px; object-fit: cover; border: 3px solid #C9A84C;">
                @endif
                <div class="form-group text-left">
                    <label for="photo" class="font-weight-bold small">Upload Photo</label>
                    <input type="file" name="photo" id="photo" class="form-control-file @error('photo') is-invalid @enderror" accept="image/*">
                    @error('photo')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Status Card --}}
        <div class="card card-outline card-success shadow-sm">
            <div class="card-header border-0 bg-white">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-toggle-on text-success mr-1"></i> Status & Visibility
                </h3>
            </div>
            <div class="card-body">
                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $author->is_active ?? true))>
                    <label class="custom-control-label font-weight-bold" for="is_active">Active Status</label>
                    <small class="form-text text-muted">Author profile is visible on store.</small>
                </div>

                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_verified" name="is_verified" value="1" @checked(old('is_verified', $author->is_verified ?? false))>
                    <label class="custom-control-label font-weight-bold" for="is_verified">Verified Author Badge</label>
                    <small class="form-text text-muted">Show blue verified tick on store.</small>
                </div>

                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="email_verified" name="email_verified" value="1" @checked(old('email_verified', isset($author) && $author->email_verified_at))>
                    <label class="custom-control-label font-weight-bold" for="email_verified">Mark Email as Verified</label>
                    <small class="form-text text-muted">Enables instant login access.</small>
                </div>
            </div>
        </div>
    </div>
</div>
