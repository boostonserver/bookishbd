@php
    $editing = isset($product);
    $selectedCategoryIds = collect(old(
        'category_ids',
        $editing ? $product->categories->pluck('id')->all() : []
    ))->map(fn ($id) => (string) $id)->all();
    $selectedAuthorIds = collect(old(
        'author_ids',
        $editing ? $product->authors->pluck('id')->all() : []
    ))->map(fn ($id) => (string) $id)->all();
    $selectedTranslatorIds = collect(old(
        'translator_ids',
        $editing ? $product->translators->pluck('id')->all() : []
    ))->map(fn ($id) => (string) $id)->all();
    $selectedEditorIds = collect(old(
        'editor_ids',
        $editing ? $product->editors->pluck('id')->all() : []
    ))->map(fn ($id) => (string) $id)->all();
    $selectedPublisherId = (string) old('publisher_id', $editing ? ($product->publisher_id ?? '') : '');
    $selectedStatus = old('status', $editing ? $product->status->value : 'active');
    $selectedType = old('type', $editing ? $product->type->value : 'simple');
    $preOrder = $editing ? $product->preOrderConfiguration : null;
    $preOrderEnabled = (bool) old('pre_order.enabled', $preOrder !== null && !in_array($preOrder->status->value, ['ended', 'cancelled'], true));
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($editing)
    <input type="hidden" name="version" value="{{ old('version', $product->version) }}">
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Product Details (বইয়ের বিবরণ)</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Book Name (বইয়ের নাম) <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name"
                        value="{{ old('name', $product->name ?? '') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="e.g. প্যারাডক্সিক্যাল সাজিদ" maxlength="180" required autofocus>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="slug">URL Slug (ওয়েব লিংক স্লাগ)</label>
                    <input id="slug" type="text" name="slug"
                        value="{{ old('slug', $product->slug ?? '') }}"
                        class="form-control @error('slug') is-invalid @enderror"
                        maxlength="200" placeholder="নাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে">
                    @error('slug')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="short_description">Short Description (সংক্ষিপ্ত বিবরণ)</label>
                    <textarea id="short_description" name="short_description" rows="3"
                        maxlength="500" placeholder="বইটির সংক্ষিপ্ত এক-দুই লাইনের ভূমিকা বা হাইলাইটস"
                        class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                    @error('short_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-0">
                    <label for="description">Full Description / Review (বিস্তারিত বিবরণ ও রিভিউ)</label>
                    <textarea id="description" name="description" rows="10"
                        placeholder="বইটির বিস্তারিত কাহিনী, সূচিপত্র বা রিভিউ এখানে লিখুন..."
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- BOOK SPECIFICATIONS --}}
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-book-open mr-1"></i> Book Specifications (বইয়ের তথ্যাবলী)</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Edition --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edition">Edition (সংস্করণ)</label>
                            <input id="edition" type="text" name="edition"
                                value="{{ old('edition', $product->edition ?? '') }}"
                                class="form-control @error('edition') is-invalid @enderror"
                                placeholder="e.g. ১ম প্রকাশ, ২০২৪" maxlength="120">
                            @error('edition')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- ISBN --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="isbn">ISBN (আইএসবিএন)</label>
                            <input id="isbn" type="text" name="isbn"
                                value="{{ old('isbn', $product->isbn ?? '') }}"
                                class="form-control @error('isbn') is-invalid @enderror"
                                placeholder="e.g. 978-984-95432-1-0" maxlength="64">
                            @error('isbn')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Number of Pages --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_pages">Number of Pages (পৃষ্ঠা সংখ্যা)</label>
                            <input id="number_of_pages" type="number" min="1" step="1" name="number_of_pages"
                                value="{{ old('number_of_pages', $product->number_of_pages ?? '') }}"
                                class="form-control @error('number_of_pages') is-invalid @enderror"
                                placeholder="e.g. 240">
                            @error('number_of_pages')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- Binding --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="binding">Binding (বাঁধাই)</label>
                            <input id="binding" type="text" name="binding" list="binding_options"
                                value="{{ old('binding', $product->binding ?? '') }}"
                                class="form-control @error('binding') is-invalid @enderror"
                                placeholder="e.g. হার্ডকভার বা পেপারব্যাক" maxlength="80">
                            <datalist id="binding_options">
                                <option value="হার্ডকভার">
                                <option value="পেপারব্যাক">
                                <option value="বোর্ড বই">
                                <option value="লেদার বাইন্ডিং">
                                <option value="ই-বুক">
                            </datalist>
                            @error('binding')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Language --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="language">Language (ভাষা)</label>
                            <input id="language" type="text" name="language"
                                value="{{ old('language', $product->language ?? 'বাংলা') }}"
                                class="form-control @error('language') is-invalid @enderror"
                                placeholder="e.g. বাংলা, English, আরবি" maxlength="64">
                            @error('language')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Country --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="country">Country (দেশ)</label>
                            <input id="country" type="text" name="country"
                                value="{{ old('country', $product->country ?? 'বাংলাদেশ') }}"
                                class="form-control @error('country') is-invalid @enderror"
                                placeholder="e.g. বাংলাদেশ, ভারত" maxlength="64">
                            @error('country')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="row align-items-center">
                    {{-- Print Type Tag (Original Print / Print on Demand) --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="print_type">Print Tag (বইয়ের ছবির ট্যাগ)</label>
                            @php $selectedPrintType = old('print_type', $product->print_type ?? ''); @endphp
                            <select id="print_type"
                                    name="print_type"
                                    class="form-control @error('print_type') is-invalid @enderror"
                                    onchange="(function(v){var o=document.getElementById('print-tag-preview-original'),p=document.getElementById('print-tag-preview-pod'),n=document.getElementById('print-tag-preview-none');if(o)o.style.display=v==='original'?'inline-flex':'none';if(p)p.style.display=v==='print_on_demand'?'inline-flex':'none';if(n)n.style.display=v===''?'inline-flex':'none';})(this.value)">
                                <option value="" {{ $selectedPrintType === '' ? 'selected' : '' }}>None (কোনো ট্যাগ নেই)</option>
                                <option value="original" {{ $selectedPrintType === 'original' ? 'selected' : '' }}>Original Print</option>
                                <option value="print_on_demand" {{ $selectedPrintType === 'print_on_demand' ? 'selected' : '' }}>Print on Demand</option>
                            </select>
                            @error('print_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="d-block text-muted small mb-1">স্টোরফ্রন্ট প্রিভিউ (Storefront Preview)</label>
                            <div class="border rounded bg-light px-3 py-2 d-flex align-items-center" style="min-height: 44px; border-color: #e2e8f0 !important;">
                                <span id="print-tag-preview-original" style="display: {{ $selectedPrintType === 'original' ? 'inline-flex' : 'none' }}; align-items: center;">
                                    <img src="{{ asset('images/original-print-badge.png') }}?v=2" alt="Original Print" style="height: 28px; width: auto; object-fit: contain;">
                                </span>
                                <span id="print-tag-preview-pod" style="display: {{ $selectedPrintType === 'print_on_demand' ? 'inline-flex' : 'none' }}; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #334155;">
                                    <i class="fas fa-print text-secondary"></i>
                                    <span>Print on Demand</span>
                                </span>
                                <span id="print-tag-preview-none" class="text-muted small" style="display: {{ $selectedPrintType === '' ? 'inline-flex' : 'none' }};">
                                    কোনো প্রিন্ট ট্যাগ সিলেক্ট করা হয়নি
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Notice / Custom Note --}}
                <div class="form-group mb-0">
                    <label for="notice">Notice / Book Note (বিশেষ বিজ্ঞপ্তি / নোট)</label>
                    <textarea id="notice" name="notice" rows="2"
                        class="form-control @error('notice') is-invalid @enderror"
                        placeholder="e.g. বইটি হার্ডকভার বাঁধাই / সীমিত সংখ্যক কপি অবশিষ্ট রয়েছে">{{ old('notice', $product->notice ?? '') }}</textarea>
                    @error('notice')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    <small class="form-text text-muted">এই বইটির জন্য বিশেষ কোনো তথ্য বা নোটিশ থাকলে এখানে লিখতে পারেন।</small>
                </div>
            </div>
        </div>

        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tag mr-1"></i> Pricing (মূল্য নির্ধারণ)</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="currency">Currency (মুদ্রা)</label>
                            <input id="currency" type="text" name="currency"
                                value="{{ old('currency', $product->currency ?? $defaultCurrency) }}"
                                class="form-control text-uppercase @error('currency') is-invalid @enderror"
                                maxlength="3" required>
                            @error('currency')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="price">Selling Price (বিক্রয় মূল্য) <span class="text-danger">*</span></label>
                            <input id="price" type="number" step="1" min="0" name="price"
                                value="{{ old('price', isset($product->price) ? (int) round((float) $product->price) : 0) }}"
                                class="form-control @error('price') is-invalid @enderror" required>
                            @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="compare_at_price">Regular / Printed Price (মুদ্রিত/পূর্বমূল্য)</label>
                            <input id="compare_at_price" type="number" step="1" min="0"
                                name="compare_at_price"
                                value="{{ old('compare_at_price', isset($product->compare_at_price) && $product->compare_at_price !== null ? (int) round((float) $product->compare_at_price) : '') }}"
                                class="form-control @error('compare_at_price') is-invalid @enderror"
                                placeholder="e.g. 350">
                            @error('compare_at_price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="cost_price">Cost Price (ক্রয়/উৎপাদন খরচ)</label>
                            <input id="cost_price" type="number" step="1" min="0" name="cost_price"
                                value="{{ old('cost_price', isset($product->cost_price) && $product->cost_price !== null ? (int) round((float) $product->cost_price) : '') }}"
                                class="form-control @error('cost_price') is-invalid @enderror"
                                placeholder="e.g. 180">
                            @error('cost_price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-warning">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-boxes mr-1"></i> Inventory & Shipping (স্টক ও শিপিং)</h3></div>
            <div class="card-body">
                <div id="preorder_inventory_notice" class="alert alert-info py-2 px-3 small mb-3 @if(!$preOrderEnabled) d-none @endif">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>প্রি-অর্ডার সক্রিয়:</strong> সাধারণ স্টক গণনা প্রযোজ্য নয় (আনলিমিটেড / অর্ডারের ওপর ভিত্তি করে বই ছাপানো হবে)। প্রয়োজন হলে নিচের প্রি-অর্ডার সেকশনে সর্বোচ্চ কোটা (Max Limit) নির্ধারণ করতে পারেন।
                </div>

                <div class="custom-control custom-switch mb-3" id="track_inventory_wrapper">
                    <input id="track_inventory" type="checkbox" name="track_inventory" value="1"
                        class="custom-control-input" @checked((bool) old('track_inventory', $product->track_inventory ?? true))>
                    <label class="custom-control-label" for="track_inventory">Track Inventory (স্টক গণনা চালু রাখুন)</label>
                </div>

                <div class="row" id="inventory_fields">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="stock_quantity">Stock Quantity (মজুদ সংখ্যা)</label>
                            <input id="stock_quantity" type="number" min="0" name="stock_quantity"
                                value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
                                class="form-control @error('stock_quantity') is-invalid @enderror">
                            @error('stock_quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="low_stock_threshold">Low-Stock Alert (কম স্টক সতর্কতা)</label>
                            <input id="low_stock_threshold" type="number" min="0" name="low_stock_threshold"
                                value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}"
                                class="form-control @error('low_stock_threshold') is-invalid @enderror">
                            @error('low_stock_threshold')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="weight_grams">Weight in Grams (ওজন - গ্রাম)</label>
                            <input id="weight_grams" type="number" min="0" name="weight_grams"
                                value="{{ old('weight_grams', $product->weight_grams ?? '') }}"
                                class="form-control @error('weight_grams') is-invalid @enderror"
                                placeholder="e.g. 350">
                            @error('weight_grams')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="custom-control custom-switch">
                    <input id="allow_backorder" type="checkbox" name="allow_backorder" value="1"
                        class="custom-control-input" @checked((bool) old('allow_backorder', $product->allow_backorder ?? false))>
                    <label class="custom-control-label" for="allow_backorder">Allow Backorders (স্টক শেষ হলেও অর্ডার গ্রহণ করুন)</label>
                </div>
            </div>
        </div>

        <div class="card card-outline card-danger" id="preorder-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-calendar-check mr-1"></i> Pre-Order Configuration (প্রি-অর্ডার কনফিগারেশন)</h3>
                <span class="badge badge-danger ml-auto">Special Feature</span>
            </div>
            <div class="card-body">
                <div class="custom-control custom-switch mb-3">
                    <input id="pre_order_enabled" type="checkbox" name="pre_order[enabled]" value="1"
                        class="custom-control-input" @checked($preOrderEnabled)>
                    <label class="custom-control-label font-weight-bold" for="pre_order_enabled">Enable Pre-Order (এই বইটির জন্য প্রি-অর্ডার চালু করুন)</label>
                </div>

                <div id="preorder-fields">
                    <div class="alert alert-light border small">
                        <i class="fas fa-info-circle text-info mr-1"></i> প্রি-অর্ডারের স্টক সাধারণ স্টক থেকে আলাদাভাবে ট্র্যাক করা হয়।
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pre-Order Status (প্রি-অর্ডার অবস্থা)</label>
                                <select name="pre_order[status]" class="form-control @error('pre_order.status') is-invalid @enderror">
                                    @foreach($preOrderStatuses as $preOrderStatus)
                                        <option value="{{ $preOrderStatus->value }}" @selected(old('pre_order.status', $preOrder?->status?->value ?? 'draft') === $preOrderStatus->value)>
                                             {{ $preOrderStatus->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pre_order.status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Starts At (শুরুর সময়)</label>
                                <input type="datetime-local" name="pre_order[starts_at]"
                                    value="{{ old('pre_order.starts_at', $preOrder?->starts_at?->format('Y-m-d\TH:i')) }}"
                                    class="form-control @error('pre_order.starts_at') is-invalid @enderror">
                                @error('pre_order.starts_at')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ends At (শেষের সময়)</label>
                                <input type="datetime-local" name="pre_order[ends_at]"
                                    value="{{ old('pre_order.ends_at', $preOrder?->ends_at?->format('Y-m-d\TH:i')) }}"
                                    class="form-control @error('pre_order.ends_at') is-invalid @enderror">
                                @error('pre_order.ends_at')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Expected Release (সম্ভাব্য প্রকাশ) <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="pre_order[expected_release_at]"
                                    value="{{ old('pre_order.expected_release_at', $preOrder?->expected_release_at?->format('Y-m-d\TH:i')) }}"
                                    class="form-control @error('pre_order.expected_release_at') is-invalid @enderror">
                                @error('pre_order.expected_release_at')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Max Pre-Order Limit (সর্বোচ্চ কোটা)</label>
                                <input type="number" min="1" name="pre_order[maximum_quantity]"
                                    value="{{ old('pre_order.maximum_quantity', $preOrder?->maximum_quantity) }}"
                                    class="form-control @error('pre_order.maximum_quantity') is-invalid @enderror" placeholder="সীমাহীন (Unlimited)">
                                @error('pre_order.maximum_quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Max Per Customer (গ্রাহক প্রতি সীমা)</label>
                                <input type="number" min="1" name="pre_order[customer_purchase_limit]"
                                    value="{{ old('pre_order.customer_purchase_limit', $preOrder?->customer_purchase_limit) }}"
                                    class="form-control @error('pre_order.customer_purchase_limit') is-invalid @enderror" placeholder="গ্লোবাল ডিফল্ট">
                                @error('pre_order.customer_purchase_limit')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold"><i class="fas fa-money-bill-wave mr-1 text-success"></i> Advance Payment Rules (অগ্রিম পেমেন্ট নিয়মাবলী)</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Payment Rule (পেমেন্ট নিয়ম)</label>
                                <select id="pre_order_payment_rule" name="pre_order[payment_rule]" class="form-control @error('pre_order.payment_rule') is-invalid @enderror">
                                    @foreach($preOrderPaymentRules as $rule)
                                        <option value="{{ $rule->value }}" @selected(old('pre_order.payment_rule', $preOrder?->payment_rule?->value ?? 'delivery_only') === $rule->value)>
                                            {{ $rule->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pre_order.payment_rule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4" data-preorder-rule="fixed_advance">
                            <div class="form-group">
                                <label>Fixed Advance (নির্দিষ্ট অগ্রিম টাকা)</label>
                                <input type="number" step="1" min="0" name="pre_order[fixed_advance_amount]"
                                    value="{{ old('pre_order.fixed_advance_amount', isset($preOrder?->fixed_advance_amount) && $preOrder->fixed_advance_amount !== null ? (int) round((float) $preOrder->fixed_advance_amount) : '') }}"
                                    class="form-control @error('pre_order.fixed_advance_amount') is-invalid @enderror"
                                    placeholder="e.g. 100">
                                @error('pre_order.fixed_advance_amount')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4" data-preorder-rule="percentage">
                            <div class="form-group">
                                <label>Advance Percentage (অগ্রিম শতকরা)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0.01" max="100" name="pre_order[advance_percentage]"
                                        value="{{ old('pre_order.advance_percentage', $preOrder?->advance_percentage) }}"
                                        class="form-control @error('pre_order.advance_percentage') is-invalid @enderror"
                                        placeholder="e.g. 25">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                                @error('pre_order.advance_percentage')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Required Delivery Charge (ডেলিভারি চার্জ)</label>
                                <input type="number" step="0.01" min="0" name="pre_order[required_delivery_charge]"
                                    value="{{ old('pre_order.required_delivery_charge', $preOrder?->required_delivery_charge) }}"
                                    class="form-control @error('pre_order.required_delivery_charge') is-invalid @enderror" placeholder="সাধারণ ডেলিভারি চার্জ">
                                @error('pre_order.required_delivery_charge')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Allow Cancellation Until (বাতিলের শেষ সময়)</label>
                                <input type="datetime-local" name="pre_order[cancellation_until]"
                                    value="{{ old('pre_order.cancellation_until', $preOrder?->cancellation_until?->format('Y-m-d\TH:i')) }}"
                                    class="form-control @error('pre_order.cancellation_until') is-invalid @enderror">
                                @error('pre_order.cancellation_until')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cancellation Fee (বাতিল ফি)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" max="100" name="pre_order[cancellation_fee_percentage]"
                                        value="{{ old('pre_order.cancellation_fee_percentage', $preOrder?->cancellation_fee_percentage ?? 0) }}"
                                        class="form-control @error('pre_order.cancellation_fee_percentage') is-invalid @enderror">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="custom-control custom-switch mb-3">
                        <input id="pre_order_allow_cancellation" type="checkbox" name="pre_order[allow_customer_cancellation]" value="1"
                            class="custom-control-input" @checked((bool) old('pre_order.allow_customer_cancellation', $preOrder?->allow_customer_cancellation ?? true))>
                        <label class="custom-control-label" for="pre_order_allow_cancellation">Allow Customer Cancellation (গ্রাহককে অর্ডার বাতিলের সুযোগ দিন)</label>
                    </div>

                    <div class="custom-control custom-switch mb-3">
                        <input type="hidden" name="pre_order[auto_convert_to_regular]" value="0">
                        <input id="pre_order_auto_convert" type="checkbox" name="pre_order[auto_convert_to_regular]" value="1"
                            class="custom-control-input" @checked((bool) old('pre_order.auto_convert_to_regular', $preOrder?->auto_convert_to_regular ?? true))>
                        <label class="custom-control-label font-weight-bold" for="pre_order_auto_convert">Auto-Switch to Regular Order (প্রি-অর্ডার শেষ বা প্রকাশের তারিখ পেরোলে অটোমেটিক সাধারণ অর্ডারে চলে যাবে)</label>
                    </div>

                    <div class="form-group mb-0">
                        <label>Customer Notice / Note (গ্রাহকদের জন্য প্রি-অর্ডার বার্তা)</label>
                        <textarea name="pre_order[customer_message]" rows="3" maxlength="2000"
                            placeholder="যেমন: বইটি আগামী ১৫ তারিখে কুরিয়ারে বুকিং হবে..."
                            class="form-control @error('pre_order.customer_message') is-invalid @enderror">{{ old('pre_order.customer_message', $preOrder?->customer_message) }}</textarea>
                        @error('pre_order.customer_message')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-search mr-1"></i> SEO Metadata (এসইও মেটাডাটা)</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="meta_title">Meta Title (এসইও শিরোনাম)</label>
                    <input id="meta_title" type="text" name="meta_title"
                        value="{{ old('meta_title', $product->meta_title ?? '') }}"
                        class="form-control @error('meta_title') is-invalid @enderror"
                        placeholder="গুগল সার্চে প্রদর্শিত বইয়ের শিরোনাম" maxlength="180">
                    @error('meta_title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group mb-0">
                    <label for="meta_description">Meta Description (এসইও বিবরণ)</label>
                    <textarea id="meta_description" name="meta_description" rows="3" maxlength="320"
                        placeholder="গুগল সার্চে প্রদর্শিত সংক্ষিপ্ত বিবরণ (১-২ লাইন)"
                        class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                    @error('meta_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-upload mr-1"></i> Publishing (প্রকাশনা স্ট্যাটাস)</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="status">Status (অবস্থা)</label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="type">Product Type (পণ্যের ধরন)</label>
                    <select id="type" name="type" class="form-control @error('type') is-invalid @enderror">
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected($selectedType === $type->value)>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="published_at">Publish Date (প্রকাশের তারিখ ও সময়)</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                        value="{{ old('published_at', isset($product) && $product->published_at ? $product->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="form-control @error('published_at') is-invalid @enderror">
                    <small class="form-text text-muted">নির্দিষ্ট তারিখ না দিলে সাথে সাথে প্রকাশ হবে।</small>
                    @error('published_at')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order (প্রদর্শন ক্রম)</label>
                    <input id="sort_order" type="number" min="0" name="sort_order"
                        value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                        class="form-control @error('sort_order') is-invalid @enderror">
                    @error('sort_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="custom-control custom-switch">
                    <input id="is_featured" type="checkbox" name="is_featured" value="1"
                        class="custom-control-input" @checked((bool) old('is_featured', $product->is_featured ?? false))>
                    <label class="custom-control-label" for="is_featured">Featured Book / Product (ফিচার্ড বই/পণ্য)</label>
                </div>
            </div>
        </div>

        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-folder mr-1"></i> Categories (ক্যাটাগরি / বিষয়)</h3></div>
            <div class="card-body">
                <div class="form-group mb-2">
                    <label for="category_ids">Select Categories (ক্যাটাগরি নির্বাচন করুন) <span class="text-danger">*</span></label>
                    <select id="category_ids" name="category_ids[]" multiple
                        class="form-control select2 @error('category_ids') is-invalid @enderror"
                        data-placeholder="এক বা একাধিক ক্যাটাগরি বেছে নিন" style="width: 100%;">
                        @foreach ($categoryOptions as $category)
                            <option value="{{ $category->id }}" @selected(in_array((string) $category->id, $selectedCategoryIds, true))>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_ids')<span class="text-danger small">{{ $message }}</span>@enderror
                    @error('category_ids.*')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                </div>

                <div class="mt-2">
                    <a href="javascript:void(0)" id="btn-toggle-quick-category" class="text-primary font-weight-bold" style="font-size: 0.9rem; text-decoration: underline;">
                        <i class="fas fa-plus-circle mr-1"></i> + Add new category (+ নতুন ক্যাটাগরি যোগ করুন)
                    </a>

                    <div id="quick-category-box" class="mt-2 p-2 border rounded bg-light d-none">
                        <div class="form-group mb-2">
                            <label for="quick_category_name" class="small mb-1 font-weight-bold">Category Name (ক্যাটাগরির নাম) <span class="text-danger">*</span></label>
                            <input type="text" id="quick_category_name" class="form-control form-control-sm" placeholder="ক্যাটাগরির নাম লিখুন" maxlength="120">
                            <span id="quick_category_error" class="text-danger small d-none mt-1"></span>
                        </div>

                        <div class="form-group mb-2">
                            <label for="quick_category_parent" class="small mb-1 font-weight-bold">— Parent category (মূল ক্যাটাগরি) —</label>
                            <select id="quick_category_parent" class="form-control form-control-sm">
                                <option value="">— Parent category (মূল ক্যাটাগরি) —</option>
                                @foreach ($categoryOptions as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" id="btn-submit-quick-category" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-1"></i> Add Category (ক্যাটাগরি যুক্ত করুন)
                            </button>
                            <button type="button" id="btn-cancel-quick-category" class="btn btn-link btn-sm text-muted p-0">
                                Cancel (বাতিল)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- AUTHORS, TRANSLATORS & PUBLISHERS --}}
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-book-reader mr-1"></i> Authors, Translators, Editors & Publishers (লেখক, অনুবাদক, সম্পাদক ও প্রকাশনী)</h3></div>
            <div class="card-body">
                
                {{-- AUTHORS --}}
                <div class="form-group mb-3">
                    <label for="author_ids">Authors (লেখক)</label>
                    <select id="author_ids" name="author_ids[]" multiple
                        class="form-control select2 @error('author_ids') is-invalid @enderror"
                        data-placeholder="এক বা একাধিক লেখক বেছে নিন" style="width: 100%;">
                        @foreach ($authorOptions ?? [] as $author)
                            <option value="{{ $author->id }}" @selected(in_array((string) $author->id, $selectedAuthorIds, true))>
                                {{ $author->name }}{{ $author->name_bn ? ' (' . $author->name_bn . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_ids')<span class="text-danger small">{{ $message }}</span>@enderror

                    <div class="mt-1">
                        <a href="javascript:void(0)" id="btn-toggle-quick-author" class="text-primary font-weight-bold small" style="text-decoration: underline;">
                            <i class="fas fa-plus-circle mr-1"></i> + Add new author (+ নতুন লেখক যোগ করুন)
                        </a>

                        <div id="quick-author-box" class="mt-2 p-2 border rounded bg-light d-none">
                            <div class="form-group mb-2">
                                <label for="quick_author_name" class="small mb-1 font-weight-bold">Author Name (লেখকের নাম) <span class="text-danger">*</span></label>
                                <input type="text" id="quick_author_name" class="form-control form-control-sm" placeholder="e.g. Humayun Ahmed বা হুমায়ূন আহমেদ" maxlength="255">
                                <span id="quick_author_error" class="text-danger small d-none mt-1"></span>
                            </div>
                            <div class="form-group mb-2">
                                <label for="quick_author_name_bn" class="small mb-1 font-weight-bold">Bangla / Alternative Name (বাংলা বা বিকল্প নাম - ঐচ্ছিক)</label>
                                <input type="text" id="quick_author_name_bn" class="form-control form-control-sm" placeholder="যেমন: হুমায়ূন আহমেদ" maxlength="255">
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" id="btn-submit-quick-author" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Author (লেখক যুক্ত করুন)
                                </button>
                                <button type="button" id="btn-cancel-quick-author" class="btn btn-link btn-sm text-muted p-0">Cancel (বাতিল)</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TRANSLATORS --}}
                <div class="form-group mb-3">
                    <label for="translator_ids">Translators (অনুবাদক)</label>
                    <select id="translator_ids" name="translator_ids[]" multiple
                        class="form-control select2 @error('translator_ids') is-invalid @enderror"
                        data-placeholder="এক বা একাধিক অনুবাদক বেছে নিন" style="width: 100%;">
                        @foreach ($translatorOptions ?? [] as $translator)
                            <option value="{{ $translator->id }}" @selected(in_array((string) $translator->id, $selectedTranslatorIds, true))>
                                {{ $translator->name }}{{ $translator->name_bn ? ' (' . $translator->name_bn . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('translator_ids')<span class="text-danger small">{{ $message }}</span>@enderror

                    <div class="mt-1">
                        <a href="javascript:void(0)" id="btn-toggle-quick-translator" class="text-primary font-weight-bold small" style="text-decoration: underline;">
                            <i class="fas fa-plus-circle mr-1"></i> + Add new translator (+ নতুন অনুবাদক যোগ করুন)
                        </a>

                        <div id="quick-translator-box" class="mt-2 p-2 border rounded bg-light d-none">
                            <div class="form-group mb-2">
                                <label for="quick_translator_name" class="small mb-1 font-weight-bold">Translator Name (অনুবাদকের নাম) <span class="text-danger">*</span></label>
                                <input type="text" id="quick_translator_name" class="form-control form-control-sm" placeholder="e.g. Onish Das Apu বা অনীশ দাস অপু" maxlength="255">
                                <span id="quick_translator_error" class="text-danger small d-none mt-1"></span>
                            </div>
                            <div class="form-group mb-2">
                                <label for="quick_translator_name_bn" class="small mb-1 font-weight-bold">Bangla / Alternative Name (বাংলা বা বিকল্প নাম - ঐচ্ছিক)</label>
                                <input type="text" id="quick_translator_name_bn" class="form-control form-control-sm" placeholder="যেমন: অনীশ দাস অপু" maxlength="255">
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" id="btn-submit-quick-translator" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Translator (অনুবাদক যুক্ত করুন)
                                </button>
                                <button type="button" id="btn-cancel-quick-translator" class="btn btn-link btn-sm text-muted p-0">Cancel (বাতিল)</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- EDITORS --}}
                <div class="form-group mb-3">
                    <label for="editor_ids">Editors (সম্পাদক)</label>
                    <select id="editor_ids" name="editor_ids[]" multiple
                        class="form-control select2 @error('editor_ids') is-invalid @enderror"
                        data-placeholder="এক বা একাধিক সম্পাদক বেছে নিন" style="width: 100%;">
                        @foreach ($editorOptions ?? [] as $editor)
                            <option value="{{ $editor->id }}" @selected(in_array((string) $editor->id, $selectedEditorIds, true))>
                                {{ $editor->name }}{{ $editor->name_bn ? ' (' . $editor->name_bn . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('editor_ids')<span class="text-danger small">{{ $message }}</span>@enderror

                    <div class="mt-1">
                        <a href="javascript:void(0)" id="btn-toggle-quick-editor" class="text-primary font-weight-bold small" style="text-decoration: underline;">
                            <i class="fas fa-plus-circle mr-1"></i> + Add new editor (+ নতুন সম্পাদক যোগ করুন)
                        </a>

                        <div id="quick-editor-box" class="mt-2 p-2 border rounded bg-light d-none">
                            <div class="form-group mb-2">
                                <label for="quick_editor_name" class="small mb-1 font-weight-bold">Editor Name (সম্পাদকের নাম) <span class="text-danger">*</span></label>
                                <input type="text" id="quick_editor_name" class="form-control form-control-sm" placeholder="e.g. Fuad Al Kibria বা ফুয়াদ আল কিবরিয়া" maxlength="255">
                                <span id="quick_editor_error" class="text-danger small d-none mt-1"></span>
                            </div>
                            <div class="form-group mb-2">
                                <label for="quick_editor_name_bn" class="small mb-1 font-weight-bold">Bangla / Alternative Name (বাংলা বা বিকল্প নাম - ঐচ্ছিক)</label>
                                <input type="text" id="quick_editor_name_bn" class="form-control form-control-sm" placeholder="যেমন: মোঃ ফুয়াদ আল কিবরিয়া" maxlength="255">
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" id="btn-submit-quick-editor" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Editor (সম্পাদক যুক্ত করুন)
                                </button>
                                <button type="button" id="btn-cancel-quick-editor" class="btn btn-link btn-sm text-muted p-0">Cancel (বাতিল)</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PUBLISHERS --}}
                <div class="form-group mb-0">
                    <label for="publisher_id">Publisher (প্রকাশনী)</label>
                    <select id="publisher_id" name="publisher_id"
                        class="form-control select2 @error('publisher_id') is-invalid @enderror"
                        data-placeholder="প্রকাশনী নির্বাচন করুন" style="width: 100%;">
                        <option value="">— Select publisher (প্রকাশনী নির্বাচন করুন) —</option>
                        @foreach ($publisherOptions ?? [] as $publisher)
                            <option value="{{ $publisher->id }}" @selected((string) $publisher->id === $selectedPublisherId)>
                                {{ $publisher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')<span class="text-danger small">{{ $message }}</span>@enderror

                    <div class="mt-1">
                        <a href="javascript:void(0)" id="btn-toggle-quick-publisher" class="text-primary font-weight-bold small" style="text-decoration: underline;">
                            <i class="fas fa-plus-circle mr-1"></i> + Add new publisher (+ নতুন প্রকাশনী যোগ করুন)
                        </a>

                        <div id="quick-publisher-box" class="mt-2 p-2 border rounded bg-light d-none">
                            <div class="form-group mb-2">
                                <label for="quick_publisher_name" class="small mb-1 font-weight-bold">Publisher Name (প্রকাশনীর নাম) <span class="text-danger">*</span></label>
                                <input type="text" id="quick_publisher_name" class="form-control form-control-sm" placeholder="প্রকাশনীর নাম লিখুন" maxlength="255">
                                <span id="quick_publisher_error" class="text-danger small d-none mt-1"></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" id="btn-submit-quick-publisher" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Publisher (প্রকাশনী যুক্ত করুন)
                                </button>
                                <button type="button" id="btn-cancel-quick-publisher" class="btn btn-link btn-sm text-muted p-0">Cancel (বাতিল)</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="card card-outline card-purple">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-images mr-1"></i> Media (বইয়ের ছবি ও গ্যালারি)</h3></div>
            <div class="card-body">

                {{-- Hidden tracker for removed image IDs --}}
                <div id="removed-images-tracker"></div>

                {{-- 1. PRIMARY COVER IMAGE SECTION --}}
                <div class="form-group mb-4 pb-3 border-bottom">
                    <label class="font-weight-bold d-block mb-2 text-dark">
                        <i class="fas fa-book-open text-purple mr-1"></i> Primary Cover Image (মূল কভার ছবি)
                    </label>

                    @php
                        $hasExistingCover = $editing && $product->primaryImage;
                    @endphp

                    {{-- Cover Preview Box (Shows current DB cover OR chosen Media/File) --}}
                    <div id="primary-cover-preview-wrapper" class="mb-2 {{ $hasExistingCover ? '' : 'd-none' }}">
                        <div class="position-relative border rounded p-2 bg-light text-center shadow-sm" style="min-height: 120px;">
                            <img id="primary-cover-preview-img"
                                 src="{{ $hasExistingCover ? $product->primaryImage->url : '' }}"
                                 alt="Cover Preview"
                                 class="img-fluid rounded"
                                 style="max-height: 160px; width: auto; object-fit: contain;">

                            <button type="button" id="btn-remove-active-cover"
                                    data-existing-id="{{ $hasExistingCover ? $product->primaryImage->id : '' }}"
                                    class="btn btn-danger btn-sm position-absolute shadow"
                                    style="top: 8px; right: 8px; border-radius: 20px; font-size: 0.75rem; padding: 4px 12px; font-weight: bold;"
                                    title="Click to remove cover image">
                                <i class="fas fa-trash-alt mr-1"></i> Remove Cover
                            </button>
                        </div>
                    </div>

                    {{-- Hidden Media Library ID for Cover --}}
                    <input type="hidden" name="media_primary_id" id="media_primary_id" value="">

                    {{-- Cover Select / Upload Buttons --}}
                    <div id="primary-cover-controls" class="{{ $hasExistingCover ? 'd-none' : '' }}">
                        <div class="d-flex align-items-center mb-2">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-block shadow-sm" id="btn-open-primary-media-picker">
                                <i class="fas fa-images mr-1"></i> Select from Media Library (মিডিয়া লাইব্রেরি)
                            </button>
                        </div>

                        <div class="custom-file">
                            <input id="primary_image" type="file" name="primary_image"
                                class="custom-file-input @error('primary_image') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp,image/avif">
                            <label class="custom-file-label text-truncate" for="primary_image">or upload from computer</label>
                        </div>
                    </div>
                    @error('primary_image')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                {{-- 2. GALLERY IMAGES SECTION --}}
                <div class="form-group mb-0">
                    <label class="font-weight-bold d-block mb-2 text-dark">
                        <i class="fas fa-photo-video text-purple mr-1"></i> Gallery Images (বইয়ের ভেতরের/অতিরিক্ত ছবি)
                    </label>

                    {{-- Unified Gallery Grid (Holds DB images + newly picked media) --}}
                    <div id="unified-gallery-grid" class="row row-cols-3 g-2 mb-2">
                        @if ($editing)
                            @php
                                $existingGallery = $product->images->where('id', '!=', $product->primaryImage?->id);
                            @endphp
                            @foreach ($existingGallery as $gImg)
                                <div class="col mb-2 gallery-item" id="gallery-item-{{ $gImg->id }}">
                                    <div class="border rounded p-1 bg-white position-relative text-center shadow-sm">
                                        <img src="{{ $gImg->url }}" alt="" class="img-fluid rounded" style="height: 75px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-danger btn-xs position-absolute js-remove-existing-gallery"
                                            data-image-id="{{ $gImg->id }}"
                                            style="top: 3px; right: 3px; border-radius: 50%; width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(0,0,0,0.3);"
                                            title="Click to remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    {{-- Add Gallery Controls --}}
                    <div class="d-flex align-items-center mb-2">
                        <button type="button" class="btn btn-outline-purple btn-sm btn-block shadow-sm" id="btn-open-gallery-media-picker" style="color: #6f42c1; border-color: #6f42c1;">
                            <i class="fas fa-photo-video mr-1"></i> Add from Media Library (মিডিয়া লাইব্রেরি)
                        </button>
                    </div>

                    <div class="custom-file">
                        <input id="gallery_images" type="file" name="gallery_images[]" multiple
                            class="custom-file-input @error('gallery_images') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp,image/avif">
                        <label class="custom-file-label text-truncate" for="gallery_images">or upload files from computer</label>
                    </div>
                    <small class="form-text text-muted">JPG, PNG, WebP বা AVIF। প্রতিটি ছবি সর্বোচ্চ ৫ মেগাবাইট।</small>
                    @error('gallery_images')<span class="text-danger small">{{ $message }}</span>@enderror
                    @error('gallery_images.*')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- SAMPLE PDF / LOOK INSIDE SECTION --}}
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-pdf mr-1 text-danger"></i> Look Inside / Sample PDF (একটু পড়ে দেখুন - স্যাম্পল PDF)
                </h3>
            </div>
            <div class="card-body">
                @php
                    $hasExistingPdf = $editing && !empty($product->sample_pdf);
                @endphp

                @if ($hasExistingPdf)
                    <div class="p-3 mb-3 border rounded bg-light d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center mb-2 mb-sm-0">
                            <i class="fas fa-file-pdf text-danger fa-2x mr-3"></i>
                            <div>
                                <span class="font-weight-bold text-dark d-block">স্যাম্পল PDF সংযুক্ত রয়েছে</span>
                                <small class="text-muted text-break">{{ basename($product->sample_pdf) }}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            @if ($product->sample_pdf_url)
                                <a href="{{ $product->sample_pdf_url }}" target="_blank" class="btn btn-outline-primary btn-sm mr-2" title="নতুন ট্যাবে প্রিভিউ দেখুন">
                                    <i class="fas fa-external-link-alt mr-1"></i> প্রিভিউ
                                </a>
                            @endif
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="remove_sample_pdf" name="remove_sample_pdf" value="1">
                                <label class="custom-control-label text-danger font-weight-bold" for="remove_sample_pdf">
                                    <i class="fas fa-trash-alt mr-1"></i> মুছে ফেলুন
                                </label>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="form-group mb-2">
                    <label for="sample_pdf" class="font-weight-bold text-dark mb-1">
                        {{ $hasExistingPdf ? 'Replace Sample PDF (নতুন PDF দিয়ে পরিবর্তন করুন)' : 'Upload Sample PDF (স্যাম্পল PDF আপলোড করুন)' }}
                    </label>
                    <div class="custom-file">
                        <input id="sample_pdf" type="file" name="sample_pdf"
                            class="custom-file-input @error('sample_pdf') is-invalid @enderror"
                            accept="application/pdf">
                        <label class="custom-file-label text-truncate" for="sample_pdf">PDF ফাইল নির্বাচন করুন (সর্বোচ্চ ৩০MB)</label>
                    </div>
                    @error('sample_pdf')<span class="text-danger small d-block mt-1">{{ $message }}</span>@enderror
                </div>

                <div class="alert alert-light border mt-2 mb-0 p-2" style="font-size: 0.82rem; line-height: 1.4;">
                    <div class="text-success font-weight-bold mb-1">
                        <i class="fas fa-shield-alt mr-1"></i> অটোমেটিক ওয়াটারমার্ক ও ডাউনলোড প্রটেকশন:
                    </div>
                    <span class="text-muted">
                        আপলোডকৃত PDF-এর প্রতিটি পাতায় <strong>Granthobazar</strong> ওয়াটারমার্ক এবং ফ্রন্টএন্ডে রাইট-ক্লিক/ডাউনলোড প্রটেকশন স্বয়ংক্রিয়ভাবে সক্রিয় থাকবে।
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <a href="{{ route('admin.products.index') }}" class="btn btn-default">
                    <i class="fas fa-times mr-1"></i> Cancel (বাতিল)
                </a>
                <button type="submit" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i>
                    {{ $editing ? 'Update Book (বই আপডেট করুন)' : 'Save Book (বই সংরক্ষণ করুন)' }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- WordPress-Style Reusable Media Picker Modal --}}
@include('admin::media.partials.picker-modal')

<style>
    /* Select2 Bootstrap 4 Theme & High-Contrast Alignment Fixes */
    .select2-container--bootstrap4 .select2-selection--single,
    .select2-container--default .select2-selection--single {
        height: calc(2.25rem + 2px) !important;
        padding: 0.375rem 0.75rem !important;
        font-size: 0.95rem !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
        color: #495057 !important;
        background-color: #fff !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered,
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0 !important;
        padding-right: 20px !important;
        color: #333333 !important;
        line-height: normal !important;
        font-size: 0.95rem !important;
    }

    .select2-container--bootstrap4 .select2-selection--single .select2-selection__placeholder,
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d !important;
    }

    .select2-single-badge {
        background-color: #007bff !important;
        border: 1px solid #0062cc !important;
        color: #ffffff !important;
        border-radius: 4px !important;
        padding: 3px 8px 3px 8px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12) !important;
        line-height: 1.3 !important;
    }

    .select2-single-badge .select2-single-badge-remove {
        color: #ffffff !important;
        font-weight: bold !important;
        margin-right: 6px !important;
        cursor: pointer !important;
        font-size: 1.05rem !important;
        line-height: 1 !important;
        opacity: 0.85 !important;
        padding-right: 5px !important;
        border-right: 1px solid rgba(255, 255, 255, 0.4) !important;
        display: inline-block !important;
    }

    .select2-single-badge .select2-single-badge-remove:hover {
        color: #ffffff !important;
        opacity: 1 !important;
        text-shadow: 0 0 3px rgba(255, 255, 255, 0.9) !important;
    }

    .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear,
    .select2-container--default .select2-selection--single .select2-selection__clear {
        display: none !important;
    }

    .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow,
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 8px !important;
        top: 0 !important;
        display: flex !important;
        align-items: center !important;
    }

    /* Select2 Multi-Select High-Contrast Badges */
    .select2-container--bootstrap4 .select2-selection--multiple,
    .select2-container--default .select2-selection--multiple {
        min-height: calc(2.25rem + 2px) !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        padding: 2px 6px !important;
        background-color: #fff !important;
    }

    .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice,
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #007bff !important;
        border: 1px solid #0062cc !important;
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
        font-size: 0.92rem !important;
        color: #212529 !important;
    }

    .select2-container--bootstrap4 .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #007bff !important;
        color: #ffffff !important;
    }

    .select2-container--bootstrap4 .select2-results__option[aria-selected="true"],
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #e9ecef !important;
        color: #1e293b !important;
        font-weight: 600 !important;
    }
</style>
