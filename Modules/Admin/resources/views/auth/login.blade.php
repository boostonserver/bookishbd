@extends('admin::auth.layouts.auth')

@section('page_title', 'অ্যাডমিন লগইন')
@section('auth_icon', 'fas fa-shield-alt')
@section('auth_badge', 'প্রশাসনিক নিরাপত্তা')
@section('auth_heading', 'স্বাগতম অ্যাডমিন')
@section('auth_description', 'আপনার অ্যাডমিন ক্রেডেনশিয়াল দিয়ে কেন্দ্রীয় ড্যাশবোর্ডে প্রবেশ করুন।')

@section('showcase_eyebrow', 'অ্যাডমিনিস্ট্রেশন পোর্টাল')
@section('showcase_heading', 'গ্রন্থবাজার সেন্ট্রাল কন্ট্রোল ও ম্যানেজমেন্ট ওয়ার্কস্পেস।')
@section('showcase_description', 'পণ্য, অর্ডার, কাস্টমার, ইনভেন্টরি ও প্রকাশনীর যাবতীয় কার্যক্রম সুনিপুণভাবে পরিচালনা করুন।')
@section('showcase_footer_tag', 'প্রশাসনিক নিয়ন্ত্রণ কক্ষ')
@section('panel_footer_tag', 'অনুমোদিত কর্মকর্তা ব্যতীত প্রবেশ নিষেধ')

@section('showcase_benefits')
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
        <div>
            <strong>সুরক্ষিত এক্সেস</strong>
            <small>এনক্রিপ্টেড প্রশাসনিক অধিবেশন</small>
        </div>
    </div>
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-sliders-h"></i></span>
        <div>
            <strong>কেন্দ্রীয় নিয়ন্ত্রণ</strong>
            <small>পণ্য, অর্ডার ও ব্যবহারকারী ব্যবস্থাপনা</small>
        </div>
    </div>
@stop

@section('auth_content')
    <form method="POST" action="{{ route('admin.login') }}" class="customer-auth-form" data-customer-form>
        @csrf

        <div class="customer-field">
            <label for="email">অ্যাডমিন ইমেইল</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@granthobazar.com"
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
                @if (Route::has('admin.password.request'))
                    <a href="{{ route('admin.password.request') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
                @endif
            </div>
            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="আপনার গোপন পাসওয়ার্ড লিখুন"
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
            <span data-submit-label>অ্যাডমিন প্যানেলে প্রবেশ করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
@stop
