@php
    $preOrder = $product->preOrderConfiguration;
    $isPreOrder = (bool) $product->is_pre_order;

    $maximumOrderQuantity ??= $isPreOrder && $preOrder
        ? max(0, min(20, $preOrder->maximum_quantity === null
            ? 20
            : (int) $preOrder->maximum_quantity - (int) $preOrder->allocated_quantity))
        : (! $product->track_inventory || $product->allow_backorder
            ? 20
            : max(0, min(20, (int) $product->stock_quantity)));
    $effectiveUnitPrice = isset($displayPrice) && $displayPrice !== null
        ? (float) $displayPrice
        : (float) $product->price;

    $effectiveComparePrice = isset($comparePrice) && $comparePrice !== null
        ? (float) $comparePrice
        : ($product->compare_at_price ? (float) $product->compare_at_price : null);

    $isInCustomerWishlist = auth('customer')->check()
        && auth('customer')->user()->wishlistProducts()->where('product_id', $product->id)->exists();
@endphp

@if (($product->is_in_stock || $isPreOrder) && $maximumOrderQuantity > 0)
    <div id="product-order-actions"
         class="space-y-4 pt-2"
         data-product-id="{{ $product->id }}"
         data-unit-price="{{ $effectiveUnitPrice }}"
         data-compare-price="{{ $effectiveComparePrice ?? '' }}"
         data-max-quantity="{{ $maximumOrderQuantity }}"
         data-currency="{{ strtoupper((string) $product->currency) }}"
         data-cart-url="{{ route('cart.items.store') }}">
        
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 16px;">
            <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512;">পরিমাণ:</span>

            <div class="bb-qty-box">
                <button type="button" class="js-qty-minus bb-qty-btn" aria-label="পরিমাণ কমান">−</button>
                <input id="product-quantity" type="number" inputmode="numeric" min="1" max="{{ $maximumOrderQuantity }}" value="1"
                       class="bb-qty-input" aria-label="পণ্যের পরিমাণ">
                <button type="button" class="js-qty-plus bb-qty-btn" aria-label="পরিমাণ বাড়ান">+</button>
            </div>

            @if(! $isPreOrder && $product->track_inventory && ! $product->allow_backorder)
                <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 12.5px; font-weight: 600; color: #8A7E6E;">
                    (সর্বোচ্চ {{ $maximumOrderQuantity }}টি অর্ডার করা যাবে)
                </span>
            @endif
        </div>

        <div class="bb-order-actions-grid">
            <button type="button" class="js-add-to-cart bb-btn-add-cart" aria-label="ব্যাগে নিন">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span class="js-add-to-cart-label">{{ $isPreOrder ? 'প্রি-অর্ডার ব্যাগে নিন' : 'ব্যাগে নিন' }}</span>
            </button>

            <form action="{{ route('checkout.buy-now', $product) }}" method="POST" class="js-buy-now-form" style="margin: 0;">
                @csrf
                <input type="hidden" name="quantity" value="1" class="js-buy-now-quantity">
                <button type="submit" class="bb-btn-buy-now" aria-label="{{ $isPreOrder ? 'এখনই প্রি-অর্ডার করুন' : 'সরাসরি অর্ডার করুন' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>{{ $isPreOrder ? 'এখনই প্রি-অর্ডার করুন' : 'সরাসরি অর্ডার করুন' }}</span>
                </button>
            </form>
        </div>

        <p class="js-cart-message hidden" style="margin-top: 10px; padding: 10px 14px; border-radius: 10px; font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 700;" role="status" aria-live="polite"></p>

        <!-- WafiLife-Style Secondary Actions: Wishlist & Share -->
        <div class="bb-secondary-actions-row">
            <button type="button"
                    class="bb-secondary-btn js-wishlist-toggle {{ $isInCustomerWishlist ? 'in-wishlist' : '' }}"
                    data-product-id="{{ $product->id }}"
                    data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                    title="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}"
                    aria-label="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}">
                <svg class="bb-heart-icon" width="18" height="18" fill="{{ $isInCustomerWishlist ? '#DC2626' : 'none' }}" stroke="{{ $isInCustomerWishlist ? '#DC2626' : 'currentColor' }}" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <span class="js-wishlist-label">{{ $isInCustomerWishlist ? 'উইশলিস্টে যুক্ত' : 'উইশলিস্ট' }}</span>
            </button>

            <button type="button" class="bb-secondary-btn js-share-btn" data-share-title="{{ $product->name }}" data-share-url="{{ route('products.show', $product->slug) }}" title="বন্ধুদের সাথে শেয়ার করুন" aria-label="বন্ধুদের সাথে শেয়ার করুন">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                </svg>
                <span>বন্ধুদের সাথে শেয়ার করুন</span>
            </button>
        </div>
    </div>
@else
    <div style="background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 14px; padding: 16px 20px; font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; font-weight: 700; color: #991B1B;">
        {{ $isPreOrder ? 'এই প্রি-অর্ডারটি বর্তমানে অর্ডার গ্রহণ করছে না অথবা বরাদ্দ শেষ হয়েছে।' : 'পণ্যটি বর্তমানে স্টকে নেই। স্টক আপডেট হলে আবার অর্ডার করা যাবে।' }}
    </div>

    <!-- WafiLife-Style Secondary Actions: Wishlist & Share even when out of stock -->
    <div class="bb-secondary-actions-row">
        <button type="button"
                class="bb-secondary-btn js-wishlist-toggle {{ $isInCustomerWishlist ? 'in-wishlist' : '' }}"
                data-product-id="{{ $product->id }}"
                data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                title="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}"
                aria-label="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}">
            <svg class="bb-heart-icon" width="18" height="18" fill="{{ $isInCustomerWishlist ? '#DC2626' : 'none' }}" stroke="{{ $isInCustomerWishlist ? '#DC2626' : 'currentColor' }}" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span class="js-wishlist-label">{{ $isInCustomerWishlist ? 'উইশলিস্টে যুক্ত' : 'উইশলিস্ট' }}</span>
        </button>

        <button type="button" class="bb-secondary-btn js-share-btn" data-share-title="{{ $product->name }}" data-share-url="{{ route('products.show', $product->slug) }}" title="বন্ধুদের সাথে শেয়ার করুন" aria-label="বন্ধুদের সাথে শেয়ার করুন">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
            </svg>
            <span>বন্ধুদের সাথে শেয়ার করুন</span>
        </button>
    </div>
@endif
