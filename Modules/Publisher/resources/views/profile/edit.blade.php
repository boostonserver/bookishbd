@extends('adminlte::page')

@section('title', 'প্রকাশক প্রোফাইল সেটিংস')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-user-cog text-primary mr-2"></i>প্রকাশক প্রোফাইল সেটিংস
            </h1>
            <p class="text-muted small mb-0">আপনার প্রকাশনীর তথ্য, লোগো এবং পাসওয়ার্ড আপডেট করুন।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.dashboard') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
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
                        <i class="fas fa-building text-secondary mr-1"></i> প্রকাশনীর তথ্য
                    </h3>
                </div>
                <form action="{{ route('publisher.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Name --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label font-weight-bold">
                                    প্রকাশনীর নাম (English) <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $publisher->name) }}" 
                                       required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label font-weight-bold">
                                    লগইন ইমেইল অ্যাড্রেস <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $publisher->email) }}" 
                                       required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone & Website --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label font-weight-bold">
                                    মোবাইল / ফোন নম্বর
                                </label>
                                <input type="text" 
                                       name="phone" 
                                       id="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $publisher->phone) }}">
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="website" class="form-label font-weight-bold">
                                    অফিসিয়াল ওয়েবসাইট URL
                                </label>
                                <input type="url" 
                                       name="website" 
                                       id="website" 
                                       class="form-control @error('website') is-invalid @enderror" 
                                       placeholder="https://publication.com" 
                                       value="{{ old('website', $publisher->website) }}">
                                @error('website')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="mb-3">
                            <label for="address" class="form-label font-weight-bold">
                                প্রকাশনীর ঠিকানা
                            </label>
                            <textarea name="address" 
                                      id="address" 
                                      rows="2" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      placeholder="বাংলাবাজার, ঢাকা...">{{ old('address', $publisher->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label font-weight-bold">
                                প্রকাশনীর পরিচিতি / বিবরণ
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="প্রকাশনীর সংক্ষিপ্ত বিবরণ...">{{ old('description', $publisher->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Logo Upload --}}
                        <div class="mb-3">
                            <label for="photo" class="form-label font-weight-bold">
                                প্রকাশনীর লোগো পরিবর্তন করুন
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

        {{-- SIDEBAR: PASSWORD & PREVIEW --}}
        <div class="col-lg-4">
            {{-- CURRENT PREVIEW --}}
            <div class="card shadow-sm border-0 mb-4" style="background-color: #181512 !important; color: #FAF5EA !important; border-radius: 10px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.3) !important;">
                <div class="card-body text-center p-4" style="background-color: #181512 !important; color: #FAF5EA !important;">
                    <img src="{{ $publisher->photo_url }}" 
                         alt="{{ $publisher->name }}" 
                         class="img-circle elevation-2 mb-3" 
                         style="width: 90px; height: 90px; object-fit: cover; border: 3px solid #C9A84C;">
                    <h5 class="font-weight-bold mb-1" style="color: #FFFFFF !important; font-size: 1.15rem;">{{ $publisher->name }}</h5>
                    <div class="badge px-3 py-1 mb-3" style="background: #C9A84C; color: #181512; font-weight: 700; font-size: 11px; letter-spacing: 0.5px;">
                        <i class="fas fa-building mr-1"></i>প্রকাশনী অ্যাকাউন্ট
                    </div>
                    <div class="text-left small border-top pt-3 mt-2" style="border-color: rgba(255,255,255,0.15) !important;">
                        <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                            <i class="fas fa-envelope mr-2" style="color: #C9A84C; width: 16px;"></i>
                            <span class="text-truncate">{{ $publisher->email ?? '—' }}</span>
                        </div>
                        @if($publisher->phone)
                            <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                                <i class="fas fa-phone mr-2" style="color: #C9A84C; width: 16px;"></i>
                                <span>{{ $publisher->phone }}</span>
                            </div>
                        @endif
                        @if($publisher->website)
                            <div class="mb-2 d-flex align-items-center" style="color: #E5E7EB !important;">
                                <i class="fas fa-globe mr-2" style="color: #C9A84C; width: 16px;"></i>
                                <a href="{{ $publisher->website }}" target="_blank" style="color: #60A5FA;" class="text-truncate text-decoration-none">{{ $publisher->website }}</a>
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
                <form action="{{ route('publisher.profile.password') }}" method="POST">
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
