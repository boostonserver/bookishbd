@extends('adminlte::page')

@section('title', 'Books & Products (বই ও পণ্য তালিকা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-book mr-2 text-primary"></i>Books & Products (সকল বই ও পণ্য)</h1>
            <small class="text-muted">বইয়ের ক্যাটালগ, মূল্য, স্টক, প্রকাশনা স্ট্যাটাস ও মিডিয়া ব্যবস্থাপনা করুন।</small>
        </div>
        @can('product.create')
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary font-weight-bold">
                <i class="fas fa-plus mr-1"></i> Add New Book (নতুন বই যোগ করুন)
            </a>
        @endcan
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->has('product'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errors->first('product') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Executive Product Metric Cards (পণ্য ও স্টক পরিসংখ্যান) --}}
    <div class="row mb-4">
        {{-- Card 1: Total Products --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(empty($filters['status']) && empty($filters['stock'])) active-metric-blue @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">মোট বই ও পণ্য (Total)</span>
                            <h3 class="font-weight-bold my-1 text-dark">{{ number_format($metrics['total'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-layer-group text-primary mr-1"></i>ক্যাটালগের সকল বই</span>
                        </div>
                        <div class="metric-icon-circle bg-primary-soft">
                            <i class="fas fa-boxes fa-lg text-primary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 2: Active Products --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.products.index', ['status' => 'active']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['status'] ?? null) === 'active') active-metric-green @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">সক্রিয় বই (Active)</span>
                            <h3 class="font-weight-bold my-1 text-success">{{ number_format($metrics['active'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-check-circle text-success mr-1"></i>লাইভ স্টোরে বিক্রয়যোগ্য</span>
                        </div>
                        <div class="metric-icon-circle bg-success-soft">
                            <i class="fas fa-check-double fa-lg text-success"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 3: In Stock --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.products.index', ['stock' => 'in_stock']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['stock'] ?? null) === 'in_stock') active-metric-info @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">মজুদ আছে (In Stock)</span>
                            <h3 class="font-weight-bold my-1 text-info">{{ number_format($metrics['in_stock'] ?? 0) }}</h3>
                            <div class="small">
                                @if(($metrics['low_stock'] ?? 0) > 0)
                                    <span class="badge badge-warning text-dark font-weight-bold px-2 py-0" title="কম স্টক সতর্কতা" style="font-size: 11px;">
                                        ⚠️ {{ $metrics['low_stock'] }}টি স্বল্প স্টক
                                    </span>
                                @else
                                    <span class="text-muted"><i class="fas fa-check text-info mr-1"></i>পর্যাপ্ত মজুত আছে</span>
                                @endif
                            </div>
                        </div>
                        <div class="metric-icon-circle bg-info-soft">
                            <i class="fas fa-cubes fa-lg text-info"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 4: Out of Stock --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.products.index', ['stock' => 'out_of_stock']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['stock'] ?? null) === 'out_of_stock') active-metric-danger @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">স্টক শেষ (Out of Stock)</span>
                            <h3 class="font-weight-bold my-1 text-danger">{{ number_format($metrics['out_of_stock'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-exclamation-triangle text-danger mr-1"></i>রিস্টক বা মুদ্রণ প্রয়োজন</span>
                        </div>
                        <div class="metric-icon-circle bg-danger-soft">
                            <i class="fas fa-times-circle fa-lg text-danger"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- WordPress-Style Status Tabs with Live Counts --}}
    <ul class="subsubsub wp-status-tabs mb-3">
        <li class="all"><a href="{{ route('admin.products.index') }}" @class(['current' => empty($filters['status']) && empty($filters['stock']) && empty($filters['featured']) && empty($filters['pre_order'])])>All (সকল বই) <span class="count">({{ number_format($metrics['total'] ?? 0) }})</span></a> |</li>
        <li class="featured"><a href="{{ route('admin.products.index', ['featured' => '1']) }}" @class(['current' => ($filters['featured'] ?? null) === '1'])><i class="fas fa-star text-warning mr-1"></i>Featured (ফিচার্ড বই) <span class="count">({{ number_format($metrics['featured'] ?? 0) }})</span></a> |</li>
        <li class="preorder"><a href="{{ route('admin.products.index', ['pre_order' => 'active']) }}" @class(['current' => ($filters['pre_order'] ?? null) === 'active'])><i class="fas fa-bolt text-warning mr-1"></i>Pre-Order (প্রি-অর্ডার) <span class="count">({{ number_format($metrics['preorder'] ?? 0) }})</span></a> |</li>
        <li class="active"><a href="{{ route('admin.products.index', ['status' => 'active']) }}" @class(['current' => ($filters['status'] ?? null) === 'active'])>Active (সক্রিয়) <span class="count">({{ number_format($metrics['active'] ?? 0) }})</span></a> |</li>
        <li class="draft"><a href="{{ route('admin.products.index', ['status' => 'draft']) }}" @class(['current' => ($filters['status'] ?? null) === 'draft'])>Drafts (খসড়া) <span class="count">({{ number_format($metrics['draft'] ?? 0) }})</span></a> |</li>
        <li class="inactive"><a href="{{ route('admin.products.index', ['status' => 'inactive']) }}" @class(['current' => ($filters['status'] ?? null) === 'inactive'])>Inactive (নিষ্ক্রিয়) <span class="count">({{ number_format($metrics['inactive'] ?? 0) }})</span></a> |</li>
        <li class="archived"><a href="{{ route('admin.products.index', ['status' => 'archived']) }}" @class(['current' => ($filters['status'] ?? null) === 'archived'])>Archived (আর্কাইভ) <span class="count">({{ number_format($metrics['archived'] ?? 0) }})</span></a></li>
    </ul>

    <div class="card card-outline card-primary">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.products.index') }}">
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2">
                        <label class="sr-only" for="search">Search</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                                class="form-control" placeholder="Exact SKU/slug or name prefix">
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-3 mb-2">
                        <select name="status" class="form-control" aria-label="Status">
                            <option value="">All Statuses (সকল অবস্থা)</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(($filters['status'] ?? null) === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-3 mb-2">
                        <select name="type" class="form-control" aria-label="Product type">
                            <option value="">All Types (সকল ধরন)</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 mb-2">
                        <select name="category_id" class="form-control" aria-label="Category">
                            <option value="">All Categories (সকল ক্যাটাগরি)</option>
                            @foreach ($categoryOptions as $category)
                                <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-1 col-md-4 mb-2">
                        <select name="stock" class="form-control" aria-label="Stock">
                            <option value="">Stock (স্টক)</option>
                            <option value="in_stock" @selected(($filters['stock'] ?? null) === 'in_stock')>In stock (মজুদ আছে)</option>
                            <option value="low_stock" @selected(($filters['stock'] ?? null) === 'low_stock')>Low (স্বল্প মজুদ)</option>
                            <option value="out_of_stock" @selected(($filters['stock'] ?? null) === 'out_of_stock')>Out (স্টক শেষ)</option>
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 mb-2 d-flex">
                        <button type="submit" class="btn btn-primary flex-grow-1 mr-1 font-weight-bold">
                            <i class="fas fa-filter mr-1"></i> Filter (ফিল্টার)
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-default" title="Reset filters">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <select name="sort" class="form-control form-control-sm" aria-label="Sort">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Recently updated (সর্বশেষ আপডেট)</option>
                            <option value="oldest" @selected(($filters['sort'] ?? null) === 'oldest')>Oldest first (পুরাতন আগে)</option>
                            <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')>Name A–Z (নাম ক–হ)</option>
                            <option value="name_desc" @selected(($filters['sort'] ?? null) === 'name_desc')>Name Z–A (নাম হ–ক)</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>Lowest price (কম মূল্য আগে)</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>Highest price (বেশি মূল্য আগে)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="per_page" class="form-control form-control-sm" aria-label="Page size">
                            @foreach ([20, 50, 100] as $size)
                                <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} per page (প্রতি পেজে)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <form id="productBulkForm" method="POST" action="{{ route('admin.products.bulk-action') }}">
            @csrf
            <input type="hidden" name="captcha_answer" id="productCaptchaAnswer">
            <input type="hidden" name="captcha_expected" id="productCaptchaExpected">
            
            {{-- Bulk Actions Toolbar --}}
            <div class="px-3 pt-3">
                <div class="bulk-actions-toolbar d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <select name="action" id="productBulkActionSelect" class="bulk-actions-select form-control d-inline-block w-auto">
                            <option value="">— বাল্ক অ্যাকশন নির্বাচন করুন (Bulk Actions) —</option>
                            <option value="feature">⭐ ফিচার্ড করুন (Mark as Featured)</option>
                            <option value="unfeature">☆ আনফিচার্ড করুন (Remove from Featured)</option>
                            <option value="active">সক্রিয় করুন (Mark as Active)</option>
                            <option value="draft">খসড়া করুন (Mark as Draft)</option>
                            <option value="inactive">নিষ্ক্রিয় করুন (Mark as Inactive)</option>
                            <option value="archived">আর্কাইভ করুন (Mark as Archived)</option>
                            <option value="delete">ডিলিট করুন (Delete)</option>
                        </select>
                        <button type="button" id="productBulkApplyBtn" class="btn btn-outline-primary btn-sm font-weight-bold" disabled>
                            <i class="fas fa-bolt mr-1"></i> প্রয়োগ করুন (Apply)
                        </button>
                        <span id="productBulkCounter" class="badge badge-info ml-2" style="display: none; font-size: 12px; padding: 6px 10px;">
                            0 টি বই নির্বাচিত
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> একাধিক বই সিলেক্ট করে একসাথে স্ট্যাটাস পরিবর্তন বা মুছুন
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0" id="productsTable">
                        <thead>
                            <tr>
                                <th style="width: 42px" class="text-center">
                                    <input type="checkbox" id="productSelectAll" class="bulk-custom-checkbox" title="Select All (সবগুলো নির্বাচন করুন)">
                                </th>
                                <th style="width: 72px">Image (ছবি)</th>
                                <th>Book / Product (বই ও পণ্যের নাম)</th>
                                <th>SKU (কোড)</th>
                                <th class="text-center">Categories (ক্যাটাগরি)</th>
                                <th>Price (মূল্য)</th>
                                <th class="text-center">Stock (স্টক)</th>
                                <th class="text-center">Status (অবস্থা)</th>
                                <th class="text-right" style="width: 110px">Actions (পদক্ষেপ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr id="product-row-{{ $product->id }}">
                                    <td class="text-center">
                                        <input type="checkbox" name="ids[]" value="{{ $product->id }}" class="bulk-custom-checkbox product-row-cb">
                                    </td>
                                    <td>
                                        @if ($product->primaryImage)
                                            <img src="{{ $product->primaryImage->url }}"
                                                alt="{{ $product->primaryImage->alt_text ?: $product->name }}"
                                                class="img-thumbnail" style="width: 52px; height: 52px; object-fit: cover;">
                                        @else
                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                                style="width: 52px; height: 52px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-start">
                                            @can('product.update')
                                                <button type="button"
                                                        class="btn btn-link p-0 mr-2 mt-1 js-toggle-featured-btn"
                                                        data-url="{{ route('admin.products.toggle-featured', $product) }}"
                                                        data-id="{{ $product->id }}"
                                                        data-name="{{ $product->name }}"
                                                        title="{{ $product->is_featured ? 'ফিচার্ড বই (আনফিচার্ড করতে ক্লিক করুন)' : 'ফিচার্ড করতে ক্লিক করুন' }}"
                                                        style="font-size: 1.15rem; line-height: 1; text-decoration: none;">
                                                    <i class="{{ $product->is_featured ? 'fas fa-star text-warning' : 'far fa-star text-muted' }} js-star-icon"></i>
                                                </button>
                                            @endcan
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <span class="badge badge-warning ml-1 js-featured-badge {{ $product->is_featured ? '' : 'd-none' }}">Featured</span>
                                                @if($product->is_pre_order)
                                                    <span class="badge badge-dark ml-1"><i class="fas fa-bolt text-warning mr-1"></i>Pre-Order</span>
                                                @endif
                                                <div class="small text-muted">
                                                    {{ $product->type->label() }} · {{ $product->slug }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $product->sku }}</code></td>
                                    <td class="text-center">{{ $product->categories_count }}</td>
                                    <td>
                                        <strong>{{ $product->currency }}
                                            {{ number_format((float) $product->price, 0) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        @if (!$product->track_inventory)
                                            <span class="badge badge-info">Not tracked</span>
                                        @elseif ($product->stock_quantity > 0)
                                            <span
                                                class="badge badge-success">{{ number_format($product->stock_quantity) }}</span>
                                        @elseif ($product->allow_backorder)
                                            <span class="badge badge-warning">Backorder</span>
                                        @else
                                            <span class="badge badge-danger">Out</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $statusClass = match ($product->status->value) {
                                                'active' => 'success',
                                                'draft' => 'warning',
                                                'inactive' => 'secondary',
                                                'archived' => 'dark',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }}">
                                            {{ $product->status->label() }}
                                        </span>
                                    </td>
                                    <td class="text-right text-nowrap">
                                        @can('product.update')
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-info"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan

                                        @can('product.delete')
                                            <button type="button" class="btn btn-sm btn-danger single-delete-btn" data-id="{{ $product->id }}" data-name="{{ $product->name }}" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                        No products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

        <div class="card-footer clearfix">
            <div class="float-left text-muted pt-2">
                Showing {{ $products->count() }} product(s) on this page.
            </div>
            <div class="float-right">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    {{-- Universal Security Captcha Confirmation Modal --}}
    <div class="modal fade" id="bulkConfirmModal" tabindex="-1" role="dialog" aria-labelledby="bulkConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header security-modal-header d-flex align-items-center justify-content-between">
                    <h5 class="modal-title font-weight-bold" id="bulkConfirmModalLabel">
                        <i class="fas fa-shield-alt text-warning mr-2"></i> নিরাপত্তা যাচাই ও অ্যাকশন নিশ্চিতকরণ
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body security-modal-body text-center">
                    <div class="alert alert-warning border-0 mb-3 text-left" style="background: #fff8e5; color: #8a5300; border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        আপনি <strong id="modalSelectedCount">0</strong> টি নির্বাচিত বই/পণ্যের উপর <strong id="modalActionName">অ্যাকশন</strong> প্রয়োগ করতে যাচ্ছেন।
                    </div>

                    <p class="text-muted mb-2 font-weight-bold">
                        অনিচ্ছাকৃত ভুল এড়াতে নিচের গাণিতিক ক্যাপচাটি সমাধান করুন:
                    </p>

                    <div class="my-3">
                        <div class="security-captcha-badge shadow-sm" id="captchaChallengeBadge">
                            ৭ + ৫ = ?
                        </div>
                    </div>

                    <div class="form-group mb-2 mx-auto" style="max-width: 200px;">
                        <input type="number" id="captchaInput" class="form-control security-captcha-input" placeholder="উত্তর লিখুন..." autocomplete="off">
                        <div id="captchaFeedback" class="small mt-1 text-muted">সঠিক ফলাফল টাইপ করুন</div>
                    </div>
                </div>
                <div class="modal-footer bg-light justify-content-between">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> বাতিল করুন (Cancel)
                    </button>
                    <button type="button" id="modalConfirmBtn" class="btn btn-primary font-weight-bold" disabled>
                        <i class="fas fa-check-circle mr-1"></i> নিশ্চিত করুন ও কার্যকর করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('productSelectAll');
        const rowCheckboxes = document.querySelectorAll('.product-row-cb');
        const bulkSelect = document.getElementById('productBulkActionSelect');
        const applyBtn = document.getElementById('productBulkApplyBtn');
        const counterBadge = document.getElementById('productBulkCounter');
        const bulkForm = document.getElementById('productBulkForm');

        const modal = $('#bulkConfirmModal');
        const modalCount = document.getElementById('modalSelectedCount');
        const modalAction = document.getElementById('modalActionName');
        const captchaBadge = document.getElementById('captchaChallengeBadge');
        const captchaInput = document.getElementById('captchaInput');
        const captchaFeedback = document.getElementById('captchaFeedback');
        const modalConfirmBtn = document.getElementById('modalConfirmBtn');

        let captchaAnswer = 0;

        function updateBulkState() {
            const checkedBoxes = document.querySelectorAll('.product-row-cb:checked');
            const count = checkedBoxes.length;

            if (count > 0) {
                counterBadge.style.display = 'inline-block';
                counterBadge.textContent = `${count} টি বই নির্বাচিত`;
                if (bulkSelect.value !== '') {
                    applyBtn.removeAttribute('disabled');
                } else {
                    applyBtn.setAttribute('disabled', 'disabled');
                }
            } else {
                counterBadge.style.display = 'none';
                applyBtn.setAttribute('disabled', 'disabled');
            }

            // Row highlight
            rowCheckboxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (cb.checked) {
                    tr.classList.add('row-selected');
                } else {
                    tr.classList.remove('row-selected');
                }
            });

            if (selectAll) {
                selectAll.checked = (count === rowCheckboxes.length && count > 0);
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                updateBulkState();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkState);
        });

        if (bulkSelect) {
            bulkSelect.addEventListener('change', updateBulkState);
        }

        // Generate Math Captcha
        function generateCaptcha() {
            const num1 = Math.floor(Math.random() * 9) + 2;
            const num2 = Math.floor(Math.random() * 8) + 1;
            captchaAnswer = num1 + num2;
            captchaBadge.textContent = `${num1} + ${num2} = ?`;
            captchaInput.value = '';
            captchaInput.classList.remove('is-valid', 'is-invalid');
            captchaFeedback.textContent = 'সঠিক ফলাফল টাইপ করুন';
            captchaFeedback.className = 'small mt-1 text-muted';
            modalConfirmBtn.setAttribute('disabled', 'disabled');

            const hiddenExpected = document.getElementById('productCaptchaExpected');
            const hiddenAnswer = document.getElementById('productCaptchaAnswer');
            if (hiddenExpected) hiddenExpected.value = captchaAnswer;
            if (hiddenAnswer) hiddenAnswer.value = '';
        }

        // Validate Captcha
        if (captchaInput) {
            captchaInput.addEventListener('input', function () {
                const val = parseInt(captchaInput.value, 10);
                const hiddenAnswer = document.getElementById('productCaptchaAnswer');
                if (val === captchaAnswer) {
                    captchaInput.classList.add('is-valid');
                    captchaInput.classList.remove('is-invalid');
                    captchaFeedback.textContent = 'যাচাই সফল হয়েছে! ✅';
                    captchaFeedback.className = 'small mt-1 text-success font-weight-bold';
                    modalConfirmBtn.removeAttribute('disabled');
                    if (hiddenAnswer) hiddenAnswer.value = captchaInput.value;
                } else {
                    captchaInput.classList.remove('is-valid');
                    captchaInput.classList.add('is-invalid');
                    captchaFeedback.textContent = 'ভুল উত্তর! সঠিক যোগফল দিন';
                    captchaFeedback.className = 'small mt-1 text-danger';
                    modalConfirmBtn.setAttribute('disabled', 'disabled');
                    if (hiddenAnswer) hiddenAnswer.value = '';
                }
            });
        }

        // Apply Button Click -> Show Modal
        if (applyBtn) {
            applyBtn.addEventListener('click', function () {
                const checkedBoxes = document.querySelectorAll('.product-row-cb:checked');
                if (checkedBoxes.length === 0 || !bulkSelect.value) return;

                const actionText = bulkSelect.options[bulkSelect.selectedIndex].text;
                modalCount.textContent = checkedBoxes.length;
                modalAction.textContent = `"${actionText}"`;

                if (bulkSelect.value === 'delete') {
                    modalConfirmBtn.className = 'btn btn-danger font-weight-bold';
                } else {
                    modalConfirmBtn.className = 'btn btn-primary font-weight-bold';
                }

                generateCaptcha();
                modal.modal('show');
            });
        }

        // Modal Confirm & Submit Form
        if (modalConfirmBtn) {
            modalConfirmBtn.addEventListener('click', function () {
                modal.modal('hide');
                bulkForm.submit();
            });
        }

        // Single row delete with captcha
        document.querySelectorAll('.single-delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const productId = btn.getAttribute('data-id');
                const productName = btn.getAttribute('data-name');

                rowCheckboxes.forEach(cb => cb.checked = false);
                const targetCb = document.querySelector(`.product-row-cb[value="${productId}"]`);
                if (targetCb) targetCb.checked = true;

                bulkSelect.value = 'delete';
                updateBulkState();

                modalCount.textContent = `1 ("${productName}")`;
                modalAction.textContent = '"ডিলিট করুন (Delete)"';
                modalConfirmBtn.className = 'btn btn-danger font-weight-bold';

                generateCaptcha();
                modal.modal('show');
            });
        });

        // 1-Click Interactive Star Toggle for Featured Book
        document.querySelectorAll('.js-toggle-featured-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('data-url');
                const starIcon = this.querySelector('.js-star-icon');
                const row = this.closest('tr');
                const badge = row ? row.querySelector('.js-featured-badge') : null;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || document.querySelector('input[name="_token"]')?.value;

                this.style.pointerEvents = 'none';
                this.style.opacity = '0.5';

                fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    }
                })
                .then(res => res.json())
                .then(data => {
                    this.style.pointerEvents = 'auto';
                    this.style.opacity = '1';
                    if (data.success) {
                        if (data.is_featured) {
                            starIcon.className = 'fas fa-star text-warning js-star-icon';
                            this.setAttribute('title', 'ফিচার্ড বই (আনফিচার্ড করতে ক্লিক করুন)');
                            if (badge) badge.classList.remove('d-none');
                        } else {
                            starIcon.className = 'far fa-star text-muted js-star-icon';
                            this.setAttribute('title', 'ফিচার্ড করতে ক্লিক করুন');
                            if (badge) badge.classList.add('d-none');
                        }

                        if (window.toastr) {
                            toastr.success(data.message);
                        } else if (window.Swal) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 2500
                            });
                        }
                    } else {
                        alert(data.message || 'Error toggling featured status');
                    }
                })
                .catch(err => {
                    this.style.pointerEvents = 'auto';
                    this.style.opacity = '1';
                    console.error('Featured toggle error:', err);
                    alert('ফিচার্ড স্ট্যাটাস আপডেট করতে সমস্যা হয়েছে। দয়া করে পেজটি রিফ্রেশ করুন।');
                });
            });
        });
    });
