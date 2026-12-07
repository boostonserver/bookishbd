@extends('customer::layouts.app')

@section('title', 'Customer Dashboard')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">গ্রাহক ওভারভিউ</span>
            <h1 class="customer-page-title">স্বাগতম, {{ $customer->name }}</h1>
            <p class="customer-page-subtitle">আপনার কাস্টমার অ্যাকাউন্টের সার্বিক তথ্য, সাম্প্রতিক অর্ডার ও ব্যালেন্স এক নজরে দেখুন।</p>
        </div>
        <div class="customer-page-meta">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span>সুরক্ষিত অ্যাকাউন্ট</span>
        </div>
    </div>
@stop

@section('page_content')
    @if (session('status'))
        <div class="customer-alert customer-alert--success customer-alert--dismissible" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <div>{{ session('status') }}</div>
            <button type="button" class="customer-alert__close" data-dismiss="alert" aria-label="Dismiss notification">&times;</button>
        </div>
    @endif

    <section class="customer-welcome-card">
        <div class="customer-welcome-card__content">
            <span class="customer-welcome-card__badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                কাস্টমার কন্ট্রোল প্যানেল
            </span>
            <h2>আপনার গ্রন্থবাজার অ্যাকাউন্টে স্বাগতম</h2>
            <p>অর্ডারের সর্বশেষ অগ্রগতি ট্র্যাকিং, উইশলিস্ট এবং ওয়ালেট ব্যালেন্স এক বিশ্বস্ত প্ল্যাটফর্ম থেকে সহজে পরিচালনা করুন।</p>
            <div class="customer-welcome-card__actions">
                @if (Route::has('customer.orders.index'))
                    <a href="{{ route('customer.orders.index') }}" class="customer-btn customer-btn--primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        আমার অর্ডারসমূহ
                    </a>
                @endif
                <a href="{{ route('customer.account.profile.edit') }}" class="customer-btn customer-btn--outline">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    প্রোফাইল পরিচালনা
                </a>
                <a href="{{ route('products.index') }}" class="customer-btn customer-btn--outline">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    বইয়ের ক্যাটালগ
                </a>
            </div>
        </div>
    </section>

    <div class="row customer-stat-grid">
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                <div><span class="customer-stat-card__label">সর্বমোট অর্ডার</span><strong>{{ number_format($stats['orders']) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
                <div><span class="customer-stat-card__label">চলমান অর্ডার</span><strong>{{ number_format($stats['pending_orders']) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </span>
                <div><span class="customer-stat-card__label">প্রি-অর্ডার</span><strong>{{ number_format($stats['preorders']) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </span>
                <div><span class="customer-stat-card__label">প্রি-অর্ডার বকেয়া</span><strong>৳ {{ number_format($stats['preorder_balance_due'], 0) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </span>
                <div><span class="customer-stat-card__label">সংরক্ষিত বই</span><strong>{{ number_format($stats['wishlist']) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <a href="{{ route('customer.wallet.index') }}" class="text-decoration-none">
                <article class="customer-stat-card">
                    <span class="customer-stat-card__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                    </span>
                    <div><span class="customer-stat-card__label">ওয়ালেট ব্যালেন্স</span><strong>৳ {{ number_format((float) ($customer->wallet_balance ?? 0), 0) }}</strong></div>
                </article>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <a href="{{ route('customer.points.index') }}" class="text-decoration-none">
                <article class="customer-stat-card">
                    <span class="customer-stat-card__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="m7 6 2 4"/></svg>
                    </span>
                    <div><span class="customer-stat-card__label">রিওয়ার্ড পয়েন্ট</span><strong>{{ number_format((int) ($customer->point_balance ?? 0)) }}</strong></div>
                </article>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" x2="2" y1="8" y2="22"/><line x1="17.5" x2="9" y1="15" y2="15"/></svg>
                </span>
                <div><span class="customer-stat-card__label">অনুসারিত লেখক</span><strong>{{ number_format($stats['followed_authors'] ?? 0) }}</strong></div>
            </article>
        </div>
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                </span>
                <div><span class="customer-stat-card__label">অনুসারিত প্রকাশনী</span><strong>{{ number_format($stats['followed_publishers'] ?? 0) }}</strong></div>
            </article>
        </div>
    </div>

    @if(!empty($recentNotifications) && $recentNotifications->isNotEmpty())
        <section class="customer-card mb-4">
            <header class="customer-card__header">
                <div>
                    <span class="customer-card__eyebrow">অনুসরণ আপডেট</span>
                    <h3><i class="fas fa-bell text-warning" aria-hidden="true"></i> অনুসারিত লেখক ও প্রকাশনীর নতুন বই</h3>
                </div>
                @if (Route::has('customer.following-authors.index'))
                    <a href="{{ route('customer.following-authors.index') }}" class="customer-text-link">সকল নোটিফিকেশন <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                @endif
            </header>
            <div class="customer-card__body">
                <div class="list-group list-group-flush">
                    @foreach($recentNotifications as $notif)
                        @php
                            $data = $notif->data;
                            $productUrl = $data['url'] ?? (isset($data['product_slug']) ? route('products.show', $data['product_slug']) : '#');
                        @endphp
                        <div class="list-group-item d-flex align-items-center py-3 px-0 border-bottom">
                            <div class="mr-3" style="width: 48px; height: 64px; flex-shrink: 0; border-radius: 6px; overflow: hidden; border: 1px solid #EBE1CF;">
                                <img src="{{ $data['product_image'] ?? asset('images/book-placeholder.png') }}" alt="{{ $data['product_name'] ?? 'Book' }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="font-weight-bold mb-0">
                                        <a href="{{ $productUrl }}" class="text-dark text-decoration-none">
                                            {{ $data['title'] ?? 'নতুন বই প্রকাশিত হয়েছে' }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="text-muted small mb-0">{{ $data['message'] ?? '' }}</p>
                            </div>
                            <div class="ml-3">
                                <a href="{{ $productUrl }}" class="customer-btn customer-btn--sm customer-btn--primary">
                                    বইটি দেখুন
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="customer-card">
        <header class="customer-card__header">
            <div>
                <span class="customer-card__eyebrow">ক্রয় বিবরণী</span>
                <h3>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6"/><path d="M16 12h-6"/><path d="M10 16h4"/></svg>
                    সাম্প্রতিক অর্ডারসমূহ
                </h3>
            </div>
            @if (Route::has('customer.orders.index'))
                <a href="{{ route('customer.orders.index') }}" class="customer-text-link">সকল অর্ডার দেখুন <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            @endif
        </header>

        <div class="customer-card__body customer-card__body--flush">
            <div class="table-responsive">
                <table class="table customer-table mb-0">
                    <thead>
                        <tr><th>অর্ডার নম্বর</th><th>স্ট্যাটাস</th><th>মোট টাকা</th><th>অর্ডারের তারিখ</th><th class="text-right">পদক্ষেপ</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            @php($status = $order->status->value ?? (string) $order->status)
                            <tr>
                                <td data-label="অর্ডার নম্বর"><strong>{{ $order->order_number }}</strong></td>
                                <td data-label="স্ট্যাটাস"><span class="customer-status customer-status--{{ Str::slug($status) }}">{{ Str::headline($status) }}</span></td>
                                <td data-label="মোট টাকা"><strong>{{ $order->currency }} {{ number_format((float) $order->grand_total, 0) }}</strong></td>
                                <td data-label="অর্ডারের তারিখ">{{ optional($order->placed_at)->format('d M Y, h:i A') ?? 'উপলব্ধ নয়' }}</td>
                                <td data-label="পদক্ষেপ" class="text-right">
                                    <a href="{{ route('customer.orders.show', $order->public_id) }}" class="customer-btn customer-btn--sm customer-btn--outline" aria-label="View order {{ $order->order_number }}">বিস্তারিত</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="customer-empty-state customer-empty-state--compact"><span class="customer-empty-state__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span><strong>এখনো কোনো অর্ডার নেই</strong><span>বই অর্ডার সম্পন্ন হলে আপনার সাম্প্রতিক অর্ডারগুলো এখানে প্রদর্শিত হবে।</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@stop
