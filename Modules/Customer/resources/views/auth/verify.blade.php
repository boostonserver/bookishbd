@extends('customer::layouts.auth')

@section('page_title', 'ইমেইল ভেরিফিকেশন | Granthobazar')
@section('auth_icon', 'fas fa-envelope-open-text')
@section('auth_badge', 'ইমেইল যাচাইকরণ')
@section('auth_heading', 'আপনার ইনবক্স চেক করুন')
@section('auth_description', 'আপনার কাস্টমার ড্যাশবোর্ড ও সেবা উপভোগ করতে ইমেইল অ্যাড্রেসটি ভেরিফাই করুন।')

@section('auth_content')
    @if (session('status') === 'verification-link-sent')
        <div class="customer-alert customer-alert--success" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <div>আপনার ইমেইল অ্যাড্রেসে একটি নতুন ভেরিফিকেশন লিংক পাঠানো হয়েছে।</div>
        </div>
    @endif

    <div class="customer-verification-panel">
        <span class="customer-verification-panel__icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
        <p>আপনার ইমেইলে পাঠানো ভেরিফিকেশন মেসেজটি ওপেন করে সিকিউর লিংকে ক্লিক করুন। নিরাপত্তার স্বার্থে লিংকটির নির্দিষ্ট মেয়াদ থাকতে পারে।</p>
    </div>

    <form method="POST" action="{{ route('customer.verification.send') }}" class="customer-auth-form" data-customer-form>
        @csrf
        <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="পাঠানো হচ্ছে...">
            <span data-submit-label>ভেরিফিকেশন ইমেইল পুনরায় পাঠান</span>
            <i class="fas fa-redo" aria-hidden="true"></i>
        </button>
    </form>

    <form method="POST" action="{{ route('customer.logout') }}" class="customer-auth-secondary-form">
        @csrf
        <button type="submit" class="customer-link-button">লগআউট করে অন্য অ্যাকাউন্ট দিয়ে প্রবেশ করুন</button>
    </form>
@stop
