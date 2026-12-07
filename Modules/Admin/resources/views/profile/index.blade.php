@extends('adminlte::page')

@section('title', 'Admin Profile Management (প্রোফাইল ব্যবস্থাপনা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">
                <i class="fas fa-user-shield mr-2 text-primary"></i>My Profile (অ্যাডমিন প্রোফাইল)
            </h1>
            <small class="text-muted">আপনার ব্যক্তিগত তথ্য, ইমেইল, ছবি এবং পাসওয়ার্ড নিরাপদে পরিবর্তন করুন।</small>
        </div>
        <div class="mt-2 mt-md-0">
            <span class="badge badge-success px-3 py-2" style="font-size: 13px;">
                <i class="fas fa-check-circle mr-1"></i> Active Administrator
            </span>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="Error" dismissable>
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        </x-adminlte-alert>
    @endif

    <div class="row">
        {{-- Left Column: Account Overview Card --}}
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card card-outline card-primary shadow-sm text-center">
                <div class="card-body p-4">
                    {{-- Avatar --}}
                    <div class="position-relative d-inline-block mb-3" style="width: 120px; height: 120px;">
                        <img src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}"
                             id="profileAvatarPreview"
                             class="rounded-circle shadow-sm"
                             style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #2271b1; display: block;">
                        @if($admin->avatar)
                            <form action="{{ route('admin.profile.avatar.remove') }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('আপনি কি নিশ্চিতভাবে প্রোফাইল ছবি মুছে ফেলতে চান?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs rounded-circle position-absolute d-flex align-items-center justify-content-center"
                                        style="bottom: 2px; right: 2px; width: 30px; height: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.25);" title="ছবি মুছে ফেলুন">
                                    <i class="fas fa-trash-alt" style="font-size: 11px;"></i>
                                </button>
                            </form>
                        @endif
                    </div>

                    <h4 class="font-weight-bold mb-1 text-dark">{{ $admin->name }}</h4>
                    <p class="text-muted small mb-3">
                        <i class="fas fa-envelope mr-1 text-primary"></i> {{ $admin->email }}
                    </p>

                    <div class="d-flex justify-content-center gap-1 flex-wrap mb-3">
                        @forelse($roles as $role)
                            <span class="badge badge-primary px-2 py-1 mr-1" style="font-size: 11px;">
                                <i class="fas fa-shield-alt mr-1"></i> {{ $role }}
                            </span>
                        @empty
                            <span class="badge badge-secondary px-2 py-1" style="font-size: 11px;">
                                <i class="fas fa-user-tag mr-1"></i> Admin User
                            </span>
                        @endforelse
                    </div>

                    <hr class="my-3">

                    <div class="text-left small text-muted">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span><i class="fas fa-id-badge mr-1 text-secondary"></i> Admin ID:</span>
                            <strong class="text-dark">#ADM-{{ str_pad((string)$admin->id, 3, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span><i class="fas fa-calendar-alt mr-1 text-secondary"></i> Member Since:</span>
                            <strong class="text-dark">{{ $admin->created_at?->format('d M Y') ?? '—' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span><i class="fas fa-clock mr-1 text-secondary"></i> Last Updated:</span>
                            <strong class="text-dark">{{ $admin->updated_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span><i class="fas fa-key mr-1 text-secondary"></i> Permissions:</span>
                            <strong class="text-primary">{{ count($permissions) }} Assigned</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Permissions Overview Box --}}
            @if(count($permissions) > 0)
                <div class="card card-outline card-secondary shadow-sm">
                    <div class="card-header py-2 px-3">
                        <h6 class="card-title font-weight-bold text-sm mb-0">
                            <i class="fas fa-lock mr-1 text-info"></i> Your Active Permissions
                        </h6>
                    </div>
                    <div class="card-body p-3" style="max-height: 220px; overflow-y: auto;">
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($permissions as $perm)
                                <span class="badge badge-light border text-muted px-2 py-1 mb-1 mr-1" style="font-size: 10.5px;">
                                    <i class="fas fa-check mr-1 text-success"></i> {{ $perm }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column: Settings and Password Forms --}}
        <div class="col-lg-8 col-md-7">
            {{-- Card 1: Profile Information --}}
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-user-edit mr-2 text-primary"></i>Profile Information (প্রোফাইল তথ্য)
                    </h3>
                </div>
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="adminName" class="font-weight-bold text-dark">
                                Full Name (পূর্ণ নাম) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                                </div>
                                <input type="text" name="name" id="adminName"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $admin->name) }}" required placeholder="আপনার নাম লিখুন">
                            </div>
                            @error('name')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="adminEmail" class="font-weight-bold text-dark">
                                Email Address (ইমেইল ঠিকানা) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                                </div>
                                <input type="email" name="email" id="adminEmail"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $admin->email) }}" required placeholder="admin@example.com">
                            </div>
                            @error('email')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="adminAvatar" class="font-weight-bold text-dark d-block">
                                Profile Photo / Avatar (প্রোফাইল ছবি)
                            </label>

                            <input type="hidden" name="avatar_path" id="admin_avatar_path" value="">

                            <div class="d-flex align-items-center mb-2">
                                <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm" id="btn-open-profile-media-picker">
                                    <i class="fas fa-images mr-1"></i> Browse Media Library (মিডিয়া লাইব্রেরি থেকে বাছাই)
                                </button>
                                <span class="text-muted small ml-2">— অথবা কম্পিউটার থেকে ফাইল দিন —</span>
                            </div>

                            <div class="custom-file">
                                <input type="file" name="avatar" id="adminAvatar"
                                       class="custom-file-input @error('avatar') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml,image/avif"
                                       onchange="previewAvatar(this);">
                                <label class="custom-file-label" for="adminAvatar" id="adminAvatarLabel">ছবি সিলেক্ট করুন (Max 10MB)</label>
                            </div>
                            <small class="form-text text-muted mt-1">
                                <i class="fas fa-info-circle mr-1"></i> সমর্থিত ফরম্যাট: JPG, JPEG, PNG, WebP, SVG, AVIF (সর্বোচ্চ ১০ মেগাবাইট)
                            </small>
                            @error('avatar')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                            @error('avatar_path')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Save Changes (সংরক্ষণ করুন)
                        </button>
                    </div>
                </form>
            </div>

            {{-- Card 2: Security & Password Change --}}
            <div class="card card-outline card-danger shadow-sm">
                <div class="card-header bg-light">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-shield-alt mr-2 text-danger"></i>Security & Password (পাসওয়ার্ড পরিবর্তন)
                    </h3>
                </div>
                <form action="{{ route('admin.profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body p-4">
                        <div class="alert alert-info py-2 small mb-3">
                            <i class="fas fa-lock mr-1"></i> অ্যাকাউন্ট নিরাপদ রাখতে নিয়মিত পাসওয়ার্ড পরিবর্তন করুন। নতুন পাসওয়ার্ড অন্তত ৮ অক্ষরের হতে হবে।
                        </div>

                        <div class="form-group mb-3">
                            <label for="currentPassword" class="font-weight-bold text-dark">
                                Current Password (বর্তমান পাসওয়ার্ড) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
                                </div>
                                <input type="password" name="current_password" id="currentPassword"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       required placeholder="বর্তমান পাসওয়ার্ড টাইপ করুন">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="currentPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            @error('current_password')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newPassword" class="font-weight-bold text-dark">
                                    New Password (নতুন পাসওয়ার্ড) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                                    </div>
                                    <input type="password" name="password" id="newPassword"
                                           class="form-control @error('password') is-invalid @enderror"
                                           required minlength="8" placeholder="নতুন পাসওয়ার্ড (কমপক্ষে ৮ অক্ষর)">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="newPassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @error('password')
                                    <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="confirmPassword" class="font-weight-bold text-dark">
                                    Confirm New Password (কনফার্ম পাসওয়ার্ড) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white"><i class="fas fa-check-double text-muted"></i></span>
                                    </div>
                                    <input type="password" name="password_confirmation" id="confirmPassword"
                                           class="form-control"
                                           required minlength="8" placeholder="নতুন পাসওয়ার্ডটি পুনরায় লিখুন">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary toggle-pwd" type="button" data-target="confirmPassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-danger font-weight-bold px-4 shadow-sm">
                            <i class="fas fa-key mr-1"></i> Update Password (পাসওয়ার্ড আপডেট করুন)
                        </button>
                    </div>
                </form>
            </div>
    </div>

    @include('admin::media.partials.picker-modal')
@stop

@section('js')
    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#profileAvatarPreview').attr('src', e.target.result);
                    $('#admin_avatar_path').val(''); // Clear media library path when direct file chosen
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }

        $(function () {
            // Profile Media Library Picker
            document.getElementById('btn-open-profile-media-picker')?.addEventListener('click', function () {
                if (window.wpMediaPicker) {
                    window.wpMediaPicker.open({
                        mode: 'single',
                        title: 'Select Admin Avatar from Media Library',
                        buttonText: 'Use as Profile Avatar',
                        onSelect: function (selectedItem) {
                            if (selectedItem) {
                                const path = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                                $('#admin_avatar_path').val(path);
                                $('#profileAvatarPreview').attr('src', selectedItem.url);
                                $('#adminAvatar').val('');
                                $('#adminAvatarLabel').text('Selected: ' + (selectedItem.file_name || 'Media Avatar'));
                            }
                        }
                    });
                }
            });

            // Toggle Password Visibility
            $('.toggle-pwd').on('click', function () {
                const targetId = $(this).data('target');
                const input = $('#' + targetId);
                const icon = $(this).find('i');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
@stop
