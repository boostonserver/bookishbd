@extends('customer::layouts.app')

@section('title', 'আমার পছন্দের তালিকা (Wishlist)')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">পছন্দের তালিকা</span>
            <h1 class="customer-page-title">আমার উইশলিস্ট <span style="font-size: 0.85em; font-weight: 500; color: var(--customer-muted);">(My Wishlist)</span></h1>
            <p class="customer-page-subtitle">আপনার পছন্দের এবং পরবর্তীতে কেনার জন্য সংরক্ষিত বইসমূহ এক নজরে দেখুন ও অর্ডার করুন।</p>
        </div>
        <div class="customer-page-meta">
            <i class="fas fa-heart text-danger mr-1" aria-hidden="true"></i>
            <span><strong>{{ number_format($products->total()) }}</strong> টি বই সংরক্ষিত</span>
        </div>
    </div>
@stop

@push('customer_css')
<style>
    /* Customer Wishlist Minimal List Architecture */
    .customer-wishlist-container {
        background: #ffffff;
        border: 1px solid rgba(114, 80, 29, 0.12);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(42, 32, 16, 0.04);
        margin-top: 0.5rem;
    }
    .customer-wishlist-header-bar {
        background: #FAF7F2;
        border-bottom: 1px solid rgba(114, 80, 29, 0.1);
        font-size: 0.78rem;
        font-weight: 750;
        color: #72501D;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .customer-wishlist-col-thumb {
        color: #9c8e7d;
        font-size: 0.72rem;
        text-align: center;
    }
    .customer-wishlist-col-price,
    .customer-wishlist-col-actions {
        text-align: right;
    }
    .customer-wishlist-list {
        display: flex;
        flex-direction: column;
    }
    .customer-wishlist-row {
        border-bottom: 1px solid rgba(114, 80, 29, 0.07);
        transition: background-color 0.18s ease;
        background: #ffffff;
    }
    .customer-wishlist-row:last-child {
        border-bottom: none;
    }
    .customer-wishlist-row:hover {
        background-color: #FAF8F5;
    }
    .customer-wishlist-thumb-box {
        width: 52px;
        height: 70px;
        border-radius: 6px;
        overflow: hidden;
        background: #FAF7F2;
        border: 1px solid rgba(114, 80, 29, 0.12);
        flex-shrink: 0;
        position: relative;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .customer-wishlist-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .customer-wishlist-mini-badge {
        position: absolute;
        top: 2px;
        left: 2px;
        background: #D9381E;
        color: #ffffff;
        font-size: 8.5px;
        font-weight: 800;
        padding: 1px 4px;
        border-radius: 3px;
        line-height: 1;
        z-index: 1;
    }
    .customer-wishlist-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .customer-wishlist-title {
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.3;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .customer-wishlist-title a {
        color: #191610;
        text-decoration: none;
        transition: color 0.18s ease;
    }
    .customer-wishlist-title a:hover {
        color: #bd8c2f;
    }
    .customer-wishlist-meta-line {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 0.8rem;
        color: #665f55;
    }
    .customer-wishlist-author-name {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .customer-wishlist-cat-name {
        color: #8c8275;
    }
    .customer-wishlist-bullet {
        color: rgba(114, 80, 29, 0.3);
    }
    .customer-wishlist-stock-tag {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
    }
    .customer-wishlist-stock-tag.in-stock {
        background: rgba(39, 117, 74, 0.1);
        color: #27754a;
        border: 1px solid rgba(39, 117, 74, 0.2);
    }
    .customer-wishlist-stock-tag.out-of-stock {
        background: rgba(185, 54, 64, 0.1);
        color: #b93640;
        border: 1px solid rgba(185, 54, 64, 0.2);
    }
    .customer-wishlist-price-col {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
        white-space: nowrap;
    }
    .customer-wishlist-price-main {
        font-size: 1.1rem;
        font-weight: 800;
        color: #191610;
        line-height: 1.2;
    }
    .customer-wishlist-price-sub {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        margin-top: 3px;
    }
    .customer-wishlist-price-del {
        font-size: 0.82rem;
        color: #8c8275;
        text-decoration: line-through;
    }
    .customer-wishlist-price-save {
        font-size: 0.7rem;
        font-weight: 750;
        color: #D9381E;
        background: #FFF0ED;
        border: 1px solid rgba(217, 56, 30, 0.22);
        padding: 1px 5px;
        border-radius: 4px;
        line-height: 1.2;
    }
    .customer-wishlist-desktop-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .customer-wishlist-btn-cart {
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        padding: 0.45rem 0.95rem !important;
        white-space: nowrap !important;
        border-radius: 8px !important;
    }
    .customer-wishlist-btn-del {
        font-size: 0.8rem !important;
        padding: 0.45rem 0.75rem !important;
        white-space: nowrap !important;
        color: #9b3640 !important;
        border-color: rgba(155, 54, 64, 0.25) !important;
        border-radius: 8px !important;
    }
    .customer-wishlist-btn-del:hover {
        background: #fff2f3 !important;
        color: #b93640 !important;
        border-color: #b93640 !important;
    }

    /* Desktop View (>= 768px): Strict CSS Grid Alignment */
    @media (min-width: 768px) {
        .customer-wishlist-header-bar,
        .customer-wishlist-row {
            display: grid !important;
            grid-template-columns: 56px minmax(200px, 1fr) 150px 230px !important;
            align-items: center !important;
            gap: 16px !important;
            padding: 12px 18px !important;
        }
        .customer-wishlist-price-col {
            display: flex !important;
        }
        .customer-wishlist-desktop-actions {
            display: flex !important;
        }
    }

    /* Mobile Responsive (< 768px) */
    @media (max-width: 767.98px) {
        .customer-wishlist-container {
            border-radius: 12px;
        }
        .customer-wishlist-header-bar {
            display: none !important;
        }
        .customer-wishlist-row {
            display: flex !important;
            padding: 10px 12px;
            gap: 12px;
            align-items: flex-start;
        }
        .customer-wishlist-thumb-box {
            width: 56px;
            height: 75px;
            margin-top: 2px;
        }
        .customer-wishlist-info {
            flex: 1;
            min-width: 0;
            gap: 2px;
        }
        .customer-wishlist-title {
            font-size: 0.88rem;
            white-space: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.3;
        }
        .customer-wishlist-meta-line {
            gap: 6px;
            font-size: 0.75rem;
        }
        .customer-wishlist-mobile-price {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-top: 2px;
            flex-wrap: wrap;
        }
        .customer-wishlist-mobile-price .customer-wishlist-price-main {
            font-size: 0.95rem;
        }
        .customer-wishlist-mobile-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            width: 100%;
        }
        .customer-wishlist-mobile-actions .customer-wishlist-btn-cart {
            flex: 1;
            justify-content: center;
            font-size: 0.78rem !important;
            padding: 0.35rem 0.5rem !important;
        }
        .customer-wishlist-mobile-actions .customer-wishlist-btn-del {
            font-size: 0.78rem !important;
            padding: 0.35rem 0.55rem !important;
        }
    }

    /* Empty State */
    .customer-wishlist-empty-card {
        background: #ffffff;
        border: 1px solid rgba(114, 80, 29, 0.12);
        border-radius: 20px;
        padding: 3.5rem 1.5rem;
        text-align: center;
        box-shadow: 0 8px 30px rgba(42, 32, 16, 0.05);
        margin: 1rem 0;
    }
    .customer-wishlist-empty-icon-ring {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.25rem;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 203, 121, 0.25), transparent 70%), #faf5ea;
        border: 2px dashed rgba(189, 140, 47, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: #bd8c2f;
    }
    .customer-wishlist-empty-title {
        font-size: 1.3rem;
        font-weight: 750;
        color: #191610;
        margin-bottom: 0.5rem;
    }
    .customer-wishlist-empty-desc {
        max-width: 520px;
        margin: 0 auto 1.75rem;
        color: #665f55;
        font-size: 0.92rem;
        line-height: 1.55;
    }
    .customer-wishlist-empty-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    /* In-page Toast */
    .customer-wishlist-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9999;
        background: #191610;
        color: #ffffff;
        padding: 12px 20px;
        border-radius: 12px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.88rem;
        font-weight: 600;
        border-left: 4px solid #bd8c2f;
        transform: translateY(100px);
        opacity: 0;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
    }
    .customer-wishlist-toast.show {
        transform: translateY(0);
        opacity: 1;
    }
