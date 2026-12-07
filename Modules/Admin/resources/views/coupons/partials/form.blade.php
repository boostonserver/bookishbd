@php
    $typeValue = old('type', $coupon->type->value ?? 'percentage');
    $targetTypeValue = old('target_type', $coupon->target_type ?? 'all');
    $selectedCategoryIds = (array) old('target_ids', $coupon->target_type === 'category' ? ($coupon->target_ids ?? []) : []);
    $selectedProductIds = (array) old('target_ids', $coupon->target_type === 'product' ? ($coupon->target_ids ?? []) : []);
    $customerEmails = (array) old('customer_emails', $coupon->customer_emails ?? []);
    $customerPhones = (array) old('customer_phones', $coupon->customer_phones ?? []);
@endphp

<div class="row">
    {{-- Left Main Column --}}
    <div class="col-xl-8 col-lg-7">
        {{-- Card 1: Basic Information --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-ticket-alt text-primary mr-1"></i> Coupon Details (কুপনের সাধারণ তথ্য)
                </h6>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="code" class="font-weight-bold">
                        Coupon Code (কুপন কোড) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" 
                               class="form-control font-mono text-uppercase font-weight-bold @error('code') is-invalid @enderror" 
                               placeholder="যেমন: EID2026, BOOK15, WELCOME" required maxlength="64" style="letter-spacing: 1px;">
                        <div class="input-group-append">
                            <button type="button" id="btn-generate-code" class="btn btn-outline-secondary">
                                <i class="fas fa-magic mr-1"></i> Generate Code
                            </button>
                        </div>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <small class="form-text text-muted">গ্রাহক চেকআউট পেজে এই কোডটি লিখে ডিসকাউন্ট পাবেন (ইংরেজি অক্ষর ও সংখ্যা)।</small>
                </div>

                <div class="form-group mb-3">
                    <label for="name" class="font-weight-bold">Coupon Name / Campaign Title (ক্যাম্পেইনের নাম)</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $coupon->name) }}" 
                           class="form-control @error('name') is-invalid @enderror" 
                           placeholder="যেমন: অমর একুশে বইমেলা বিশেষ কুপন">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="description" class="font-weight-bold">Description / Terms (বিবরণ ও শর্তাবলী)</label>
                    <textarea name="description" id="description" rows="3" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="কুপনের প্রয়োজনীয় শর্ত বা বিশেষ কোনো বার্তা লিখুন...">{{ old('description', $coupon->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Card 2: Discount & Spending Rules --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-coins text-success mr-1"></i> Discount & Spend Limits (ডিসকাউন্ট ও খরচের সীমা)
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="type" class="font-weight-bold">Discount Type (ডিসকাউন্ট টাইপ) <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-control custom-select @error('type') is-invalid @enderror" required>
                            <option value="percentage" {{ $typeValue === 'percentage' ? 'selected' : '' }}>Percentage discount (%) - শতকরা ছাড়</option>
                            <option value="fixed_cart" {{ $typeValue === 'fixed_cart' ? 'selected' : '' }}>Fixed cart discount (৳) - নির্দিষ্ট নগদ ছাড়</option>
                            <option value="free_shipping" {{ $typeValue === 'free_shipping' ? 'selected' : '' }}>Free shipping (৳০ ডেলিভারি চার্জ)</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3" id="amount-group">
                        <label for="amount" class="font-weight-bold">
                            <span id="amount-label">Discount Value (ছাড়ের পরিমাণ)</span> <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" step="1" min="0" name="amount" id="amount" 
                                   value="{{ old('amount', isset($coupon->amount) && $coupon->amount !== null ? (int) round((float) $coupon->amount) : '') }}" 
                                   class="form-control @error('amount') is-invalid @enderror">
                            <div class="input-group-append">
                                <span class="input-group-text font-weight-bold" id="amount-addon">%</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row" id="max-discount-row">
                    <div class="col-md-12 mb-3">
                        <label for="max_discount_amount" class="font-weight-bold">
                            Maximum Discount Cap (সর্বোচ্চ কত টাকা পর্যন্ত ছাড় মিলবে?)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">৳</span>
                            </div>
                            <input type="number" step="1" min="0" name="max_discount_amount" id="max_discount_amount" 
                                   value="{{ old('max_discount_amount', isset($coupon->max_discount_amount) && $coupon->max_discount_amount !== null ? (int) round((float) $coupon->max_discount_amount) : '') }}" 
                                   class="form-control @error('max_discount_amount') is-invalid @enderror" 
                                   placeholder="ফাঁকা রাখলে কোনো ঊর্ধ্বসীমা থাকবে না (আনলিমিটেড)">
                            @error('max_discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="form-text text-muted">শতকরা ছাড়ের ক্ষেত্রে যেমন: ২০% ছাড় কিন্তু সর্বোচ্চ ৳২০০ টাকা।</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="min_spend" class="font-weight-bold">Minimum Spend (সর্বনিম্ন অর্ডারের পরিমাণ)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">৳</span>
                            </div>
                            <input type="number" step="1" min="0" name="min_spend" id="min_spend" 
                                   value="{{ old('min_spend', isset($coupon->min_spend) && $coupon->min_spend !== null ? (int) round((float) $coupon->min_spend) : '') }}" 
                                   class="form-control @error('min_spend') is-invalid @enderror" 
                                   placeholder="যেমন: ৫০০">
                            @error('min_spend')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="form-text text-muted">প্রযোজ্য বইয়ের মোট মূল্য কমপক্ষে এত টাকা হতে হবে।</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="max_spend" class="font-weight-bold">Maximum Spend (সর্বোচ্চ অর্ডারের পরিমাণ)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">৳</span>
                            </div>
                            <input type="number" step="1" min="0" name="max_spend" id="max_spend" 
                                   value="{{ old('max_spend', isset($coupon->max_spend) && $coupon->max_spend !== null ? (int) round((float) $coupon->max_spend) : '') }}" 
                                   class="form-control @error('max_spend') is-invalid @enderror" 
                                   placeholder="ঐচ্ছিক">
                            @error('max_spend')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="form-text text-muted">অর্ডারের পরিমাণ এর চেয়ে বেশি হলে কুপন প্রযোজ্য হবে না।</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Dynamic Stacking Controls (All Default OFF) --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-layer-group text-warning mr-1"></i> Offer Stacking & Rules (অফারের সাথে সমন্বয় - ডিফল্ট বন্ধ)
                </h6>
                <span class="badge badge-light border text-muted">Dynamic Controls</span>
            </div>
            <div class="card-body">
                <div class="alert alert-light border p-3 mb-3 text-muted" style="font-size: 12px;">
                    <i class="fas fa-info-circle text-primary mr-1"></i> <strong>ক্লায়েন্ট পলিসি অনুযায়ী নিচের প্রতিটি নিয়ম ডিফল্টভাবে বন্ধ (OFF) রাখা হয়েছে।</strong> আপনি প্রয়োজন অনুযায়ী যেকোনো নিয়ম অন করতে পারবেন।
                </div>

                {{-- Toggle 1: exclude_sale_items --}}
                <div class="custom-control custom-switch mb-3 p-2 rounded" style="background: #fdfdfd; border: 1px solid #f1f3f5;">
                    <input type="checkbox" class="custom-control-input" id="exclude_sale_items" name="exclude_sale_items" value="1" 
                           {{ old('exclude_sale_items', $coupon->exclude_sale_items) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="exclude_sale_items" style="cursor: pointer;">
                        Exclude Sale Items (ছাড় চলা বইয়ে অতিরিক্ত কুপন ডিসকাউন্ট বাদ দিন)
                    </label>
                    <p class="text-muted mb-0 small pl-1 mt-1">
                        এটি অন রাখলে যেসব বইতে ইতিমধ্যে স্পেশাল ক্যাম্পেইন অফার বা পাবলিশার ডিসকাউন্ট চলছে, সেগুলোতে কোনো কুপন ছাড় মিলবে না।
                    </p>
                </div>

                {{-- Toggle 2: allow_on_combos --}}
                <div class="custom-control custom-switch mb-3 p-2 rounded" style="background: #fdfdfd; border: 1px solid #f1f3f5;">
                    <input type="checkbox" class="custom-control-input" id="allow_on_combos" name="allow_on_combos" value="1" 
                           {{ old('allow_on_combos', $coupon->allow_on_combos) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="allow_on_combos" style="cursor: pointer;">
                        Allow on Combo Offers (কম্বো অফার বান্ডেলে কুপন প্রযোজ্য করুন)
                    </label>
                    <p class="text-muted mb-0 small pl-1 mt-1">
                        ডিফল্টভাবে বন্ধ। সক্রিয় করলে গ্রাহক কম্বো অফার থাকা কার্টেও কুপন ছাড় গ্রহণ করতে পারবেন।
                    </p>
                </div>

                {{-- Toggle 3: allow_on_preorders --}}
                <div class="custom-control custom-switch mb-3 p-2 rounded" style="background: #fdfdfd; border: 1px solid #f1f3f5;">
                    <input type="checkbox" class="custom-control-input" id="allow_on_preorders" name="allow_on_preorders" value="1" 
                           {{ old('allow_on_preorders', $coupon->allow_on_preorders) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="allow_on_preorders" style="cursor: pointer;">
                        Allow on Pre-Order Books (প্রি-অর্ডারের বইয়ে কুপন প্রযোজ্য করুন)
                    </label>
                    <p class="text-muted mb-0 small pl-1 mt-1">
                        ডিফল্টভাবে বন্ধ। সক্রিয় করলে প্রি-অর্ডারে থাকা বইগুলোর ওপরও কুপন ডিসকাউন্ট কার্যকর হবে।
                    </p>
                </div>

                {{-- Toggle 4: individual_use_only --}}
                <div class="custom-control custom-switch p-2 rounded" style="background: #fdfdfd; border: 1px solid #f1f3f5;">
                    <input type="checkbox" class="custom-control-input" id="individual_use_only" name="individual_use_only" value="1" 
                           {{ old('individual_use_only', $coupon->individual_use_only) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="individual_use_only" style="cursor: pointer;">
                        Individual Use Only (শুধুমাত্র একক ব্যবহার)
                    </label>
                    <p class="text-muted mb-0 small pl-1 mt-1">
                        এই কুপনটি অন্য কোনো কুপনের সাথে যুক্ত করা যাবে না।
                    </p>
                </div>
            </div>
        </div>

        {{-- Card 4: Targeting --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-crosshairs text-danger mr-1"></i> Targeting & Eligibility (লক্ষ্যমাত্রা ও প্রযোজ্যতা)
                </h6>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label class="font-weight-bold d-block">Applies To (কুপনটি কাদের জন্য প্রযোজ্য?):</label>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="target_all" name="target_type" value="all" class="custom-control-input" 
                               {{ $targetTypeValue === 'all' ? 'checked' : '' }}>
                        <label class="custom-control-label" for="target_all">Storewide (সকল বইয়ে)</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="target_category" name="target_type" value="category" class="custom-control-input" 
                               {{ $targetTypeValue === 'category' ? 'checked' : '' }}>
                        <label class="custom-control-label" for="target_category">Specific Categories (নির্দিষ্ট ক্যাটাগরি)</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="target_product" name="target_type" value="product" class="custom-control-input" 
                               {{ $targetTypeValue === 'product' ? 'checked' : '' }}>
                        <label class="custom-control-label" for="target_product">Specific Books (নির্দিষ্ট বই)</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="target_customer" name="target_type" value="customer" class="custom-control-input" 
                               {{ $targetTypeValue === 'customer' ? 'checked' : '' }}>
                        <label class="custom-control-label" for="target_customer">Specific Customers (নির্দিষ্ট গ্রাহক)</label>
                    </div>
                </div>

                {{-- Category Targeting Container --}}
                <div id="target-category-container" class="target-container {{ $targetTypeValue === 'category' ? '' : 'd-none' }}">
                    <div class="form-group mb-0">
                        <label for="target_category_ids" class="font-weight-bold">Select Eligible Categories (ক্যাটাগরি নির্বাচন করুন):</label>
                        <select name="target_ids[]" id="target_category_ids" class="form-control select2" multiple="multiple" style="width: 100%;">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategoryIds) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">নির্বাচিত ক্যাটাগরির বই কার্টে থাকলে কেবল তখনই এই কুপন কার্যকর হবে।</small>
                    </div>
                </div>

                {{-- Product Targeting Container --}}
                <div id="target-product-container" class="target-container {{ $targetTypeValue === 'product' ? '' : 'd-none' }}">
                    <div class="form-group mb-0">
                        <label for="target_product_ids" class="font-weight-bold">Search & Select Eligible Books (বই নির্বাচন করুন):</label>
                        <select name="target_ids[]" id="target_product_ids" class="form-control select2-ajax-products" multiple="multiple" style="width: 100%;">
                            @foreach($selectedProducts as $prod)
                                <option value="{{ $prod->id }}" selected>
                                    {{ $prod->name }} (৳{{ number_format((float) $prod->price, 0) }})
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">টাইপ করে বইয়ের নাম বা SKU দিয়ে খুঁজুন এবং নির্বাচন করুন।</small>
                    </div>
                </div>

                {{-- Customer Targeting Container --}}
                <div id="target-customer-container" class="target-container {{ $targetTypeValue === 'customer' ? '' : 'd-none' }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_emails" class="font-weight-bold">Customer Emails (গ্রাহকদের ইমেইল):</label>
                            <textarea name="customer_emails" id="customer_emails" rows="3" class="form-control" 
                                      placeholder="প্রতি লাইনে একটি করে ইমেইল বা কমা দিয়ে লিখুন...">{{ implode("\n", $customerEmails) }}</textarea>
                            <small class="form-text text-muted">যেমন: user@example.com</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="customer_phones" class="font-weight-bold">Customer Phone Numbers (মোবাইল নম্বর):</label>
                            <textarea name="customer_phones" id="customer_phones" rows="3" class="form-control" 
                                      placeholder="প্রতি লাইনে একটি করে ফোন নম্বর লিখুন...">{{ implode("\n", $customerPhones) }}</textarea>
                            <small class="form-text text-muted">যেমন: 01711000000</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Sidebar Column --}}
    <div class="col-xl-4 col-lg-5">
        {{-- Card: Publishing & Status --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-toggle-on text-primary mr-1"></i> Coupon Status (অবস্থা)
                </h6>
            </div>
            <div class="card-body">
                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-success" for="is_active" style="cursor: pointer;">
                        Active (কুপনটি সক্রিয় রাখুন)
                    </label>
                </div>
                <small class="text-muted d-block mb-3">সক্রিয় না থাকলে গ্রাহক এই কুপনটি ব্যবহার করতে পারবেন না।</small>

                <hr>

                <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                    <i class="fas fa-save mr-1"></i> {{ $submitLabel ?? 'Save Coupon' }}
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                    Cancel (বাতিল)
                </a>
            </div>
        </div>

        {{-- Card: Usage Limits --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-users-cog text-info mr-1"></i> Usage Limits (ব্যবহারের সীমা)
                </h6>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="usage_limit_total" class="font-weight-bold">Usage limit across store (সর্বমোট ব্যবহার সীমা)</label>
                    <input type="number" min="1" step="1" name="usage_limit_total" id="usage_limit_total" 
                           value="{{ old('usage_limit_total', $coupon->usage_limit_total) }}" 
                           class="form-control" placeholder="যেমন: ১০০ (ফাঁকা রাখলে আনলিমিটেড)">
                    <small class="form-text text-muted">পুরো স্টোরে মোট কতবার এই কুপন ব্যবহার করা যাবে।</small>
                </div>

                <div class="form-group mb-0">
                    <label for="usage_limit_per_user" class="font-weight-bold">Usage limit per user (গ্রাহকপ্রতি ব্যবহার সীমা)</label>
                    <input type="number" min="1" step="1" name="usage_limit_per_user" id="usage_limit_per_user" 
                           value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user ?? 1) }}" 
                           class="form-control" placeholder="যেমন: ১ (ডিফল্ট ১ বার)">
                    <small class="form-text text-muted">একজন গ্রাহক (ইমেইল/ফোন অনুযায়ী) সর্বোচ্চ কতবার ব্যবহার করতে পারবেন।</small>
                </div>
            </div>
        </div>

        {{-- Card: Dates & Expiry --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-calendar-alt text-danger mr-1"></i> Schedule & Validity (মেয়াদ ও সময়সূচী)
                </h6>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="starts_at" class="font-weight-bold">Start Date (শুরুর তারিখ)</label>
                    <input type="datetime-local" name="starts_at" id="starts_at" 
                           value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}" 
                           class="form-control">
                    <small class="form-text text-muted">ফাঁকা রাখলে তৈরির সাথে সাথেই কার্যকর হবে।</small>
                </div>

                <div class="form-group mb-0">
                    <label for="expires_at" class="font-weight-bold">Expiry Date (মেয়াদ শেষ হওয়ার তারিখ)</label>
                    <input type="datetime-local" name="expires_at" id="expires_at" 
                           value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}" 
                           class="form-control">
                    <small class="form-text text-muted">ফাঁকা রাখলে কুপনের কোনো মেয়াদ শেষ হবে না।</small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('admin_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize standard Select2
        if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
            $('.select2').select2({
                placeholder: '-- নির্বাচন করুন --',
                allowClear: true
            });

            // Initialize AJAX Select2 for Products
            $('.select2-ajax-products').select2({
                placeholder: 'বইয়ের নাম বা SKU লিখে খুঁজুন...',
                minimumInputLength: 2,
                ajax: {
                    url: '{{ route('admin.coupons.product-options') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return { q: params.term };
                    },
                    processResults: function(data) {
                        return { results: data.results };
                    },
                    cache: true
                }
            });
        }

        // Generate Random Coupon Code Button
        const btnGenerate = document.getElementById('btn-generate-code');
        const codeInput = document.getElementById('code');
        if (btnGenerate && codeInput) {
            btnGenerate.addEventListener('click', function() {
                const prefixes = ['SAVE', 'BOOK', 'SPECIAL', 'DEAL', 'BD'];
                const prefix = prefixes[Math.floor(Math.random() * prefixes.length)];
                const randomNum = Math.floor(10 + Math.random() * 90);
                const randomLetters = Math.random().toString(36).substring(2, 5).toUpperCase();
                codeInput.value = `${prefix}${randomNum}${randomLetters}`;
                codeInput.focus();
            });
        }

        // Discount Type Dynamic Switcher
        const typeSelect = document.getElementById('type');
        const amountGroup = document.getElementById('amount-group');
        const amountAddon = document.getElementById('amount-addon');
        const amountLabel = document.getElementById('amount-label');
        const maxDiscountRow = document.getElementById('max-discount-row');

        function updateDiscountTypeUI() {
            const val = typeSelect.value;
            if (val === 'percentage') {
                amountGroup.classList.remove('d-none');
                amountAddon.textContent = '%';
                amountLabel.textContent = 'Discount Percentage (ছাড়ের শতকরা হার)';
                if (maxDiscountRow) maxDiscountRow.classList.remove('d-none');
            } else if (val === 'fixed_cart') {
                amountGroup.classList.remove('d-none');
                amountAddon.textContent = '৳';
                amountLabel.textContent = 'Discount Amount (ছাড়ের পরিমাণ ৳)';
                if (maxDiscountRow) maxDiscountRow.classList.add('d-none');
            } else if (val === 'free_shipping') {
                amountGroup.classList.add('d-none');
                if (maxDiscountRow) maxDiscountRow.classList.add('d-none');
            }
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', updateDiscountTypeUI);
            updateDiscountTypeUI();
        }

        // Targeting Radio Dynamic Switcher
        const targetRadios = document.querySelectorAll('input[name="target_type"]');
        const catContainer = document.getElementById('target-category-container');
        const prodContainer = document.getElementById('target-product-container');
        const custContainer = document.getElementById('target-customer-container');

        function updateTargetUI() {
            const selected = document.querySelector('input[name="target_type"]:checked')?.value || 'all';
            if (catContainer) catContainer.classList.toggle('d-none', selected !== 'category');
            if (prodContainer) prodContainer.classList.toggle('d-none', selected !== 'product');
            if (custContainer) custContainer.classList.toggle('d-none', selected !== 'customer');
        }

        targetRadios.forEach(r => r.addEventListener('change', updateTargetUI));
    });
</script>
@endpush
