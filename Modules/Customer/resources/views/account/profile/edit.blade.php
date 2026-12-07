@extends('customer::layouts.app')

@section('title', 'আমার প্রোফাইল ও তথ্য')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">অ্যাকাউন্ট সেটিংস</span>
            <h1 class="customer-page-title">ব্যক্তিগত তথ্যাবলী</h1>
            <p class="customer-page-subtitle">অর্ডার আপডেট ও অ্যাকাউন্ট সুরক্ষার জন্য সঠিক তথ্য ব্যবহার করুন।</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="customer-btn customer-btn--outline"><i class="fas fa-arrow-left" aria-hidden="true"></i> ড্যাশবোর্ড</a>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <div class="row">
        <div class="col-lg-8">
            <section class="customer-card">
                <header class="customer-card__header">
                    <div><span class="customer-card__eyebrow">প্রোফাইল বিবরণ</span><h3><i class="fas fa-user" aria-hidden="true"></i> আপনার তথ্য</h3></div>
                </header>
                <div class="customer-card__body">
                    <form method="POST" action="{{ route('customer.account.profile.update') }}" data-customer-form>
                        @csrf
                        @method('PUT')

                        <div class="customer-field">
                            <label for="name">পূর্ণ নাম <span class="customer-required">*</span></label>
                            <div class="customer-input-group @error('name') customer-input-group--invalid @enderror">
                                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-user"></i></span>
                                <input id="name" type="text" name="name" value="{{ old('name', $customer->name) }}" maxlength="120" autocomplete="name" required autofocus>
                            </div>
                            @error('name')<span class="customer-field__error">{{ $message }}</span>@enderror
                        </div>

                        <div class="customer-field">
                            <label for="email">ইমেইল অ্যাড্রেস <span class="customer-required">*</span></label>
                            <div class="customer-input-group @error('email') customer-input-group--invalid @enderror">
                                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                                <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}" maxlength="190" autocomplete="email" inputmode="email" required>
                            </div>
                            @error('email')<span class="customer-field__error">{{ $message }}</span>@enderror
                            <small class="customer-field__help">ইমেইল পরিবর্তন করলে পরবর্তীতে লগইন ও নোটিফিকেশনের জন্য নতুন ইমেইল কার্যকর হবে।</small>
                        </div>

                        <div class="customer-form-actions">
                            <button type="submit" class="customer-btn customer-btn--primary" data-submit-button data-loading-text="সংরক্ষণ হচ্ছে...">
                                <span data-submit-label><i class="fas fa-save" aria-hidden="true"></i> পরিবর্তন সংরক্ষণ করুন</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <aside class="customer-card customer-card--dark customer-card--sticky">
                <div class="customer-card__body">
                    <span class="customer-card__eyebrow">নিরাপত্তা বার্তা</span>
                    <h3>সক্রিয় ও সঠিক ইমেইল ব্যবহার করুন।</h3>
                    <p>বই অর্ডারের কনফার্মেশন ও পাসওয়ার্ড রিকভারির নোটিফিকেশন আপনার অ্যাকাউন্টের ঠিকানায় পাঠানো হয়।</p>
                    <a href="{{ route('customer.account.password.edit') }}" class="customer-btn customer-btn--dark-outline customer-btn--block"><i class="fas fa-key" aria-hidden="true"></i> পাসওয়ার্ড পরিবর্তন করুন</a>
                </div>
            </aside>
        </div>
    </div>
@stop
