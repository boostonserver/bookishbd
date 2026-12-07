@extends('customer::layouts.auth')

@section('page_title', 'পাসওয়ার্ড পুনরুদ্ধার')
@section('auth_icon', 'fas fa-paper-plane')
@section('auth_badge', 'পাসওয়ার্ড রিকভারি')
@section('auth_heading', 'পাসওয়ার্ড রিসেট করুন')
@section('auth_description', 'আপনার অ্যাকাউন্টের ইমেইল দিন, আমরা একটি নিরাপদ পাসওয়ার্ড রিসেট লিংক পাঠাবো।')

@section('auth_content')
    <form method="POST" action="{{ route('customer.password.email') }}" class="customer-auth-form" data-customer-form>
        @csrf
        <div class="customer-field">
            <label for="email">ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" placeholder="you@example.com" required autofocus>
            </div>
            @error('email')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="লিংক পাঠানো হচ্ছে...">
            <span data-submit-label>পাসওয়ার্ড রিসেট লিংক পাঠান</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="customer-auth-switch"><a href="{{ route('customer.login') }}"><i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>লগইন পেজে ফিরে যান</a></p>
@stop
