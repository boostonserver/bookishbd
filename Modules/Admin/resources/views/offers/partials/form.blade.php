@php
    use App\Enums\DiscountMethod;
    use App\Enums\OfferKind;
    use App\Enums\OfferStatus;

    $enumValue = static fn($value, string $fallback): string => $value instanceof BackedEnum
        ? $value->value
        : (filled($value)
            ? (string) $value
            : $fallback);

    $currentKind = old('kind', $enumValue($offer->kind, OfferKind::SpecialDiscount->value));
    $currentStatus = old('status', $enumValue($offer->status, OfferStatus::Active->value));
    $currentMethod = old('discount_method', $enumValue($offer->discount_method, DiscountMethod::Percentage->value));

    $selectedProductIds = collect(old('product_ids', $offer->exists ? $offer->products->pluck('id')->all() : []))
        ->map(fn($id) => (string) $id)
        ->all();

    $selectedCategoryIds = collect(old('category_ids', $offer->exists ? $offer->categories->pluck('id')->all() : []))
        ->map(fn($id) => (string) $id)
        ->all();

    $comboRows = old('combo_items');

    if ($comboRows === null) {
        $comboRows = $offer->exists
            ? $offer->comboItems
                ->map(
                    fn($item) => [
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                    ],
                )
                ->all()
            : [['product_id' => '', 'quantity' => 1], ['product_id' => '', 'quantity' => 1]];
    }
    $selectedProductOptions = $selectedProducts->keyBy('id');
@endphp