</style>
@endpush

@section('page_content')
    @include('customer::partials.feedback')

    @if ($products->isNotEmpty())
        <div class="customer-wishlist-container">
            <div class="customer-wishlist-header-bar">
                <span class="customer-wishlist-col-thumb">ছবি</span>
                <span class="customer-wishlist-col-info">বইয়ের বিবরণ (Book Details)</span>
                <span class="customer-wishlist-col-price">মূল্য (Price)</span>
                <span class="customer-wishlist-col-actions">অ্যাকশন (Actions)</span>
            </div>

            <div class="customer-wishlist-list">
                @foreach ($products as $product)
                    @php
                        $cardImage = $product->primaryImage;
                        $rawPath = $cardImage?->path ?: ($cardImage?->url ?: null);
                        $cardImageUrl = $rawPath
                            ? image_thumb($rawPath, 160, 213, 78, 'webp')
                            : asset('images/fallback-book.webp');
                        $cardInStock = (bool) $product->is_in_stock;
                        $hasDiscount = $product->compare_at_price && $product->compare_at_price > $product->price;
                        $discountPct = $hasDiscount
                            ? round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100)
                            : 0;
                        $author = $product->authors->first();
                        $category = $product->categories->first();
                    @endphp
                    <article class="customer-wishlist-row">
                        <!-- Book Cover Thumbnail -->
                        <div class="customer-wishlist-thumb-box">
                            @if ($hasDiscount)
                                <span class="customer-wishlist-mini-badge">-{{ $discountPct }}%</span>
                            @endif
                            <a href="{{ route('products.show', $product->slug) }}" title="{{ $product->name }}">
                                <img
                                    src="{{ $cardImageUrl }}"
                                    alt="{{ $cardImage?->alt_text ?: $product->name }}"
                                    class="customer-wishlist-thumb-img"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';"
                                    width="52"
                                    height="70">
                            </a>
                        </div>

                        <!-- Book Information -->
                        <div class="customer-wishlist-info">
                            <h3 class="customer-wishlist-title">
                                <a href="{{ route('products.show', $product->slug) }}" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="customer-wishlist-meta-line">
                                @if ($author)
                                    <span class="customer-wishlist-author-name" title="{{ $author->name_bn ?: $author->name }}">
                                        <i class="fas fa-feather-alt text-warning" aria-hidden="true"></i>
                                        <span>{{ $author->name_bn ?: $author->name }}</span>
                                    </span>
                                @endif

                                @if ($category)
                                    <span class="customer-wishlist-bullet d-none d-sm-inline">•</span>
                                    <span class="customer-wishlist-cat-name d-none d-sm-inline">{{ $category->name }}</span>
                                @endif

                                <span class="customer-wishlist-stock-tag {{ $cardInStock ? 'in-stock' : 'out-of-stock' }}">
                                    <i class="fas {{ $cardInStock ? 'fa-check-circle' : 'fa-times-circle' }}" aria-hidden="true"></i>
                                    {{ $cardInStock ? 'স্টকে আছে' : 'স্টক শেষ' }}
                                </span>
                            </div>

                            <!-- Mobile Only Price Row -->
                            <div class="customer-wishlist-mobile-price d-md-none">
                                <span class="customer-wishlist-price-main">৳ {{ number_format((float) $product->price, 0) }}</span>
                                @if ($hasDiscount)
                                    <del class="customer-wishlist-price-del">৳ {{ number_format((float) $product->compare_at_price, 0) }}</del>
                                    <span class="customer-wishlist-price-save">-{{ $discountPct }}%</span>
                                @endif
                            </div>

                            <!-- Mobile Only Actions Row -->
                            <div class="customer-wishlist-mobile-actions d-md-none">
                                @if ($cardInStock)
                                    <button
                                        type="button"
                                        class="customer-btn customer-btn--primary customer-btn--sm customer-wishlist-btn-cart js-wishlist-cart-add"
                                        data-product-id="{{ $product->id }}"
                                        data-cart-url="{{ route('cart.items.store') }}"
                                        title="কার্টে যোগ করুন">
                                        <i class="fas fa-shopping-bag mr-1" aria-hidden="true"></i>
                                        <span>ব্যাগে নিন</span>
                                    </button>
                                @else
                                    <a
                                        href="{{ route('products.show', $product->slug) }}"
                                        class="customer-btn customer-btn--outline customer-btn--sm customer-wishlist-btn-cart disabled"
                                        aria-disabled="true"
                                        title="বর্তমানে বইটি স্টকে নেই">
                                        <i class="fas fa-ban mr-1" aria-hidden="true"></i>
                                        <span>স্টক শেষ</span>
                                    </a>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('customer.wishlist.destroy', $product) }}"
                                    class="d-inline"
                                    data-confirm-form
                                    data-confirm-message="আপনি কি নিশ্চিত বইটি পছন্দ তালিকা থেকে সরাতে চান?">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="customer-btn customer-btn--outline customer-btn--sm customer-wishlist-btn-del"
                                        title="পছন্দ তালিকা থেকে সরান">
                                        <i class="far fa-trash-alt mr-1" aria-hidden="true"></i>
                                        <span>বাদ দিন</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Desktop Price Column -->
                        <div class="customer-wishlist-price-col d-none d-md-flex">
                            <div class="customer-wishlist-price-main">৳ {{ number_format((float) $product->price, 0) }}</div>
                            @if ($hasDiscount)
                                <div class="customer-wishlist-price-sub">
                                    <del class="customer-wishlist-price-del">৳ {{ number_format((float) $product->compare_at_price, 0) }}</del>
                                    <span class="customer-wishlist-price-save">-{{ $discountPct }}%</span>
                                </div>
                            @endif
                        </div>

                        <!-- Desktop Actions Column -->
                        <div class="customer-wishlist-desktop-actions d-none d-md-flex">
                            @if ($cardInStock)
                                <button
                                    type="button"
                                    class="customer-btn customer-btn--primary customer-btn--sm customer-wishlist-btn-cart js-wishlist-cart-add"
                                    data-product-id="{{ $product->id }}"
                                    data-cart-url="{{ route('cart.items.store') }}"
                                    title="কার্টে যোগ করুন">
                                    <i class="fas fa-shopping-bag mr-1" aria-hidden="true"></i>
                                    <span>ব্যাগে নিন</span>
                                </button>
                            @else
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    class="customer-btn customer-btn--outline customer-btn--sm customer-wishlist-btn-cart disabled"
                                    aria-disabled="true"
                                    title="বর্তমানে বইটি স্টকে নেই">
                                    <i class="fas fa-ban mr-1" aria-hidden="true"></i>
                                    <span>স্টক শেষ</span>
                                </a>
                            @endif

                            <form
                                method="POST"
                                action="{{ route('customer.wishlist.destroy', $product) }}"
                                class="d-inline"
                                data-confirm-form
                                data-confirm-message="আপনি কি নিশ্চিত বইটি পছন্দ তালিকা থেকে সরাতে চান?">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="customer-btn customer-btn--outline customer-btn--sm customer-wishlist-btn-del"
                                    title="পছন্দ তালিকা থেকে সরান">
                                    <i class="far fa-trash-alt mr-1" aria-hidden="true"></i>
                                    <span>বাদ দিন</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @else
        <div class="customer-wishlist-empty-card">
            <div class="customer-wishlist-empty-icon-ring">
                <i class="far fa-heart" aria-hidden="true"></i>
            </div>
            <h3 class="customer-wishlist-empty-title">আপনার পছন্দ তালিকা বর্তমানে খালি</h3>
            <p class="customer-wishlist-empty-desc">যে বইগুলো পরবর্তীতে কিনতে চান, বই দেখার সময় কার্ডের হার্ট (<i class="far fa-heart text-danger" aria-hidden="true"></i>) আইকনে ক্লিক করে সহজেই এখানে সংরক্ষণ করে রাখুন।</p>
            <div class="customer-wishlist-empty-actions">
                <a href="{{ route('products.index') }}" class="customer-btn customer-btn--primary">
                    <i class="fas fa-book-open mr-1.5" aria-hidden="true"></i> বইয়ের সংগ্রহ দেখুন
                </a>
                <a href="{{ url('/') }}" class="customer-btn customer-btn--outline">
                    <i class="fas fa-home mr-1.5" aria-hidden="true"></i> হোমপেজে ফিরুন
                </a>
            </div>
        </div>
    @endif

    @if ($products->hasPages())
        <div class="customer-pagination-wrap mt-4 d-flex justify-content-center">
            {{ $products->onEachSide(1)->links() }}
        </div>
    @endif

    <!-- Floating Feedback Toast -->
    <div id="customer-wishlist-toast" class="customer-wishlist-toast" role="alert" aria-live="polite">
        <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
        <span id="customer-wishlist-toast-msg">পণ্যটি সফলভাবে কার্টে যোগ হয়েছে।</span>
    </div>
