@extends('customer::layouts.auth')

@section('page_title', 'পাসওয়ার্ড নিশ্চিতকরণ | Granthobazar')
@section('auth_icon', 'fas fa-user-shield')
@section('auth_badge', 'নিরাপত্তা যাচাই')
@section('auth_heading', 'আপনার পাসওয়ার্ড নিশ্চিত করুন')
@section('auth_description', 'আপনার সুরক্ষার স্বার্থে এই সুরক্ষিত অংশে প্রবেশের পূর্বে পাসওয়ার্ডটি দিন।')

@section('auth_content')
    <form method="POST" action="{{ route('customer.password.confirm') }}" class="customer-auth-form" data-customer-form>
        @csrf
        <div class="customer-field">
            <label for="password">পাসওয়ার্ড</label>
            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                <input id="password" type="password" name="password" autocomplete="current-password" placeholder="আপনার বর্তমান পাসওয়ার্ড লিখুন" required autofocus>
                <button type="button" class="customer-password-toggle" data-password-toggle="password" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
            </div>
            @error('password')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="যাচাই হচ্ছে...">
            <span data-submit-label>নিশ্চিত করে এগিয়ে যান</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
@stop
