@extends('customer::layouts.auth')

@section('page_title', 'নতুন পাসওয়ার্ড সেট করুন')
@section('auth_icon', 'fas fa-key')
@section('auth_badge', 'সুরক্ষিত রিকভারি')
@section('auth_heading', 'নতুন পাসওয়ার্ড নির্বাচন করুন')
@section('auth_description', 'একটি শক্তিশালী ও ইউনিক নতুন পাসওয়ার্ড ব্যবহার করুন।')

@section('auth_content')
    <form method="POST" action="{{ route('customer.password.update') }}" class="customer-auth-form" data-customer-form>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="customer-field">
            <label for="email">ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" autocomplete="username" inputmode="email" required autofocus>
            </div>
            @error('email')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="password">নতুন পাসওয়ার্ড</label>
            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="কমপক্ষে ৮টি অক্ষর" required>
                <button type="button" class="customer-password-toggle" data-password-toggle="password" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
            </div>
            @error('password')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <label for="password_confirmation">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
            <div class="customer-input-group">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="পুনরায় পাসওয়ার্ড লিখুন" required>
                <button type="button" class="customer-password-toggle" data-password-toggle="password_confirmation" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
            </div>
        </div>

        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="পাসওয়ার্ড পরিবর্তন হচ্ছে...">
            <span data-submit-label>পাসওয়ার্ড রিসেট করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
@stop