@stop

@push('customer_js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toast = document.getElementById('customer-wishlist-toast');
    const toastMsg = document.getElementById('customer-wishlist-toast-msg');
    let toastTimer = null;

    function showToast(message, isSuccess = true) {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = message;
        const icon = toast.querySelector('i');
        if (icon) {
            icon.className = isSuccess ? 'fas fa-check-circle text-success' : 'fas fa-exclamation-circle text-danger';
        }
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    }

    // 1-Click AJAX Add to Cart
    document.querySelectorAll('.js-wishlist-cart-add').forEach(function (button) {
        button.addEventListener('click', async function () {
            const productId = this.dataset.productId;
            const url = this.dataset.cartUrl;
            const originalContent = this.innerHTML;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            this.disabled = true;
            this.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-1"></i> যোগ হচ্ছে...';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    this.innerHTML = '<i class="fas fa-check mr-1 text-success"></i> যুক্ত হয়েছে!';
                    showToast(data.message || 'বইটি আপনার কার্টে যোগ করা হয়েছে!', true);

                    // Update any cart badges on page if present
                    document.querySelectorAll('[data-cart-count], .cart-count, .bb-cart-badge').forEach(badge => {
                        if (data.cart_count !== undefined) {
                            badge.textContent = data.cart_count;
                        }
                    });

                    setTimeout(() => {
                        this.disabled = false;
                        this.innerHTML = originalContent;
                    }, 2200);
                } else {
                    throw new Error(data.message || 'কার্টে যোগ করা সম্ভব হয়নি।');
                }
            } catch (error) {
                showToast(error.message || 'নেটওয়ার্ক সমস্যা, পুনরায় চেষ্টা করুন।', false);
                this.disabled = false;
                this.innerHTML = originalContent;
            }
        });
    });
});
</script>
@endpush

