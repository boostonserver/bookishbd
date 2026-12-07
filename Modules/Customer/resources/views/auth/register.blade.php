@extends('customer::layouts.auth')

@section('page_title', 'নতুন গ্রাহক অ্যাকাউন্ট তৈরি')
@section('auth_icon', 'fas fa-user-plus')
@section('auth_badge', 'নতুন গ্রাহক')
@section('auth_heading', 'নতুন অ্যাকাউন্ট তৈরি করুন')
@section('auth_description', 'সহজে বই অর্ডার, ট্র্যাকিং এবং বিশেষ ছাড়ের সুবিধা পেতে অ্যাকাউন্ট খুলুন।')

@section('auth_content')
    <form method="POST" action="{{ route('customer.register') }}" class="customer-auth-form" data-customer-form>
        @csrf

        <div class="customer-field">
            <label for="name">আপনার পুরো নাম</label>
            <div class="customer-input-group @error('name') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-user"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" placeholder="আপনার নাম লিখুন" required autofocus>
            </div>
            @error('name')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="email">ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="190" autocomplete="username" inputmode="email" placeholder="you@example.com" required>
            </div>
            @error('email')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="phone">মোবাইল নম্বর <span style="font-weight: normal; font-size: 11px; color: #64748b;">(আগের অর্ডারের পয়েন্ট লিঙ্ক করতে)</span></label>
            <div class="customer-input-group @error('phone') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="20" autocomplete="tel" placeholder="01XXXXXXXXX">
            </div>
            @error('phone')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="password">পাসওয়ার্ড</label>
            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="কমপক্ষে ৮টি অক্ষর" required>
                <button type="button" class="customer-password-toggle" data-password-toggle="password" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
            </div>
            @error('password')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="password_confirmation">পাসওয়ার্ড নিশ্চিত করুন</label>
            <div class="customer-input-group">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="পুনরায় পাসওয়ার্ড লিখুন" required>
                <button type="button" class="customer-password-toggle" data-password-toggle="password_confirmation" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
            </div>
        </div>

        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="অ্যাকাউন্ট তৈরি হচ্ছে...">
            <span data-submit-label>অ্যাকাউন্ট তৈরি করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="customer-auth-switch">ইতিমধ্যে অ্যাকাউন্ট রয়েছে? <a href="{{ route('customer.login') }}">লগইন করুন</a></p>
@stop
