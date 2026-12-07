@extends('customer::layouts.app')

@section('title', 'পাসওয়ার্ড পরিবর্তন')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">অ্যাকাউন্ট নিরাপত্তা</span>
            <h1 class="customer-page-title">পাসওয়ার্ড পরিবর্তন করুন</h1>
            <p class="customer-page-subtitle">আপনার অ্যাকাউন্ট নিরাপদ রাখতে একটি শক্তিশালী ও ইউনিক পাসওয়ার্ড ব্যবহার করুন।</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="customer-btn customer-btn--outline"><i class="fas fa-arrow-left" aria-hidden="true"></i> ড্যাশবোর্ড</a>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <div class="row">
        <div class="col-lg-8">
            <section class="customer-card">
                <header class="customer-card__header"><div><span class="customer-card__eyebrow">নিরাপত্তা তথ্য</span><h3><i class="fas fa-lock" aria-hidden="true"></i> পাসওয়ার্ড আপডেট</h3></div></header>
                <div class="customer-card__body">
                    <form method="POST" action="{{ route('customer.account.password.update') }}" data-customer-form>
                        @csrf
                        @method('PUT')

                        <div class="customer-field">
                            <label for="current_password">বর্তমান পাসওয়ার্ড <span class="customer-required">*</span></label>
                            <div class="customer-input-group @error('current_password') customer-input-group--invalid @enderror">
                                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-unlock-alt"></i></span>
                                <input id="current_password" type="password" name="current_password" autocomplete="current-password" placeholder="বর্তমান পাসওয়ার্ড দিন" required autofocus>
                                <button type="button" class="customer-password-toggle" data-password-toggle="current_password" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
                            </div>
                            @error('current_password')<span class="customer-field__error">{{ $message }}</span>@enderror
                        </div>

                        <div class="customer-field">
                            <label for="password">নতুন পাসওয়ার্ড <span class="customer-required">*</span></label>
                            <div class="customer-input-group @error('password') customer-input-group--invalid @enderror">
                                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-key"></i></span>
                                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="কমপক্ষে ৮ অক্ষরের নতুন পাসওয়ার্ড" required>
                                <button type="button" class="customer-password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
                            </div>
                            @error('password')<span class="customer-field__error">{{ $message }}</span>@enderror
                        </div>

                        <div class="customer-field">
                            <label for="password_confirmation">নতুন পাসওয়ার্ড নিশ্চিত করুন <span class="customer-required">*</span></label>
                            <div class="customer-input-group">
                                <span class="customer-input-group__icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="নতুন পাসওয়ার্ডটি আবার লিখুন" required>
                                <button type="button" class="customer-password-toggle" data-password-toggle="password_confirmation" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
                            </div>
                        </div>

                        <div class="customer-form-actions">
                            <button type="submit" class="customer-btn customer-btn--primary" data-submit-button data-loading-text="আপডেট হচ্ছে...">
                                <span data-submit-label><i class="fas fa-key" aria-hidden="true"></i> পাসওয়ার্ড পরিবর্তন করুন</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
        <div class="col-lg-4">
            <aside class="customer-card customer-card--dark customer-card--sticky">
                <div class="customer-card__body">
                    <span class="customer-card__eyebrow">নিরাপত্তা পরামর্শ</span>
                    <h3>অনুমান করা কঠিন এমন পাসওয়ার্ড ব্যবহার করুন।</h3>
                    <ul class="customer-check-list">
                        <li><i class="fas fa-check" aria-hidden="true"></i> ইউনিক ও জটিল পাসওয়ার্ড ব্যবহার করুন</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> সহজেই অনুমেয় ব্যক্তিগত তথ্য এড়িয়ে চলুন</li>
                        <li><i class="fas fa-check" aria-hidden="true"></i> অন্য কাউকে আপনার পাসওয়ার্ড শেয়ার করবেন না</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@stop
