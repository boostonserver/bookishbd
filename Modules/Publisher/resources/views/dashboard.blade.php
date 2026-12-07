@extends('adminlte::page')

@section('title', 'প্রকাশক ড্যাশবোর্ড')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-building text-primary mr-2"></i>{{ $publisher->name }} এর প্রকাশনী ড্যাশবোর্ড
            </h1>
            <p class="text-muted small mb-0">আপনার প্রকাশনীর বই ক্যাটালগ, বিক্রয় পরিসংখ্যান ও সাপোর্ট টিকেট এক নজরে পর্যালোচনা করুন।</p>
        </div>
        <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap: 6px;">
            <a href="{{ route('publisher.books.index') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-book-open mr-1"></i> আমার বইসমূহ
            </a>
            <a href="{{ route('publisher.tickets.create') }}" class="btn btn-success btn-sm shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> নতুন টিকেট
            </a>
            <a href="{{ route('publisher.profile.edit') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-user-cog mr-1"></i> প্রোফাইল সেটিংস
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- STATS ROW --}}
    <div class="row">
        {{-- Total Books --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #007bff !important;">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-book"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">মোট প্রকাশিত বই</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold">{{ number_format($totalBooks) }} <small class="text-muted font-weight-normal">টি বই</small></span>
                    <span class="text-success small"><i class="fas fa-check-circle mr-1"></i>{{ $publishedBooks }} টি সক্রিয়</span>
                </div>
            </div>
        </div>

        {{-- Total Units Sold --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #28a745 !important;">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-bag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">মোট বিক্রিত বই (কপি)</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold text-success">{{ number_format($totalUnitsSold) }} <small class="text-muted font-weight-normal">কপি</small></span>
                    <span class="text-muted small">সম্পূর্ণ বিক্রয় রেকর্ড</span>
                </div>
            </div>
        </div>

        {{-- Total Revenue (৳) --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #C9A84C !important;">
                <span class="info-box-icon elevation-1" style="background: #C9A84C; color: #181512;"><i class="fas fa-coins"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">মোট বিক্রয় মূল্য (৳)</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold" style="color: #A37C2C;">৳{{ number_format($totalRevenue, 0) }}</span>
                    <span class="text-muted small">প্রকাশনীর সর্বমোট আয়</span>
                </div>
            </div>
        </div>

        {{-- Total Stock --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm border-0" style="border-left: 4px solid #17a2b8 !important;">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted text-uppercase small font-weight-bold">বর্তমান মোট মজুদ স্টক</span>
                    <span class="info-box-number h4 mb-0 font-weight-bold text-info">{{ number_format($totalStock) }} <small class="text-muted font-weight-normal">কপি</small></span>
                    @if($lowStockBooks > 0)
                        <span class="text-danger small"><i class="fas fa-exclamation-triangle mr-1"></i>{{ $lowStockBooks }} টিতে স্বল্প স্টক</span>
                    @else
                        <span class="text-success small"><i class="fas fa-check-circle mr-1"></i>পর্যাপ্ত স্টক রয়েছে</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT ROW --}}
    <div class="row">
        {{-- LEFT COLUMN: TOP SELLING & LOW STOCK BOOKS --}}
        <div class="col-lg-7">
            {{-- TOP SELLING BOOKS --}}
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-fire text-danger mr-1"></i> সর্বাধিক বিক্রিত বইসমূহ (Top Selling Books)
                    </h3>
                    <a href="{{ route('publisher.books.index', ['sort' => 'best_selling']) }}" class="btn btn-tool text-primary small">
                        সব দেখুন <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-valign-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 60px;">কাভার</th>
                                <th>বইয়ের নাম</th>
                                <th>মূল্য</th>
                                <th class="text-center">বিক্রিত কপি</th>
                                <th class="text-right">স্টক অবস্থা</th>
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
                                        <div class="text-muted small">
                                            <span class="mr-2"><i class="fas fa-barcode mr-1"></i>SKU: {{ $book->sku ?? '—' }}</span>
                                            @if($book->categories->isNotEmpty())
                                                <span><i class="fas fa-folder mr-1"></i>{{ $book->categories->first()->name }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark">৳{{ number_format($book->price ?? $book->regular_price ?? 0) }}</strong>
                                    </td>
                                    <td class="text-center font-weight-bold text-success">
                                        {{ number_format($book->units_sold ?? 0) }} কপি
                                    </td>
                                    <td class="text-right">
                                        @if(($book->stock_quantity ?? 0) > 10)
                                            <span class="badge badge-success">{{ $book->stock_quantity }} কপি</span>
                                        @elseif(($book->stock_quantity ?? 0) > 0)
                                            <span class="badge badge-warning">{{ $book->stock_quantity }} কপি</span>
                                        @else
                                            <span class="badge badge-danger">০ কপি</span>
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

            {{-- LOW STOCK ALERT BOOKS --}}
            @if($lowStockList->isNotEmpty())
                <div class="card card-outline card-warning shadow-sm mb-4">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold text-danger">
                            <i class="fas fa-exclamation-triangle text-danger mr-1"></i> স্বল্প স্টক সতর্কবার্তা (Low Stock Alert)
                        </h3>
                        <a href="{{ route('publisher.books.index', ['stock_status' => 'low_stock']) }}" class="btn btn-tool text-warning small">
                            সব দেখুন <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped table-valign-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 50px;">কাভার</th>
                                    <th>বইয়ের নাম</th>
                                    <th class="text-center">মজুদ স্টক</th>
                                    <th class="text-right">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockList as $lBook)
                                    <tr>
                                        <td>
                                            <img src="{{ $lBook->primary_image_url ?? asset('images/book-placeholder.png') }}" 
                                                 alt="{{ $lBook->name }}" 
                                                 class="img-thumbnail rounded" 
                                                 style="width: 40px; height: 52px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <strong class="text-dark">{{ $lBook->name }}</strong>
                                            <div class="text-muted small">SKU: {{ $lBook->sku ?? '—' }}</div>
                                        </td>
                                        <td class="text-center">
                                            @if(($lBook->stock_quantity ?? 0) <= 0)
                                                <span class="badge badge-danger">স্টক শেষ (০)</span>
                                            @else
                                                <span class="badge badge-warning">মাত্র {{ $lBook->stock_quantity }} কপি বাকি</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('publisher.tickets.create', ['category' => 'stock_update', 'subject' => 'স্টক আপডেট রিকোয়েস্ট: ' . $lBook->name]) }}" 
                                               class="btn btn-xs btn-outline-primary shadow-sm">
                                                <i class="fas fa-plus mr-1"></i> স্টক আপডেট টিকেট
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: RECENT SUPPORT TICKETS & PUBLISHER CARD --}}
        <div class="col-lg-5">
            {{-- RECENT TICKETS CARD --}}
            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-headset text-info mr-1"></i> সাম্প্রতিক সাপোর্ট টিকেটসমূহ
                    </h3>
                    <a href="{{ route('publisher.tickets.index') }}" class="btn btn-tool text-info small">
                        সব দেখুন <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <ul class="products-list product-list-in-card pl-3 pr-3">
                        @forelse($recentTickets as $ticket)
                            <li class="item py-3">
                                <div class="product-info ml-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <a href="{{ route('publisher.tickets.show', $ticket) }}" class="font-weight-bold text-dark text-truncate" style="max-width: 65%;">
                                            #{{ $ticket->ticket_number }} - {{ $ticket->subject }}
                                        </a>
                                        <span class="badge {{ $ticket->status->badgeClass() }} px-2 py-1">
                                            {{ $ticket->status->label() }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center text-muted small">
                                        <span>
                                            <i class="fas fa-tag mr-1 text-secondary"></i>{{ $ticket->category->label() }}
                                        </span>
                                        <span>
                                            <i class="fas fa-clock mr-1 text-secondary"></i>{{ $ticket->updated_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="item py-4 text-center text-muted">
                                <i class="fas fa-comments fa-2x mb-2 d-block text-muted opacity-50"></i>
                                কোনো সক্রিয় টিকেট নেই
                                <div class="mt-2">
                                    <a href="{{ route('publisher.tickets.create') }}" class="btn btn-xs btn-primary">
                                        <i class="fas fa-plus mr-1"></i> নতুন টিকেট খুলুন
                                    </a>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- PUBLISHER PROFILE CARD --}}
            <div class="card shadow-sm border-0" style="background-color: #181512 !important; color: #FAF5EA !important; border-radius: 10px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.3) !important;">
                <div class="card-body text-center p-4" style="background-color: #181512 !important; color: #FAF5EA !important;">
                    <img src="{{ $publisher->photo_url }}" 
                         alt="{{ $publisher->name }}" 
                         class="img-circle elevation-2 mb-3" 
                         style="width: 80px; height: 80px; object-fit: cover; border: 2.5px solid #C9A84C;">
                    <h4 class="font-weight-bold mb-1" style="color: #FFFFFF !important;">{{ $publisher->name }}</h4>
                    @if($publisher->is_verified)
                        <span class="badge badge-success mb-3 px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Verified Publisher</span>
                    @else
                        <div class="badge px-3 py-1 mb-3" style="background: #C9A84C; color: #181512; font-weight: 700;">
                            <i class="fas fa-building mr-1"></i>অফিসিয়াল প্রকাশনী
                        </div>
                    @endif
                    @if($publisher->address)
                        <p class="small mb-2" style="color: #D1D5DB !important;">
                            <i class="fas fa-map-marker-alt mr-1 text-warning"></i>{{ $publisher->address }}
                        </p>
                    @endif
                    <div class="d-flex justify-content-center mt-3" style="gap: 8px;">
                        <a href="{{ route('publisher.profile.edit') }}" class="btn btn-sm btn-warning font-weight-bold" style="background: #C9A84C; border-color: #C9A84C; color: #181512;">
                            <i class="fas fa-edit mr-1"></i> প্রোফাইল এডিট
                        </a>
                        @if($publisher->website)
                            <a href="{{ $publisher->website }}" target="_blank" class="btn btn-sm btn-outline-light">
                                <i class="fas fa-globe mr-1"></i> ওয়েবসাইট
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
