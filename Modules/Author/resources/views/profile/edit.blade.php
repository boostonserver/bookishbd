@extends('adminlte::page')

@section('title', 'লেখক প্রোফাইল এডিট')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-user-edit text-primary mr-2"></i>লেখক প্রোফাইল এডিট
            </h1>
            <p class="text-muted small mb-0">আপনার পরিচিতিমূলক তথ্য, ছবি, বায়ো (Bio) এবং পাসওয়ার্ড আপডেট করুন।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('author.dashboard') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> ড্যাশবোর্ড
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header border-0 bg-white">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-user text-secondary mr-1"></i> লেখকের তথ্য ও বায়োগ্রাফি
                    </h3>
                </div>
                <form action="{{ route('author.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Name & Bangla Name --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label font-weight-bold">
                                    লেখকের নাম (English) <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $author->name) }}" 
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
                                       value="{{ old('name_bn', $author->name_bn) }}">
                                @error('name_bn')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Email & Phone --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label font-weight-bold">
                                    লগইন ইমেইল অ্যাড্রেস <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $author->email) }}" 
                                       required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label font-weight-bold">
                                    মোবাইল / ফোন নম্বর
                                </label>
                                <input type="text" 
                                       name="phone" 
                                       id="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $author->phone) }}">
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Website --}}
                        <div class="mb-3">
                            <label for="website" class="form-label font-weight-bold">
                                পার্সোনাল ওয়েবসাইট / সোশ্যাল লিংক
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                </div>
                                <input type="url" 
                                       name="website" 
                                       id="website" 
                                       class="form-control @error('website') is-invalid @enderror" 
                                       placeholder="https://example.com" 
                                       value="{{ old('website', $author->website) }}">
                            </div>
                            @error('website')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Bio BN --}}
                        <div class="mb-3">
                            <label for="bio_bn" class="form-label font-weight-bold">
                                লেখকের পরিচিতি / বায়োগ্রাফি (বাংলা)
                            </label>
                            <textarea name="bio_bn" 
                                      id="bio_bn" 
                                      rows="4" 
                                      class="form-control @error('bio_bn') is-invalid @enderror" 
                                      placeholder="আপনার লেখক পরিচিতি লিখুন...">{{ old('bio_bn', $author->bio_bn) }}</textarea>
                            @error('bio_bn')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Bio EN --}}
                        <div class="mb-3">
                            <label for="bio" class="form-label font-weight-bold">
                                Biography (English)
                            </label>
                            <textarea name="bio" 
                                      id="bio" 
                                      rows="3" 
                                      class="form-control @error('bio') is-invalid @enderror" 
                                      placeholder="Short biography in English...">{{ old('bio', $author->bio) }}</textarea>
                            @error('bio')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Photo Upload --}}
                        <div class="mb-3">
                            <label for="photo" class="form-label font-weight-bold">
                                লেখকের ছবি পরিবর্তন করুন
                            </label>
                            <input type="file" 
                                   name="photo" 
                                   id="photo" 
                                   class="form-control-file @error('photo') is-invalid @enderror" 
                                   accept="image/*">
                            <small class="form-text text-muted">সুপারিশকৃত সাইজ: 300x300 px (JPG, PNG, WebP Max 2MB)</small>
                            @error('photo')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> প্রোফাইল সংরক্ষণ করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- SIDEBAR: PASSWORD & CURRENT PREVIEW --}}
        <div class="col-lg-4">
            {{-- CURRENT PROFILE PREVIEW --}}
            <div class="card shadow-sm border-0 mb-4" style="background-color: #181512 !important; color: #FAF5EA !important; border-radius: 10px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.3) !important;">
                <div class="card-body text-center p-4" style="background-color: #181512 !important; color: #FAF5EA !important;">
                    <img src="{{ $author->photo_url }}" 
                         alt="{{ $author->name }}" 
                         class="img-circle elevation-2 mb-3" 
                         style="width: 90px; height: 90px; object-fit: cover; border: 3px solid #C9A84C;">
                    <h5 class="font-weight-bold mb-1" style="color: #FFFFFF !important; font-size: 1.15rem;">{{ $author->name }}</h5>
                    @if($author->name_bn)
                        <div style="color: #C9A84C !important; font-weight: 600;" class="small mb-2">{{ $author->name_bn }}</div>
                    @endif
                    <div class="badge px-3 py-1 mb-3" style="background: #C9A84C; color: #181512; font-weight: 700; font-size: 11px; letter-spacing: 0.5px;">
                        <i class="fas fa-user-edit mr-1"></i>লেখক অ্যাকাউন্ট
                    </div>
                    <div class="text-left small border-top pt-3 mt-2" style="border-color: rgba(255,255,255,0.15) !important;">
                        <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                            <i class="fas fa-envelope mr-2" style="color: #C9A84C; width: 16px;"></i>
                            <span class="text-truncate">{{ $author->email ?? '—' }}</span>
                        </div>
                        @if($author->phone)
                            <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                                <i class="fas fa-phone mr-2" style="color: #C9A84C; width: 16px;"></i>
                                <span>{{ $author->phone }}</span>
                            </div>
                        @endif
                        @if($author->website)
                            <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                                <i class="fas fa-globe mr-2" style="color: #C9A84C; width: 16px;"></i>
                                <a href="{{ $author->website }}" target="_blank" style="color: #60A5FA;" class="text-truncate text-decoration-none">{{ $author->website }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- CHANGE PASSWORD CARD --}}
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header border-0 bg-white">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-key text-warning mr-1"></i> পাসওয়ার্ড পরিবর্তন
                    </h3>
                </div>
                <form action="{{ route('author.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="current_password" class="form-label font-weight-bold small">বর্তমান পাসওয়ার্ড</label>
                            <input type="password" name="current_password" id="current_password" class="form-control form-control-sm @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label font-weight-bold small">নতুন পাসওয়ার্ড</label>
                            <input type="password" name="password" id="password" class="form-control form-control-sm @error('password') is-invalid @enderror" required>
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label font-weight-bold small">কনফার্ম পাসওয়ার্ড</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-warning btn-sm font-weight-bold px-3" style="background: #C9A84C; border-color: #C9A84C; color: #181512;">
                            <i class="fas fa-lock mr-1"></i> পাসওয়ার্ড আপডেট
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