</script>
@endpush

@section('css')
<style>
    .metric-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .metric-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        border-color: #cbd5e1 !important;
    }
    .metric-stat-card.active-metric-blue {
        border: 2px solid #3b82f6 !important;
        background: #f8faff;
    }
    .metric-stat-card.active-metric-green {
        border: 2px solid #10b981 !important;
        background: #f0fdf4;
    }
    .metric-stat-card.active-metric-info {
        border: 2px solid #06b6d4 !important;
        background: #f0fdfa;
    }
    .metric-stat-card.active-metric-danger {
        border: 2px solid #ef4444 !important;
        background: #fef2f2;
    }
    .metric-icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .bg-primary-soft { background-color: #eff6ff; }
    .bg-success-soft { background-color: #ecfdf5; }
    .bg-info-soft    { background-color: #f0fdfa; }
    .bg-danger-soft  { background-color: #fef2f2; }

    .wp-status-tabs {
        list-style: none;
        padding: 0;
        margin: 8px 0 16px 0;
        font-size: 13.5px;
        color: #64748b;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .wp-status-tabs li {
        display: inline;
    }
    .wp-status-tabs li a {
        color: #3b82f6;
        text-decoration: none;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .wp-status-tabs li a:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
    .wp-status-tabs li a.current {
        font-weight: 700;
        color: #0f172a;
        background: #e2e8f0;
    }
    .wp-status-tabs .count {
        color: #64748b;
        font-weight: normal;
    }
</style>
@stop

