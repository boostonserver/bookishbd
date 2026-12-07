@extends('adminlte::page')

@section('title', 'আমার বইসমূহ')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-book-open text-primary mr-2"></i>আমার বইসমূহ (My Books)
            </h1>
            <p class="text-muted small mb-0">আপনার রচিত ও অনূদিত সকল বইয়ের তালিকা এবং প্রকাশনী ভিত্তিক তথ্যাদি।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('author.dashboard') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> ড্যাশবোর্ড
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- FILTERS CARD --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('author.books.index') }}" method="GET" class="row g-2 align-items-center">
                {{-- Search --}}
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="বইয়ের নাম বা SKU দিয়ে খুঁজুন..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Role Filter --}}
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <select name="role" class="form-control" onchange="this.form.submit()">
                        <option value="all" @selected(request('role', 'all') === 'all')>সব বই (All Roles)</option>
                        <option value="authored" @selected(request('role') === 'authored')>রচিত বই (Authored)</option>
                        <option value="translated" @selected(request('role') === 'translated')>অনূদিত বই (Translated)</option>
                    </select>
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

                {{-- Sort Filter --}}
                <div class="col-12 col-md-2">
                    <select name="sort" class="form-control" onchange="this.form.submit()">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>সর্বশেষ</option>
                        <option value="best_selling" @selected(request('sort') === 'best_selling')>জনপ্রিয় বিক্রয়</option>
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
                        <th>ভূমিকা</th>
                        <th>প্রকাশনী</th>
                        <th class="text-center">স্টক অবস্থা</th>
                        <th class="text-center">মোট বিক্রিত সংখ্যা</th>
                        <th class="text-right">স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        @php
                            $isAuthored = in_array($book->id, $authoredProductIds);
                            $isTranslated = in_array($book->id, $translatedProductIds);
                        @endphp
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
                                @if($isAuthored)
                                    <span class="badge badge-primary px-2 py-1"><i class="fas fa-pen-nib mr-1"></i>লেখক</span>
                                @endif
                                @if($isTranslated)
                                    <span class="badge badge-info px-2 py-1"><i class="fas fa-language mr-1"></i>অনুবাদক</span>
                                @endif
                            </td>
                            <td>
                                @if($book->publisher)
                                    <span class="badge badge-light border text-dark">
                                        <i class="fas fa-building text-muted mr-1"></i>{{ $book->publisher->name }}
                                    </span>
                                @else
                                    <span class="text-muted small">নির্ধারিত নেই</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(($book->stock_quantity ?? 0) > 10)
                                    <span class="badge badge-success px-2 py-1">স্টকে আছে</span>
                                @elseif(($book->stock_quantity ?? 0) > 0)
                                    <span class="badge badge-warning px-2 py-1">সীমিত স্টক</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">স্টক শেষ</span>
                                @endif
                            </td>
                            <td class="text-center font-weight-bold text-success h6 mb-0">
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
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-book-open fa-3x mb-3 d-block text-muted opacity-50"></i>
                                <h5>কোনো বই পাওয়া যায়নি</h5>
                                <p class="small mb-0">আপনার নামের সাথে এখনও কোনো বই যুক্ত করা হয়নি অথবা ফিল্টারে মেলেনি।</p>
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
