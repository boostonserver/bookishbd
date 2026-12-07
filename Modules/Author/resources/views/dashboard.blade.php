@extends('adminlte::page')

@section('title', 'লেখক ড্যাশবোর্ড')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-pen-nib text-primary mr-2"></i>{{ $author->name }} এর লেখক ড্যাশবোর্ড
            </h1>
            <p class="text-muted small mb-0">আপনার প্রকাশিত বইসমূহ, বিক্রিত কপির সংখ্যা ও পাঠকদের প্রতিক্রিয়া দেখুন।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('author.books.index') }}" class="btn btn-primary btn-sm shadow-sm mr-1">
                <i class="fas fa-book-open mr-1"></i> আমার বইসমূহ
            </a>
            <a href="{{ route('author.profile.edit') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-user-edit mr-1"></i> প্রোফাইল এডিট
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- STATS ROW --}}
    <div class="row">
        {{-- Total Books --}}
        <div class="col-12 col-sm-4">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #007bff !important;">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-book"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">মোট প্রকাশিত বই</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold">{{ number_format($totalBooks) }} <small class="text-muted font-weight-normal">টি বই</small></span>
                    <span class="text-success small"><i class="fas fa-check-circle mr-1"></i>ক্যাটালগে সক্রিয়</span>
                </div>
            </div>
        </div>

        {{-- Total Copies Sold (Only Units / Count - NO MONEY / REVENUE!) --}}
        <div class="col-12 col-sm-4">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #28a745 !important;">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-bag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">মোট বই বিক্রি (কপি সংখ্যা)</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold text-success">{{ number_format($totalUnitsSold) }} <small class="text-muted font-weight-normal">কপি</small></span>
                    <span class="text-muted small">সকল প্রকাশনী মিলিয়ে মোট বিক্রয়</span>
                </div>
            </div>
        </div>

        {{-- Total Followers --}}
        <div class="col-12 col-sm-4">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #17a2b8 !important;">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">অনুরাগী পাঠক (Followers)</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold text-info">{{ number_format($totalFollowers) }} <small class="text-muted font-weight-normal">জন</small></span>
                    <span class="text-muted small">আপনাকে ফলো করছেন</span>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT ROW --}}
    <div class="row">
        {{-- LEFT COLUMN: TOP SELLING BOOKS --}}
        <div class="col-lg-7">
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-fire text-danger mr-1"></i> সর্বাধিক বিক্রিত বইসমূহ (Top Selling Books)
                    </h3>
                    <a href="{{ route('author.books.index', ['sort' => 'best_selling']) }}" class="btn btn-tool text-primary small">
                        সব দেখুন <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-valign-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 60px;">কাভার</th>
                                <th>বইয়ের নাম</th>
                                <th>প্রকাশনী</th>
                                <th class="text-center">বিক্রিত কপি</th>
                                <th class="text-right">স্ট্যাটাস</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSellingBooks as $book)
                                <tr>
                                    <td>
                                        <img src="{{ $book->primary_image_url ?? asset('images/book-placeholder.png') }}" 
                                             alt="{{ $book->name }}" 
                                             class="img-thumbnail rounded" 
                                             style="width: 44px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $book->name }}</div>
                                        @if($book->name_bn)
                                            <div class="text-muted small">{{ $book->name_bn }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($book->publisher)
                                            <span class="badge badge-light border text-dark">
                                                <i class="fas fa-building text-muted mr-1"></i>{{ $book->publisher->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center font-weight-bold text-success">
                                        {{ number_format($book->units_sold_count ?? 0) }} কপি
                                    </td>
                                    <td class="text-right">
                                        @if($book->is_active)
                                            <span class="badge badge-success">সক্রিয়</span>
                                        @else
                                            <span class="badge badge-secondary">নিষ্ক্রিয়</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-book-open fa-2x mb-2 d-block text-muted opacity-50"></i>
                                        এখনও কোনো বিক্রয় রেকর্ড পাওয়া যায়নি
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: REVIEWS & AUTHOR INFO --}}
        <div class="col-lg-5">
            {{-- RECENT REVIEWS CARD --}}
            <div class="card card-outline card-warning shadow-sm mb-4">
                <div class="card-header border-0">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-star text-warning mr-1"></i> পাঠকদের সাম্প্রতিক রিভিউ ও মতামত
                    </h3>
                </div>
                <div class="card-body p-0">
                    <ul class="products-list product-list-in-card pl-3 pr-3">
                        @forelse($recentReviews as $review)
                            <li class="item py-3">
                                <div class="product-info ml-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="text-dark">{{ $review->customer->name ?? 'সম্মানিত পাঠক' }}</strong>
                                        <div class="text-warning small">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= ($review->rating ?? 5) ? '' : '-o' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-book mr-1 text-primary"></i>{{ $review->product->name ?? 'বই' }}
                                    </div>
                                    <p class="text-muted mb-0 small" style="line-height: 1.4;">
                                        {{ Str::limit($review->comment ?? $review->review ?? '', 120) }}
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="item py-4 text-center text-muted">
                                <i class="fas fa-comment-dots fa-2x mb-2 d-block text-muted opacity-50"></i>
                                এখনও কোনো রিভিউ পাওয়া যায়নি
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- AUTHOR PROFILE CARD --}}
            <div class="card shadow-sm border-0" style="background-color: #181512 !important; color: #FAF5EA !important; border-radius: 10px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.3) !important;">
                <div class="card-body text-center p-4" style="background-color: #181512 !important; color: #FAF5EA !important;">
                    <img src="{{ $author->photo_url }}" 
                         alt="{{ $author->name }}" 
                         class="img-circle elevation-2 mb-3" 
                         style="width: 80px; height: 80px; object-fit: cover; border: 2.5px solid #C9A84C;">
                    <h4 class="font-weight-bold mb-1" style="color: #FFFFFF !important;">{{ $author->name }}</h4>
                    @if($author->name_bn)
                        <div style="color: #C9A84C !important; font-weight: 600;" class="small mb-2">{{ $author->name_bn }}</div>
                    @endif
                    @if($author->is_verified)
                        <span class="badge badge-success mb-3 px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Verified Author</span>
                    @endif
                    @if($author->bio_bn || $author->bio)
                        <p class="small mb-3" style="line-height: 1.5; color: #D1D5DB !important;">
                            {{ Str::limit($author->bio_bn ?: $author->bio, 140) }}
                        </p>
                    @endif
                    <div class="d-flex justify-content-center" style="gap: 8px;">
                        <a href="{{ route('author.profile.edit') }}" class="btn btn-sm btn-warning font-weight-bold" style="background: #C9A84C; border-color: #C9A84C; color: #181512;">
                            <i class="fas fa-edit mr-1"></i> প্রোফাইল এডিট
                        </a>
                        @if($author->website)
                            <a href="{{ $author->website }}" target="_blank" class="btn btn-sm btn-outline-light">
                                <i class="fas fa-globe mr-1"></i> অফিসিয়াল ওয়েবসাইট
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
