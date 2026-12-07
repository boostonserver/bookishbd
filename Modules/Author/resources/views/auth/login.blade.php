@extends('author::layouts.auth')

@section('page_title', 'লেখক লগইন')
@section('auth_icon', 'fas fa-pen-nib')
@section('auth_badge', 'নিরাপদ লেখক লগইন')
@section('auth_heading', 'স্বাগতম প্রিয় লেখক')
@section('auth_description', 'আপনার লেখক ড্যাশবোর্ডে প্রবেশ করতে লগইন করুন।')

@section('showcase_eyebrow', 'লেখক পোর্টাল')
@section('showcase_heading', 'আপনার পাঠক সমাজ, বই ও বিক্রির হিসাব এক জায়গায়।')
@section('showcase_description', 'আপনার রচিত ও অনূদিত বইয়ের পাঠক প্রতিক্রিয়া, ফলোয়ার সংখ্যা এবং বিক্রিত কপির হিসাব দেখুন।')
@section('showcase_footer_tag', 'লেখক ও অনুবাদক হাব')
@section('panel_footer_tag', 'নিরাপদ লেখক প্রবেশাধিকার')

@section('showcase_benefits')
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-users"></i></span>
        <div>
            <strong>পাঠক ফলোয়ার সংখ্যা</strong>
            <small>আপনার অনুরাগী পাঠকদের সংখ্যা জানুন</small>
        </div>
    </div>
    <div class="customer-auth-benefit">
        <span aria-hidden="true"><i class="fas fa-book-open"></i></span>
        <div>
            <strong>বই বিক্রয় পরিসংখ্যান</strong>
            <small>কোন বই কত কপি বিক্রি হলো ও প্রকাশনীর তথ্য</small>
        </div>
    </div>
@stop

@section('auth_content')
    <form method="POST" action="{{ route('author.login') }}" class="customer-auth-form" data-customer-form>
        @csrf

        <div class="customer-field">
            <label for="email">লেখকের ইমেইল অ্যাড্রেস</label>
            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="author@example.com"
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
                @if (Route::has('author.password.request'))
                    <a href="{{ route('author.password.request') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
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
            <span data-submit-label>লেখক ড্যাশবোর্ডে প্রবেশ করুন</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="customer-auth-switch">
        লগইন করতে সমস্যা হচ্ছে?
        <span class="text-muted">অ্যাকাউন্ট তথ্যের জন্য অ্যাডমিন টিমের সাথে যোগাযোগ করুন।</span>
    </p>
@stop
