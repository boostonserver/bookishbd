@extends('publisher::layouts.auth')

@section('page_title', 'প্রকাশক লগইন')
@section('auth_icon', 'fas fa-building')
@section('auth_badge', 'নিরাপদ প্রকাশক লগইন')
@section('auth_heading', 'স্বাগতম প্রকাশক')
@section('auth_description', 'আপনার প্রকাশনীর ড্যাশবোর্ডে প্রবেশ করতে লগইন করুন।')

@section('showcase_eyebrow', 'প্রকাশক পোর্টাল')
@section('showcase_heading', 'আপনার প্রকাশনীর সকল বই, সেলস ও স্টক এক নজরে।')
@section('showcase_description', 'প্রকাশিত বইয়ের তালিকা, রিয়েলটাইম সেলস হিসাব, স্টক সতর্কতা এবং সরাসরি সাপোর্ট টিকেট পরিচালনা করুন।')
@section('showcase_footer_tag', 'অফিসিয়াল প্রকাশক হাব')
@section('panel_footer_tag', 'নিরাপদ প্রকাশক প্রবেশাধিকার')

@section('showcase_benefits')
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-chart-line"></i></span>
        <div>
            <strong>সেলস ও স্টক অ্যানালিটিক্স</strong>
            <small>কত কপি ও কত টাকার বই বিক্রি হলো জানুন</small>
        </div>
    </div>
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-headset"></i></span>
        <div>
            <strong>সাপোর্ট টিকেট সুবিধা</strong>
            <small>নতুন বই ও স্টক আপডেটের তাৎক্ষণিক রিকোয়েস্ট</small>
        </div>
    </div>
@stop

@section('auth_content')
    <form method="POST" action="{{ route('publisher.login') }}" class="customer-auth-form" data-customer-form>
        @csrf

        <div class="customer-field">
            <label for="email">প্রকাশনীর ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="publisher@example.com"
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
                @if (Route::has('publisher.password.request'))
                    <a href="{{ route('publisher.password.request') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
                @endif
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
            <span data-submit-label>প্রকাশক প্যানেলে প্রবেশ করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="customer-auth-switch">
        নতুন প্রকাশনী?
        <span class="text-muted">অ্যাকাউন্টের জন্য অ্যাডমিনের সাথে যোগাযোগ করুন।</span>
    </p>
@stop
