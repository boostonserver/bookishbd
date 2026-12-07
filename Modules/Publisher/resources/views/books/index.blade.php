@extends('adminlte::page')

@section('title', 'আমার প্রকাশনীর বইসমূহ')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-book-open text-primary mr-2"></i>আমার প্রকাশনীর বইসমূহ (Publisher Books)
            </h1>
            <p class="text-muted small mb-0">আপনার প্রকাশনী থেকে প্রকাশিত সকল বইয়ের তালিকা, মূল্য, বিক্রয় এবং স্টক পর্যালোচনা।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.create', ['category' => 'book_request']) }}" class="btn btn-success btn-sm shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> নতুন বইয়ের জন্য রিকোয়েস্ট
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- FILTERS CARD --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('publisher.books.index') }}" method="GET" class="row g-2 align-items-center">
                {{-- Search --}}
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="বইয়ের নাম বা SKU দিয়ে খুঁজুন..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Category Filter --}}
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <select name="category_id" class="form-control" onchange="this.form.submit()">
                        <option value="">সকল ক্যাটাগরি</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Stock Filter --}}
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <select name="stock_status" class="form-control" onchange="this.form.submit()">
                        <option value="">সকল স্টক অবস্থা</option>
                        <option value="in_stock" @selected(request('stock_status') === 'in_stock')>স্টকে আছে</option>
                        <option value="low_stock" @selected(request('stock_status') === 'low_stock')>সীমিত স্টক (১০ বা কম)</option>
                        <option value="out_of_stock" @selected(request('stock_status') === 'out_of_stock')>স্টক শেষ (০)</option>
                    </select>
                </div>

                {{-- Sort Filter --}}
                <div class="col-12 col-md-2">
                    <select name="sort" class="form-control" onchange="this.form.submit()">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>সর্বশেষ</option>
                        <option value="best_selling" @selected(request('sort') === 'best_selling')>সর্বাধিক বিক্রিত</option>
                        <option value="stock_low" @selected(request('sort') === 'stock_low')>কম স্টক আগে</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- BOOKS TABLE --}}
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 70px;">কাভার</th>
                        <th>বইয়ের নাম ও বিবরণ</th>
                        <th>লেখক / অনুবাদক</th>
                        <th>মূল্য</th>
                        <th class="text-center">মজুদ স্টক</th>
                        <th class="text-center">মোট বিক্রিত সংখ্যা</th>
                        <th class="text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>
                                <img src="{{ $book->primary_image_url ?? asset('images/book-placeholder.png') }}" 
                                     alt="{{ $book->name }}" 
                                     class="img-thumbnail rounded" 
                                     style="width: 48px; height: 64px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark h6 mb-1">{{ $book->name }}</div>
                                @if($book->name_bn)
                                    <div class="text-muted small mb-1">{{ $book->name_bn }}</div>
                                @endif
                                <div class="small text-muted">
                                    <span class="mr-2"><i class="fas fa-barcode mr-1"></i>SKU: {{ $book->sku ?? '—' }}</span>
                                    @if($book->category)
                                        <span><i class="fas fa-folder mr-1"></i>{{ $book->category->name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($book->authors->isNotEmpty())
                                    <div class="small font-weight-bold text-dark">
                                        {{ $book->authors->pluck('name')->implode(', ') }}
                                    </div>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <strong class="text-dark">৳{{ number_format($book->price ?? $book->regular_price ?? 0) }}</strong>
                            </td>
                            <td class="text-center">
                                @if(($book->stock_quantity ?? 0) > 10)
                                    <span class="badge badge-success px-2 py-1">{{ $book->stock_quantity }} কপি (স্টকে আছে)</span>
                                @elseif(($book->stock_quantity ?? 0) > 0)
                                    <span class="badge badge-warning px-2 py-1">{{ $book->stock_quantity }} কপি (সীমিত)</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">০ কপি (স্টক শেষ)</span>
                                @endif
                            </td>
                            <td class="text-center font-weight-bold text-success h6 mb-0">
                                {{ number_format($book->units_sold_count ?? 0) }} কপি
                            </td>
                            <td class="text-right">
                                <a href="{{ route('publisher.tickets.create', ['category' => 'stock_update', 'subject' => 'স্টক আপডেট রিকোয়েস্ট: ' . $book->name]) }}" 
                                   class="btn btn-xs btn-outline-primary shadow-sm" 
                                   title="স্টক আপডেট টিকেট খুলুন">
                                    <i class="fas fa-boxes mr-1"></i> স্টক আপডেট
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-book-open fa-3x mb-3 d-block text-muted opacity-50"></i>
                                <h5>কোনো বই পাওয়া যায়নি</h5>
                                <p class="small mb-0">আপনার প্রকাশনীর নামে এখনও কোনো বই ক্যাটালগে যুক্ত করা হয়নি।</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($books->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-end py-2">
                {{ $books->links() }}
            </div>
        @endif
    </div>
@stop
