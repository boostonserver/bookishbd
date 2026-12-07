@extends('customer::layouts.app')

@section('title', $title)

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">গ্রাহক সেবা</span>
            <h1 class="customer-page-title">{{ $title }}</h1>
            <p class="customer-page-subtitle">এই ফিচারটি খুব শীঘ্রই গ্রাহকদের জন্য উন্মুক্ত করা হবে।</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="customer-btn customer-btn--outline"><i class="fas fa-arrow-left" aria-hidden="true"></i> ড্যাশবোর্ড</a>
    </div>
@stop

@section('page_content')
    <section class="customer-card customer-feature-notice">
        <div class="customer-feature-notice__icon" aria-hidden="true"><i class="fas fa-tools"></i></div>
        <div>
            <span class="customer-card__eyebrow">উন্নয়ন কার্যক্রম চলমান</span>
            <h2>ফিচারটি বর্তমানে প্রস্তুত করা হচ্ছে</h2>
            <p>
                এই সুবিধাটি আরও উন্নত ও ব্যবহারবান্ধব করতে কাজ চলছে। খুব শীঘ্রই এটি চালু হবে।
            </p>
        </div>
    </section>
@stop
