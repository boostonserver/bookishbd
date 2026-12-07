@extends('customer::layouts.auth')

@section('page_title', 'গ্রাহক লগইন')
@section('auth_icon', 'fas fa-lock')
@section('auth_badge', 'নিরাপদ লগইন')
@section('auth_heading', 'স্বাগতম')
@section('auth_description', 'আপনার অর্ডারসমূহ দেখতে এবং অ্যাকাউন্ট পরিচালনা করতে লগইন করুন।')

@section('auth_content')
    <form method="POST" action="{{ route('customer.login') }}" class="customer-auth-form" data-customer-form>
        @csrf

        <div class="customer-field">
            <label for="email">ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    autocomplete="username"
                    inputmode="email"
                    required
                    autofocus
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
            </div>
            @error('email')<span id="email-error" class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-field">
            <div class="customer-field__label-row">
                <label for="password">পাসওয়ার্ড</label>
                <a href="{{ route('customer.password.request') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
            </div>
            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="আপনার পাসওয়ার্ড লিখুন"
                    autocomplete="current-password"
                    required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                >
                <button type="button" class="customer-password-toggle" data-password-toggle="password" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')<span id="password-error" class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <div class="customer-auth-options">
            <label class="customer-checkbox">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span class="customer-checkbox__control" aria-hidden="true"><i class="fas fa-check"></i></span>
                <span>আমাকে লগইন অবস্থায় রাখুন</span>
            </label>
        </div>

        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="লগইন হচ্ছে...">
            <span data-submit-label>অ্যাকাউন্টে প্রবেশ করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="customer-auth-switch">
        নতুন গ্রাহক?
        <a href="{{ route('customer.register') }}">নতুন অ্যাকাউন্ট তৈরি করুন</a>
    </p>
@stop
