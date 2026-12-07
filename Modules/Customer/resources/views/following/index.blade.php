@extends('customer::layouts.app')

@section('title', 'আমার অনুসারিত লেখক ও প্রকাশনী')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">অনুসরণ ও নোটিফিকেশন</span>
            <h1 class="customer-page-title">আমার অনুসারিত লেখক ও প্রকাশনী</h1>
            <p class="customer-page-subtitle">আপনার পছন্দের লেখক ও প্রকাশনীকে অনুসরণ করুন এবং তাদের নতুন বই প্রকাশের সাথে সাথে নোটিফিকেশন পান।</p>
        </div>
    </div>
@stop

@section('page_content')
    {{-- STATS SUMMARY --}}
    <div class="row customer-stat-grid mb-4">
        <div class="col-6 col-md-4 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/><line x1="17.5" y1="15" x2="9" y2="15"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">অনুসারিত লেখক</span>
                    <strong>{{ number_format($authors->total()) }} জন</strong>
                </div>
            </article>
        </div>
        <div class="col-6 col-md-4 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="9" y1="22" x2="9" y2="22.01"/><line x1="15" y1="22" x2="15" y2="22.01"/><line x1="8" y1="6" x2="10" y2="6"/><line x1="14" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="10" y2="18"/><line x1="14" y1="18" x2="16" y2="18"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">অনুসারিত প্রকাশনী</span>
                    <strong>{{ number_format($publishers->total()) }} টি</strong>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">বই প্রকাশের নোটিফিকেশন</span>
                    <strong>{{ number_format($notifications->count()) }} টি</strong>
                </div>
            </article>
        </div>
    </div>

    {{-- NAV TABS --}}
    <ul class="nav nav-tabs mb-4" id="followingTabs" role="tablist" style="border-bottom: 2px solid #EBE1CF;">
        <li class="nav-item">
            <a class="nav-link active font-weight-bold text-dark" id="authors-tab" data-toggle="tab" href="#authors-pane" role="tab" style="padding: 10px 20px;">
                <i class="fas fa-feather-alt text-warning mr-1"></i> অনুসারিত লেখকগণ ({{ $authors->total() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold text-dark" id="publishers-tab" data-toggle="tab" href="#publishers-pane" role="tab" style="padding: 10px 20px;">
                <i class="fas fa-building text-success mr-1"></i> অনুসারিত প্রকাশনীসমূহ ({{ $publishers->total() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold text-dark" id="alerts-tab" data-toggle="tab" href="#alerts-pane" role="tab" style="padding: 10px 20px;">
                <i class="fas fa-bell text-primary mr-1"></i> নতুন বই নোটিফিকেশন ({{ $notifications->count() }})
            </a>
        </li>
    </ul>

    <div class="tab-content" id="followingTabsContent">
        {{-- AUTHORS PANE --}}
        <div class="tab-pane fade show active" id="authors-pane" role="tabpanel">
            @if($authors->isNotEmpty())
                <div class="row">
                    @foreach($authors as $author)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                            <div class="card h-100 shadow-sm border-0" style="border-radius: 14px; border: 1px solid #EBE1CF; background: #FFFFFF; overflow: hidden; transition: transform 0.2s ease;">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3 mx-auto" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; border: 2.5px solid #C9A84C; background: #FAF5EA; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(201, 168, 76, 0.2);">
                                        @if ($author->photo_url)
                                            <img src="{{ $author->photo_url }}" alt="{{ $author->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <span style="font-size: 28px; color: #C9A84C; font-weight: 700;">{{ mb_substr($author->name_bn ?: $author->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 16px;">
                                        <a href="{{ route('authors.show', $author->slug) }}" class="text-dark text-decoration-none">
                                            {{ $author->name_bn ?: $author->name }}
                                        </a>
                                    </h5>
                                    @if($author->name_bn && $author->name)
                                        <p class="text-muted small mb-2">{{ $author->name }}</p>
                                    @endif
                                    <div class="badge badge-light border mb-3 px-2 py-1">
                                        <i class="fas fa-book mr-1 text-secondary"></i> {{ $author->products_count }} টি বই
                                    </div>
                                    <div class="d-flex justify-content-center" style="gap: 6px;">
                                        <a href="{{ route('authors.show', $author->slug) }}" class="btn btn-sm btn-outline-dark" style="border-radius: 9999px; font-size: 12px; font-weight: 600;">
                                            বইসমূহ দেখুন
                                        </a>
                                        <form action="{{ route('customer.following-authors.unfollow-author', $author->id) }}" method="POST" onsubmit="return confirm('আপনি কি এই লেখককে আনফলো করতে চান?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 9999px; font-size: 12px;">
                                                আনফলো
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($authors->hasPages())
                    <div class="mt-3">
                        {{ $authors->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            @else
                <div class="card shadow-sm border-0 p-5 text-center" style="border-radius: 16px; background: #FAF5EA; border: 1px dashed #E5D5B8;">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; border-radius: 50%; background: #FFFFFF; border: 1px solid rgba(201,168,76,0.3); color: #C9A84C;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/><line x1="17.5" y1="15" x2="9" y2="15"/></svg>
                    </div>
                    <h4 class="font-weight-bold text-dark">আপনি এখনও কোনো লেখককে অনুসরণ করেননি</h4>
                    <p class="text-muted small mb-3">জনপ্রিয় লেখকদের প্রোফাইলে গিয়ে "+ অনুসরণ করুন" বাটনে ক্লিক করে অনুসরণ করুন।</p>
                    <div>
                        <a href="{{ route('authors.index') }}" class="customer-btn customer-btn--primary px-4 py-2">
                            লেখক তালিকা দেখুন
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- PUBLISHERS PANE --}}
        <div class="tab-pane fade" id="publishers-pane" role="tabpanel">
            @if($publishers->isNotEmpty())
                <div class="row">
                    @foreach($publishers as $publisher)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                            <div class="card h-100 shadow-sm border-0" style="border-radius: 14px; border: 1px solid #EBE1CF; background: #FFFFFF; overflow: hidden; transition: transform 0.2s ease;">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3 mx-auto" style="width: 80px; height: 80px; border-radius: 16px; overflow: hidden; border: 2.5px solid #C9A84C; background: #FAF5EA; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(201, 168, 76, 0.2);">
                                        @if ($publisher->photo_url)
                                            <img src="{{ $publisher->photo_url }}" alt="{{ $publisher->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="9" y1="22" x2="9" y2="22.01"/><line x1="15" y1="22" x2="15" y2="22.01"/><line x1="8" y1="6" x2="10" y2="6"/><line x1="14" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="10" y2="18"/><line x1="14" y1="18" x2="16" y2="18"/></svg>
                                        @endif
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 16px;">
                                        <a href="{{ route('publishers.show', $publisher->id) }}" class="text-dark text-decoration-none">
                                            {{ $publisher->name }}
                                        </a>
                                    </h5>
                                    <div class="badge badge-light border mb-3 px-2 py-1">
                                        <i class="fas fa-book mr-1 text-secondary"></i> {{ $publisher->products_count }} টি বই
                                    </div>
                                    <div class="d-flex justify-content-center" style="gap: 6px;">
                                        <a href="{{ route('publishers.show', $publisher->id) }}" class="btn btn-sm btn-outline-dark" style="border-radius: 9999px; font-size: 12px; font-weight: 600;">
                                            বইসমূহ দেখুন
                                        </a>
                                        <form action="{{ route('customer.following-authors.unfollow-publisher', $publisher->id) }}" method="POST" onsubmit="return confirm('আপনি কি এই প্রকাশনীকে আনফলো করতে চান?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 9999px; font-size: 12px;">
                                                আনফলো
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($publishers->hasPages())
                    <div class="mt-3">
                        {{ $publishers->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            @else
                <div class="card shadow-sm border-0 p-5 text-center" style="border-radius: 16px; background: #FAF5EA; border: 1px dashed #E5D5B8;">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; border-radius: 50%; background: #FFFFFF; border: 1px solid rgba(201,168,76,0.3); color: #C9A84C;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="9" y1="22" x2="9" y2="22.01"/><line x1="15" y1="22" x2="15" y2="22.01"/><line x1="8" y1="6" x2="10" y2="6"/><line x1="14" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="10" y2="18"/><line x1="14" y1="18" x2="16" y2="18"/></svg>
                    </div>
                    <h4 class="font-weight-bold text-dark">আপনি এখনও কোনো প্রকাশনীকে অনুসরণ করেননি</h4>
                    <p class="text-muted small mb-3">পছন্দের প্রকাশনীর পেজে গিয়ে "+ অনুসরণ করুন" বাটনে ক্লিক করে অনুসরণ করুন।</p>
                    <div>
                        <a href="{{ route('publishers.index') }}" class="customer-btn customer-btn--primary px-4 py-2">
                            প্রকাশনী তালিকা দেখুন
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- ALERTS PANE --}}
        <div class="tab-pane fade" id="alerts-pane" role="tabpanel">
            @if($notifications->isNotEmpty())
                <div class="list-group shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
                    @foreach($notifications as $notif)
                        @php
                            $data = $notif->data;
                            $productUrl = $data['url'] ?? (isset($data['product_slug']) ? route('products.show', $data['product_slug']) : '#');
                        @endphp
                        <div class="list-group-item list-group-item-action d-flex align-items-center p-3 border-bottom {{ $notif->unread() ? 'bg-light' : 'bg-white' }}">
                            <div class="mr-3" style="width: 50px; height: 68px; flex-shrink: 0; border-radius: 6px; overflow: hidden; border: 1px solid #EBE1CF;">
                                <img src="{{ $data['product_image'] ?? asset('images/book-placeholder.png') }}" alt="{{ $data['product_name'] ?? 'Book' }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="font-weight-bold mb-0 text-dark">
                                        <a href="{{ $productUrl }}" class="text-dark text-decoration-none">
                                            {{ $data['title'] ?? 'নতুন বই প্রকাশিত হয়েছে' }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="text-muted small mb-1">{{ $data['message'] ?? '' }}</p>
                                <div class="d-flex align-items-center gap-2">
                                    @if(isset($data['price']) && $data['price'] > 0)
                                        <span class="badge badge-warning text-dark font-weight-bold" style="background: #C9A84C;">৳{{ number_format((float) $data['price']) }}</span>
                                    @endif
                                    <a href="{{ $productUrl }}" class="customer-btn customer-btn--primary px-3 py-1 ml-2" style="font-size: 12px;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg> বইটি দেখুন
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card shadow-sm border-0 p-5 text-center" style="border-radius: 16px; background: #FAF5EA; border: 1px dashed #E5D5B8;">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; border-radius: 50%; background: #FFFFFF; border: 1px solid rgba(201,168,76,0.3); color: #C9A84C;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </div>
                    <h4 class="font-weight-bold text-dark">এখনও কোনো বই প্রকাশের নোটিফিকেশন নেই</h4>
                    <p class="text-muted small mb-0">আপনার অনুসারিত লেখক বা প্রকাশনীর নতুন বই প্রকাশিত হলে তাৎক্ষণিক এখানে নোটিফিকেশন দেখতে পাবেন।</p>
                </div>
            @endif
        </div>
    </div>
@stop