<div class="row">
    <div class="col-xl-8">
        <section class="admin-card">
            <header class="admin-card__header">
                <div>
                    <span class="admin-card__eyebrow">Offer Identity (অফারের পরিচিতি)</span>
                    <h2 class="card-title">Campaign Details (ক্যাম্পেইনের বিবরণ)</h2>
                </div>
                <span class="offer-section-icon"><i class="fas fa-tag"></i></span>
            </header>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="name">Offer Name (অফারের নাম) <span class="text-danger">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $offer->name) }}"
                                class="form-control @error('name') is-invalid @enderror" maxlength="180"
                                placeholder="যেমন: অমর একুশে বইমেলা বিশেষ ছাড়" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="badge_text">Storefront Badge (ওয়েবসাইটে ব্যাজ/ট্যাগ)</label>
                            <input id="badge_text" type="text" name="badge_text"
                                value="{{ old('badge_text', $offer->badge_text) }}"
                                class="form-control @error('badge_text') is-invalid @enderror" maxlength="80"
                                placeholder="যেমন: বিশেষ অফার / Limited Offer">
                            @error('badge_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="slug">URL Slug (ওয়েব লিংক স্লাগ)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $offer->slug) }}"
                        class="form-control @error('slug') is-invalid @enderror" maxlength="200"
                        placeholder="ফাঁকা রাখলে নাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে">
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="description">Customer-Facing Description (গ্রাহকদের জন্য অফারের বিবরণ)</label>
                    <textarea id="description" name="description" rows="4" maxlength="5000"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="অফারের বিস্তারিত সুবিধা এবং প্রয়োজনীয় শর্তাবলী লিখুন...">{{ old('description', $offer->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card">
            <header class="admin-card__header">
                <div>
                    <span class="admin-card__eyebrow">Promotion Mechanics (অফারের ধরন ও ছাড় পদ্ধতি)</span>
                    <h2 class="card-title">Offer Type & Benefit (অফারের ধরন ও সুবিধা)</h2>
                </div>
                <span class="offer-section-icon"><i class="fas fa-percentage"></i></span>
            </header>

            <div class="card-body">
                <div class="offer-kind-grid" role="radiogroup" aria-label="Offer type">
                    @foreach ($kinds as $kind)
                        <label class="offer-kind-option">
                            <input type="radio" name="kind" value="{{ $kind->value }}"
                                @checked($currentKind === $kind->value) data-offer-kind>
                            <span class="offer-kind-option__body">
                                <i class="{{ $kind->icon() }}" aria-hidden="true"></i>
                                <strong>{{ $kind->label() }}</strong>
                                <small>
                                    @if($kind === OfferKind::Combo)
                                        নির্ধারিত একাধিক বই একসাথে নিলে কম্বো প্যাকেজ ছাড়।
                                    @elseif($kind === OfferKind::Publisher)
                                        উক্ত প্রকাশনীর সকল ইন-স্টক বইয়ের ওপর ছাড়।
                                    @else
                                        নির্দিষ্ট বই বা ক্যাটাগরির উপর সরাসরি ছাড়।
                                    @endif
                                </small>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('kind')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

                <div class="row mt-4">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="discount_method">Discount Method (ছাড়ের পদ্ধতি) <span class="text-danger">*</span></label>
                            <select id="discount_method" name="discount_method"
                                class="form-control @error('discount_method') is-invalid @enderror" data-discount-method
                                required>
                                @foreach ($discountMethods as $method)
                                    <option value="{{ $method->value }}" @selected($currentMethod === $method->value)>
                                        {{ $method->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('discount_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="discount_value">Discount Value (ছাড়ের পরিমাণ) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        data-discount-prefix>{{ old('currency', $offer->currency ?: $defaultCurrency) }}</span>
                                </div>
                                <input id="discount_value" type="number" name="discount_value"
                                    value="{{ old('discount_value', $offer->discount_value) }}"
                                    class="form-control @error('discount_value') is-invalid @enderror" min="0.0001"
                                    max="99999999999.9999" step="0.0001" required>
                                <div class="input-group-append d-none" data-discount-suffix>
                                    <span class="input-group-text">%</span>
                                </div>
                                @error('discount_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted" data-discount-help></small>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="currency">Currency (মুদ্রা) <span class="text-danger">*</span></label>
                            <input id="currency" type="text" name="currency"
                                value="{{ old('currency', $offer->currency ?: $defaultCurrency) }}"
                                class="form-control text-uppercase @error('currency') is-invalid @enderror"
                                minlength="3" maxlength="3" data-offer-currency required>
                            @error('currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-md-0">
                            <label for="minimum_quantity">Minimum Quantity (সর্বনিম্ন সংখ্যা)</label>
                            <input id="minimum_quantity" type="number" name="minimum_quantity"
                                value="{{ old('minimum_quantity', $offer->minimum_quantity ?? 1) }}"
                                class="form-control @error('minimum_quantity') is-invalid @enderror" min="1"
                                max="1000000" required>
                            <small class="form-text text-muted" data-minimum-quantity-help></small>
                            @error('minimum_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group mb-md-0">
                            <label for="minimum_subtotal">Min Subtotal (সর্বনিম্ন অর্ডার মূল্য)</label>
                            <input id="minimum_subtotal" type="number" name="minimum_subtotal"
                                value="{{ old('minimum_subtotal', $offer->minimum_subtotal ? (int) round((float) $offer->minimum_subtotal) : '') }}"
                                class="form-control @error('minimum_subtotal') is-invalid @enderror" min="0"
                                step="1" placeholder="শর্ত নেই (ঐচ্ছিক)">
                            @error('minimum_subtotal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label for="maximum_discount">Max Discount (সর্বোচ্চ ছাড়ের সীমা)</label>
                            <input id="maximum_discount" type="number" name="maximum_discount"
                                value="{{ old('maximum_discount', $offer->maximum_discount ? (int) round((float) $offer->maximum_discount) : '') }}"
                                class="form-control @error('maximum_discount') is-invalid @enderror" min="1"
                                step="1" placeholder="সর্বোচ্চ সীমা নেই (ঐচ্ছিক)">
                            @error('maximum_discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Special Targets (Specific Books & Categories) -->
        <section class="admin-card" data-special-targets {{ $currentKind === 'special_discount' ? '' : 'hidden' }}>
            <header class="admin-card__header">
                <div>
                    <span class="admin-card__eyebrow">Eligibility (আওতাভুক্ত বই ও ক্যাটাগরি)</span>
                    <h2 class="card-title">Discount Targets (যেসকল বইয়ে অফারটি প্রযোজ্য)</h2>
                </div>
                <span class="offer-section-icon"><i class="fas fa-bullseye"></i></span>
            </header>

            <div class="card-body">
                <div class="offer-info-strip" style="background: #FAF5EA; border-left: 4px solid #C9A84C; color: #181512; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
                    <i class="fas fa-info-circle text-warning" aria-hidden="true"></i>
                    নির্দিষ্ট বই বা ক্যাটাগরি বেছে নিন। নির্বাচিত বইগুলোর ক্ষেত্রে অফারের ছাড় হিসাব করার সময় তাদের <strong>রেগুলার প্রাইস (মূল মুদ্রিত মূল্য / MRP)</strong>-এর ওপর ছাড় প্রযোজ্য হবে।
                </div>

                <div class="form-group">
                    <label for="product_ids">Specific Books / Products (নির্দিষ্ট বইসমূহ)</label>
                    <select id="product_ids" name="product_ids[]"
                        class="form-control offer-select2 @error('product_ids') is-invalid @enderror" multiple
                        data-placeholder="বইয়ের নাম বা SKU দিয়ে খুঁজুন ও নির্বাচন করুন"
                        data-product-search-url="{{ route('admin.offers.product-options') }}">
                        @foreach ($selectedProductOptions->only($selectedProductIds) as $productOption)
                            @php
                                $hasDisc = $productOption->compare_at_price && (float) $productOption->compare_at_price > (float) $productOption->price;
                                $regPr = (float) ($productOption->compare_at_price ?: $productOption->price);
                                $salePr = (float) $productOption->price;
                            @endphp
                            <option value="{{ $productOption->id }}" selected>
                                {{ $productOption->name }} · {{ $productOption->sku }} · Regular: {{ $productOption->currency }} {{ number_format($regPr, 0) }}
                                @if($hasDisc)
                                    (Sale: {{ number_format($salePr, 0) }})
                                @endif
                                @if ($productOption->trashed())
                                    · Deleted
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('product_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('product_ids.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="category_ids">Eligible Categories (আওতাভুক্ত ক্যাটাগরি / বিষয়)</label>
                    <select id="category_ids" name="category_ids[]"
                        class="form-control offer-select2 @error('category_ids') is-invalid @enderror" multiple
                        data-placeholder="ক্যাটাগরি নির্বাচন করুন">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(in_array((string) $category->id, $selectedCategoryIds, true))>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('category_ids.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section: Publisher Targets (Dedicated Publisher Offer) -->
        <section class="admin-card" data-publisher-targets {{ $currentKind === 'publisher' ? '' : 'hidden' }}>
            <header class="admin-card__header">
                <div>
                    <span class="admin-card__eyebrow">Publisher Selection (প্রকাশনী নির্বাচন)</span>
                    <h2 class="card-title">Eligible Publisher (আওতাভুক্ত প্রকাশনী)</h2>
                </div>
                <span class="offer-section-icon"><i class="fas fa-book-open"></i></span>
            </header>

            <div class="card-body">
                <div class="offer-info-strip" style="background: #FAF5EA; border-left: 4px solid #C9A84C; color: #181512; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
                    <i class="fas fa-info-circle text-warning" aria-hidden="true"></i>
                    উক্ত প্রকাশনীর স্টক থাকা সকল বই এই অফারে স্বয়ংক্রিয়ভাবে অন্তর্ভুক্ত হবে।<br>
                    <strong>অগ্রাধিকার নিয়ম:</strong> যদি কোনো বই ইতিমধ্যে <strong>বিশেষ ছাড় (Special Discount)</strong> অফারে থাকে, তবে সেটিতে বিশেষ ছাড়ের নিয়মই কার্যকর থাকবে এবং প্রকাশনী অফার পেজে সেটি হাইড থাকবে।
                </div>

                <div class="form-group mb-0">
                    <label for="publisher_id">Select Publisher (প্রকাশনী বেছে নিন) <span class="text-danger">*</span></label>
                    <select id="publisher_id" name="publisher_id"
                        class="form-control offer-select2 @error('publisher_id') is-invalid @enderror"
                        data-placeholder="প্রকাশনী নির্বাচন করুন"
                        style="width: 100%;">
                        <option value="">প্রকাশনী বেছে নিন</option>
                        @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}" @selected((string) old('publisher_id', $offer->publisher_id) === (string) $pub->id)>
                                {{ $pub->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card" data-combo-builder {{ $currentKind === 'combo' ? '' : 'hidden' }}>
            <header class="admin-card__header">
                <div>
                    <span class="admin-card__eyebrow">Bundle Composition (কম্বো প্যাকেজ গঠন)</span>
                    <h2 class="card-title">Combo Products (কম্বোর বইসমূহ)</h2>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-add-combo-item>
                    <i class="fas fa-plus mr-1" aria-hidden="true"></i>
                    Add Book (+ বই যোগ করুন)
                </button>
            </header>

            <div class="card-body">
                <div class="offer-info-strip mb-3 p-3 rounded" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af;">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle fa-lg mr-2 mt-1 text-primary" aria-hidden="true"></i>
                        <div>
                            <strong class="d-block mb-1">কম্বো প্যাকেজ গঠন ও বইয়ের সংখ্যা (Qty) সংক্রান্ত তথ্য:</strong>
                            <div class="small">
                                • <strong>কপি/সেট (Qty):</strong> গ্রাহক ১ সেট কম্বো কিনলে উক্ত বইটির <u>কয়টি কপি</u> পাবেন তা লিখুন (ডিফল্ট: <strong>১</strong> টি)। এটি মোট বিক্রয় সীমা নয়!<br>
                                • <strong>সর্বমোট বিক্রয় সীমা:</strong> আপনি যদি সর্বমোট ১০ সেট কম্বো বিক্রি করতে চান, তবে ডান পাশের <em>Controls &rarr; সর্বমোট ব্যবহার সীমা (Total Redemptions)</em>-এ ১০ লিখুন।<br>
                                • <strong>স্টক সতর্কতা:</strong> কোনো বইয়ের ইনভেন্টরি স্টক এই সংখ্যার চেয়ে কম থাকলে ফ্রন্টএন্ডে কম্বোটি স্বয়ংক্রিয়ভাবে <em>'স্টক শেষ (Out of Stock)'</em> দেখাবে।
                            </div>
                        </div>
                    </div>
                </div>

                <div class="offer-combo-list" data-combo-list>
                    @foreach ($comboRows as $index => $row)
                        <div class="offer-combo-row" data-combo-row>
                            <span class="offer-combo-row__handle" aria-hidden="true">
                                <i class="fas fa-grip-vertical"></i>
                            </span>

                            <div class="offer-combo-row__product">
                                <label class="sr-only" for="combo_product_{{ $index }}">Combo product</label>
                                <select id="combo_product_{{ $index }}"
                                    name="combo_items[{{ $index }}][product_id]"
                                    class="form-control offer-combo-product @error("combo_items.$index.product_id") is-invalid @enderror"
                                    data-product-search-url="{{ route('admin.offers.product-options') }}">
                                    <option value="">বই নির্বাচন করুন (Select Product)</option>
                                    @if ($productOption = $selectedProductOptions->get((int) ($row['product_id'] ?? 0)))
                                        <option value="{{ $productOption->id }}" selected>
                                            {{ $productOption->name }} · {{ $productOption->sku }} ·
                                            {{ $productOption->currency }}
                                            {{ number_format((float) $productOption->price, 0) }}
                                            @if ($productOption->track_inventory)
                                                · [মজুদ: {{ $productOption->stock_quantity }} টি]
                                            @endif
                                            @if ($productOption->trashed())
                                                · Deleted
                                            @endif
                                        </option>
                                    @endif
                                </select>
                                @error("combo_items.$index.product_id")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="offer-combo-row__quantity">
                                <label class="sr-only" for="combo_quantity_{{ $index }}">Required quantity</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text" title="১টি কম্বো সেটে এই বই কয়টি থাকবে">কপি/সেট</span></div>
                                    <input id="combo_quantity_{{ $index }}" type="number"
                                        name="combo_items[{{ $index }}][quantity]"
                                        value="{{ $row['quantity'] ?? 1 }}"
                                        class="form-control @error("combo_items.$index.quantity") is-invalid @enderror"
                                        min="1" max="10000">
                                    @error("combo_items.$index.quantity")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-danger offer-combo-row__remove"
                                data-remove-combo-item aria-label="Remove combo product">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                @error('combo_items')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

                <hr class="my-4">

                <!-- Combo Custom Cover Section -->
                <div class="combo-custom-cover-box p-3 rounded" style="background: #F8FAFC; border: 1px dashed #CBD5E1;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h6 class="font-weight-bold mb-1 text-dark">
                                <i class="fas fa-image text-primary mr-1"></i> Custom Combo Cover (কম্বো অফার কভার ছবি - ঐচ্ছিক)
                            </h6>
                            <p class="text-muted small mb-0">
                                ডিফল্টভাবে কম্বোর বইগুলো দিয়ে ফ্রন্টএন্ডে সুন্দর কোলাজ তৈরি হয়। আপনি চাইলে নিজের পছন্দমতো একটি কাস্টম ব্যানার বা কভার ছবি দিতে পারেন।
                            </p>
                        </div>
                    </div>

                    <div class="row align-items-center mt-3">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="border rounded p-2 text-center bg-white shadow-sm position-relative" style="min-height: 160px; display: flex; align-items: center; justify-content: center;">
                                <div id="combo-cover-preview-wrapper" class="{{ $offer->exists && $offer->image ? '' : 'd-none' }} w-100">
                                    <img id="combo-cover-preview"
                                         src="{{ $offer->exists && $offer->image ? $offer->image_url : '' }}"
                                         alt="Combo Cover"
                                         class="img-fluid rounded"
                                         style="max-height: 150px; object-fit: contain;">
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-xs btn-outline-danger" id="btn-remove-combo-cover">
                                            <i class="fas fa-trash-alt mr-1"></i> ছবি মুছে ফেলুন (ডিফল্ট কোলাজ)
                                        </button>
                                    </div>
                                </div>
                                <div id="combo-cover-placeholder" class="{{ $offer->exists && $offer->image ? 'd-none' : '' }} text-muted py-3">
                                    <i class="fas fa-layer-group fa-3x text-secondary mb-2"></i>
                                    <div class="small font-weight-bold text-secondary">ডিফল্ট কোলাজ সক্রিয়</div>
                                    <div class="text-muted" style="font-size: 11px;">(কাস্টম ছবি না থাকলে স্বয়ংক্রিয়ভাবে বইগুলোর ছবি দিয়ে স্ট্যাক দেখানো হবে)</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <input type="hidden" name="media_image_id" id="combo_media_image_id" value="">
                            <input type="hidden" name="remove_image" id="combo_remove_image" value="0">

                            <div class="mb-3">
                                <label class="font-weight-bold small text-dark d-block mb-1">মিডিয়া লাইব্রেরি থেকে নির্বাচন করুন:</label>
                                <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" id="btn-browse-combo-media">
                                    <i class="fas fa-images mr-1"></i> Choose from Media Library (WordPress Style)
                                </button>
                                <small class="form-text text-muted">পূর্বে আপলোড করা ছবি সহজেই সিলেক্ট করুন।</small>
                            </div>

                            <div>
                                <label class="font-weight-bold small text-dark d-block mb-1">অথবা কম্পিউটার থেকে সরাসরি আপলোড করুন:</label>
                                <div class="custom-file">
                                    <input type="file" name="image" id="combo_image_file"
                                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                           class="custom-file-input @error('image') is-invalid @enderror">
                                    <label class="custom-file-label text-truncate" for="combo_image_file" id="combo_image_label">Choose file...</label>
                                </div>
                                <small class="form-text text-muted">ফরম্যাট: JPG, PNG, WebP (সর্বোচ্চ 3 MB)।</small>
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-xl-4">
        <aside class="offer-sidebar">
            <section class="admin-card">
                <header class="admin-card__header">
                    <div>
                        <span class="admin-card__eyebrow">Publication (প্রকাশনা ও দৃশ্যমানতা)</span>
                        <h2 class="card-title">Status & Visibility (স্ট্যাটাস ও দৃশ্যমানতা)</h2>
                    </div>
                </header>

                <div class="card-body">
                    <div class="form-group">
                        <label for="status">Status (অবস্থা) <span class="text-danger">*</span></label>
                        <select id="status" name="status"
                            class="form-control @error('status') is-invalid @enderror" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority (অগ্রাধিকার ক্রম)</label>
                        <input id="priority" type="number" name="priority"
                            value="{{ old('priority', $offer->priority ?? 0) }}"
                            class="form-control @error('priority') is-invalid @enderror" min="0"
                            max="65535" required>
                        <small class="form-text text-muted">একাধিক অফার থাকলে বেশি অগ্রাধিকারের অফারটি আগে কার্যকর হবে।</small>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="is_featured" value="0">
                    <div class="custom-control custom-switch mb-3">
                        <input id="is_featured" type="checkbox" name="is_featured" value="1"
                            class="custom-control-input" @checked(old('is_featured', $offer->is_featured))>
                        <label for="is_featured" class="custom-control-label">Feature this Campaign (ফিচার্ড অফার হিসেবে দেখান)</label>
                    </div>

                    <input type="hidden" name="applies_to_sale_products" value="0">
                    <div class="custom-control custom-switch">
                        <input id="applies_to_sale_products" type="checkbox" name="applies_to_sale_products"
                            value="1" class="custom-control-input" @checked(old('applies_to_sale_products', $offer->applies_to_sale_products))>
                        <label for="applies_to_sale_products" class="custom-control-label">
                            Include Sale Products (পূর্বের ছাড়যুক্ত বইগুলোতেও এই ছাড় প্রযোজ্য হবে)
                        </label>
                    </div>
                </div>
            </section>

            <!-- Offer Custom Delivery Charge by Zone -->
            <section class="admin-card">
                <header class="admin-card__header">
                    <div>
                        <span class="admin-card__eyebrow">Shipping Benefit (ডেলিভারি সুবিধা)</span>
                        <h2 class="card-title">Offer Delivery Charges (জোনভিত্তিক ডেলিভারি অফার)</h2>
                    </div>
                    <span class="offer-section-icon"><i class="fas fa-truck"></i></span>
                </header>

                <div class="card-body">
                    <!-- Quick Action Buttons -->
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <small class="text-muted font-weight-bold">
                            <i class="fas fa-magic text-warning mr-1"></i> দ্রুত অফার প্রয়োগ:
                        </small>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success font-weight-bold shadow-none" id="btn-free-shipping" style="border-radius: 6px 0 0 6px; font-size: 11px;">
                                🎁 সারা দেশে ফ্রি (0 ৳)
                            </button>
                            <button type="button" class="btn btn-outline-secondary shadow-none" id="btn-clear-shipping" style="border-radius: 0 6px 6px 0; font-size: 11px;">
                                🔄 ডিফল্ট (ফাঁকা করুন)
                            </button>
                        </div>
                    </div>

                    <!-- Sub-section 1: Home Delivery -->
                    <div class="p-2 mb-3 rounded" style="background: #F8F9FA; border: 1px solid #E9ECEF;">
                        <h6 class="font-weight-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.5px;">
                            <i class="fas fa-home text-primary mr-1"></i> ১. হোম ডেলিভারি অফার রেট (Home Delivery)
                        </h6>
                        <div class="row">
                            <!-- 1. Inside Dhaka -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_inside_dhaka" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-primary mr-1 p-1"><i class="fas fa-city"></i></span>
                                    ঢাকা সিটি
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_inside_dhaka" type="number" name="delivery_charge_inside_dhaka"
                                        value="{{ old('delivery_charge_inside_dhaka', ($val = $offer->delivery_charge_inside_dhaka ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_inside_dhaka') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_inside_dhaka')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- 2. Dhaka Sub-Area -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_sub_area" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-info mr-1 p-1"><i class="fas fa-map-marked-alt"></i></span>
                                    ঢাকা সাব-এরিয়া
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_sub_area" type="number" name="delivery_charge_sub_area"
                                        value="{{ old('delivery_charge_sub_area', ($val = $offer->delivery_charge_sub_area ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_sub_area') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_sub_area')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- 3. Outside Dhaka -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_outside_dhaka" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-success mr-1 p-1"><i class="fas fa-truck"></i></span>
                                    ঢাকার বাইরে
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_outside_dhaka" type="number" name="delivery_charge_outside_dhaka"
                                        value="{{ old('delivery_charge_outside_dhaka', ($val = $offer->delivery_charge_outside_dhaka ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_outside_dhaka') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_outside_dhaka')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sub-section 2: Sundarban Courier -->
                    <div class="p-2 mb-3 rounded" style="background: #FFF8E7; border: 1px solid #FFE082;">
                        <h6 class="font-weight-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.5px;">
                            <i class="fas fa-box text-warning mr-1"></i> ২. সুন্দরবন কুরিয়ার অফার রেট (Sundarban Courier)
                        </h6>
                        <div class="row">
                            <!-- 4. Sundarban Inside Dhaka -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_sundarban_inside_dhaka" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-warning mr-1 p-1 text-white"><i class="fas fa-city"></i></span>
                                    ঢাকা সিটি (সুন্দরবন)
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_sundarban_inside_dhaka" type="number" name="delivery_charge_sundarban_inside_dhaka"
                                        value="{{ old('delivery_charge_sundarban_inside_dhaka', ($val = $offer->delivery_charge_sundarban_inside_dhaka ?? $offer->delivery_charge_sundarban ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_sundarban_inside_dhaka') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_sundarban_inside_dhaka')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- 5. Sundarban Dhaka Sub-Area -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_sundarban_sub_area" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-warning mr-1 p-1 text-white"><i class="fas fa-map-marked-alt"></i></span>
                                    ঢাকা সাব-এরিয়া (সুন্দরবন)
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_sundarban_sub_area" type="number" name="delivery_charge_sundarban_sub_area"
                                        value="{{ old('delivery_charge_sundarban_sub_area', ($val = $offer->delivery_charge_sundarban_sub_area ?? $offer->delivery_charge_sundarban ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_sundarban_sub_area') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_sundarban_sub_area')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- 6. Sundarban Outside Dhaka -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="delivery_charge_sundarban_outside_dhaka" class="font-weight-bold small text-dark d-flex align-items-center mb-1">
                                    <span class="badge badge-warning mr-1 p-1 text-white"><i class="fas fa-truck"></i></span>
                                    ঢাকার বাইরে (সুন্দরবন)
                                </label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                    <input id="delivery_charge_sundarban_outside_dhaka" type="number" name="delivery_charge_sundarban_outside_dhaka"
                                        value="{{ old('delivery_charge_sundarban_outside_dhaka', ($val = $offer->delivery_charge_sundarban_outside_dhaka ?? $offer->delivery_charge_sundarban ?? $offer->custom_delivery_charge) !== null ? (int) round((float) $val) : '') }}"
                                        class="form-control offer-zone-shipping-input @error('delivery_charge_sundarban_outside_dhaka') is-invalid @enderror" min="0"
                                        step="1" placeholder="ডিফল্ট (ফাঁকা)">
                                </div>
                                @error('delivery_charge_sundarban_outside_dhaka')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle text-info mr-1"></i> <strong>০ দিলে:</strong> ওই জোনে গ্রাহক ফ্রি ডেলিভারি পাবেন। <strong>ফাঁকা রাখলে:</strong> সাধারণ ওজনভিত্তিক চার্ট প্রযোজ্য হবে।
                    </small>
                </div>
            </section>

            <section class="admin-card">
                <header class="admin-card__header">
                    <div>
                        <span class="admin-card__eyebrow">Schedule (সময়সূচী)</span>
                        <h2 class="card-title">Availability Window (অফারের সময়সীমা)</h2>
                    </div>
                </header>

                <div class="card-body">
                    <div class="form-group">
                        <label for="starts_at">Starts At (শুরুর সময়)</label>
                        <input id="starts_at" type="datetime-local" name="starts_at"
                            value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}"
                            class="form-control @error('starts_at') is-invalid @enderror">
                        <small class="form-text text-muted">ফাঁকা রাখলে অ্যাক্টিভ করার সাথে সাথে শুরু হবে।</small>
                        @error('starts_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="ends_at">Ends At (শেষের সময়)</label>
                        <input id="ends_at" type="datetime-local" name="ends_at"
                            value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d\TH:i')) }}"
                            class="form-control @error('ends_at') is-invalid @enderror">
                        <small class="form-text text-muted">ফাঁকা রাখলে স্বয়ংক্রিয়ভাবে শেষ হবে না (চলমান থাকবে)।</small>
                        @error('ends_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="admin-card">
                <header class="admin-card__header">
                    <div>
                        <span class="admin-card__eyebrow">Controls (ব্যবহারের সীমা)</span>
                        <h2 class="card-title">Usage Limits (ব্যবহারের সর্বোচ্চ সীমা)</h2>
                    </div>
                </header>

                <div class="card-body">
                    <div class="form-group">
                        <label for="usage_limit">
                            Total Redemptions (সর্বমোট ব্যবহার সীমা)

                            <a href="#usageLimitHelp" data-toggle="collapse" role="button" aria-expanded="false"
                                aria-controls="usageLimitHelp" class="ml-1 text-muted" title="Show help">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </label>

                        <div class="collapse mb-2" id="usageLimitHelp">
                            <small class="form-text text-muted">
                                সব গ্রাহক মিলে অফারটি সর্বোচ্চ কতবার ব্যবহার করতে পারবে। আনলিমিটেড রাখতে ফাঁকা রাখুন।
                            </small>
                        </div>

                        <input id="usage_limit" type="number" name="usage_limit"
                            value="{{ old('usage_limit', $offer->usage_limit) }}"
                            class="form-control @error('usage_limit') is-invalid @enderror" min="1"
                            placeholder="সীমাহীন (Unlimited)">

                        @error('usage_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="per_customer_limit">
                            Per Customer (প্রতি গ্রাহকের ব্যবহার সীমা)

                            <a href="#perCustomerLimitHelp" data-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="perCustomerLimitHelp" class="ml-1 text-muted"
                                title="Show help">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </label>

                        <div class="collapse mb-2" id="perCustomerLimitHelp">
                            <small class="form-text text-muted">
                                একজন গ্রাহক সর্বোচ্চ কতবার অফারটি নিতে পারবেন। আনলিমিটেড রাখতে ফাঁকা রাখুন।
                            </small>
                        </div>

                        <input id="per_customer_limit" type="number" name="per_customer_limit"
                            value="{{ old('per_customer_limit', $offer->per_customer_limit) }}"
                            class="form-control @error('per_customer_limit') is-invalid @enderror" min="1"
                            placeholder="Unlimited">

                        @error('per_customer_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="admin-card offer-save-card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold" data-submit-button>
                        <i class="fas fa-save mr-1" aria-hidden="true"></i>
                        <span data-submit-label>{{ $submitLabel }}</span>
                    </button>
                    <a href="{{ route('admin.offers.index') }}" class="btn btn-default btn-block">
                        <i class="fas fa-times mr-1"></i> Cancel (বাতিল)
                    </a>
                    <p class="offer-save-note mb-0">
                        <i class="fas fa-shield-alt mr-1" aria-hidden="true"></i>
                        সকল পরিবর্তন নিরাপদে ও নির্ভুলভাবে ডাটাবেজে সংরক্ষিত হবে।
                    </p>
                </div>
            </section>
        </aside>
    </div>
</div>

<template data-combo-template>
    <div class="offer-combo-row" data-combo-row>
        <span class="offer-combo-row__handle" aria-hidden="true"><i class="fas fa-grip-vertical"></i></span>
        <div class="offer-combo-row__product">
            <label class="sr-only" for="combo_product___INDEX__">Combo product</label>
            <select id="combo_product___INDEX__" name="combo_items[__INDEX__][product_id]"
                class="form-control offer-combo-product"
                data-product-search-url="{{ route('admin.offers.product-options') }}">
                <option value="">Select product</option>
            </select>
        </div>
        <div class="offer-combo-row__quantity">
            <label class="sr-only" for="combo_quantity___INDEX__">Required quantity</label>
            <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text">Qty</span></div>
                <input id="combo_quantity___INDEX__" type="number" name="combo_items[__INDEX__][quantity]"
                    value="1" class="form-control" min="1" max="10000">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger offer-combo-row__remove" data-remove-combo-item
            aria-label="Remove combo product">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnFreeShipping = document.getElementById('btn-free-shipping');
    const btnClearShipping = document.getElementById('btn-clear-shipping');
    const shippingInputs = document.querySelectorAll('.offer-zone-shipping-input');

    if (btnFreeShipping) {
        btnFreeShipping.addEventListener('click', function() {
            shippingInputs.forEach(input => {
                input.value = '0.00';
            });
        });
    }

    if (btnClearShipping) {
        btnClearShipping.addEventListener('click', function() {
            shippingInputs.forEach(input => {
                input.value = '';
            });
        });
    }

    // Combo Custom Cover Image Handlers
    const btnBrowseMedia = document.getElementById('btn-browse-combo-media');
    const comboMediaInput = document.getElementById('combo_media_image_id');
    const comboRemoveInput = document.getElementById('combo_remove_image');
    const comboFileInput = document.getElementById('combo_image_file');
    const comboFileLabel = document.getElementById('combo_image_label');
    const previewWrapper = document.getElementById('combo-cover-preview-wrapper');
    const previewImg = document.getElementById('combo-cover-preview');
    const placeholder = document.getElementById('combo-cover-placeholder');
    const btnRemove = document.getElementById('btn-remove-combo-cover');

    btnBrowseMedia?.addEventListener('click', function() {
        if (window.wpMediaPicker) {
            window.wpMediaPicker.open({
                mode: 'single',
                title: 'Select Combo Cover Image (কম্বো কভার ছবি নির্বাচন করুন)',
                buttonText: 'Set Combo Cover',
                onSelect: function(item) {
                    if (item) {
                        if (comboMediaInput) comboMediaInput.value = item.id;
                        if (comboRemoveInput) comboRemoveInput.value = '0';
                        if (comboFileInput) comboFileInput.value = '';
                        if (comboFileLabel) comboFileLabel.textContent = item.file_name || 'Choose file...';
                        if (previewImg) previewImg.src = item.url;
                        if (previewWrapper) previewWrapper.classList.remove('d-none');
                        if (placeholder) placeholder.classList.add('d-none');
                    }
                }
            });
        }
    });

    comboFileInput?.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            if (comboFileLabel) comboFileLabel.textContent = file.name;
            if (comboMediaInput) comboMediaInput.value = '';
            if (comboRemoveInput) comboRemoveInput.value = '0';

            const reader = new FileReader();
            reader.onload = function(e) {
                if (previewImg) previewImg.src = e.target.result;
                if (previewWrapper) previewWrapper.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    btnRemove?.addEventListener('click', function() {
        if (comboMediaInput) comboMediaInput.value = '';
        if (comboRemoveInput) comboRemoveInput.value = '1';
        if (comboFileInput) comboFileInput.value = '';
        if (comboFileLabel) comboFileLabel.textContent = 'Choose file...';
        if (previewImg) previewImg.src = '';
        if (previewWrapper) previewWrapper.classList.add('d-none');
        if (placeholder) placeholder.classList.remove('d-none');
    });
});
</script>

@include('admin::media.partials.picker-modal')

<style>
    /* Select2 Multi-select High-Contrast Badge Styling */
    .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice,
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #2271b1 !important;
        border: 1px solid #135e96 !important;
        color: #ffffff !important;
        border-radius: 4px !important;
        padding: 3px 8px 3px 8px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        margin: 3px 5px 3px 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12) !important;
        line-height: 1.3 !important;
    }

    .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove,
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #ffffff !important;
        font-weight: bold !important;
        margin-right: 6px !important;
        position: static !important;
        transform: none !important;
        cursor: pointer !important;
        font-size: 1.05rem !important;
        line-height: 1 !important;
        opacity: 0.85 !important;
        padding-right: 5px !important;
        border-right: 1px solid rgba(255, 255, 255, 0.4) !important;
        display: inline-block !important;
    }

    .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove:hover,
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ffffff !important;
        opacity: 1 !important;
        text-shadow: 0 0 3px rgba(255, 255, 255, 0.9) !important;
    }

    /* Select2 Dropdown Options Visibility */
    .select2-dropdown {
        border: 1px solid #ced4da !important;
        box-shadow: 0 6px 16px rgba(0,0,0,0.15) !important;
        border-radius: 0.25rem !important;
        z-index: 1055 !important;
    }

    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.9rem !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #2271b1 !important;
        color: #ffffff !important;
    }
</style>
