<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <!-- Clean Context Header Badge -->
        <div class="card shadow-sm border-0 mb-3 bg-white">
            <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <span class="text-muted small d-block">আপনি এডিট করছেন:</span>
                    <h5 class="mb-0 font-weight-bold text-dark">
                        <i class="fas fa-map-marker-alt text-primary mr-1"></i> {{ $rule->zone_name ?: 'জোন রেট' }} 
                        <span class="text-muted mx-1">·</span> 
                        <span class="text-success">{{ $rule->method_name ?: 'ডেলিভারি মেথড' }}</span>
                    </h5>
                </div>
                <div>
                    <input type="hidden" name="is_active" value="0">
                    <div class="custom-control custom-switch custom-switch-md">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $rule->exists ? $rule->is_active : true))>
                        <label class="custom-control-label font-weight-bold" for="is_active" style="cursor: pointer;">
                            {{ old('is_active', $rule->exists ? $rule->is_active : true) ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Inactive)' }}
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Primary Rate Inputs -->
        <div class="card card-outline card-primary shadow-sm mb-3">
            <div class="card-header bg-white py-2.5">
                <h4 class="card-title font-weight-bold text-dark mb-0" style="font-size: 16px;">
                    <i class="fas fa-coins text-warning mr-2"></i> ডেলিভারি চার্জ নির্ধারণ (টাকায়)
                </h4>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <!-- Base Charge (1st KG) -->
                    <div class="col-md-6 mb-3">
                        <label for="base_charge" class="font-weight-bold text-dark" style="font-size: 15px;">
                            ১. ১ম ১ কেজির ডেলিভারি চার্জ <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg mt-1">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold bg-light">৳</span>
                            </div>
                            <input id="base_charge" type="number" step="1" min="0" name="base_charge" value="{{ old('base_charge', isset($rule->base_charge) ? (int) round((float) $rule->base_charge) : 80) }}" class="form-control font-weight-bold font-mono @error('base_charge') is-invalid @enderror" required style="font-size: 20px;">
                            @error('base_charge')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <small class="form-text text-muted mt-1">
                            ১ম ১ কেজি (১০০০ গ্রাম) বইয়ের জন্য মোট ডেলিভারি চার্জ।
                        </small>
                    </div>

                    <!-- Incremental Charge per KG -->
                    <div class="col-md-6 mb-3">
                        <label for="incremental_charge_per_kg" class="font-weight-bold text-dark" style="font-size: 15px;">
                            ২. পরবর্তী প্রতি অতিরিক্ত কেজির চার্জ <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg mt-1">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold bg-light">+ ৳</span>
                            </div>
                            <input id="incremental_charge_per_kg" type="number" step="1" min="0" name="incremental_charge_per_kg" value="{{ old('incremental_charge_per_kg', isset($rule->incremental_charge_per_kg) ? (int) round((float) $rule->incremental_charge_per_kg) : 20) }}" class="form-control font-weight-bold font-mono @error('incremental_charge_per_kg') is-invalid @enderror" required style="font-size: 20px;">
                            @error('incremental_charge_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <small class="form-text text-muted mt-1">
                            ১ কেজির পর প্রতি অতিরিক্ত ১ কেজিতে কত টাকা বাড়বে।
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collapsible Advanced Settings (Optional) -->
        <div class="card shadow-none border mb-3">
            <div class="card-header bg-light py-2" id="headingAdvanced" style="cursor: pointer;" data-toggle="collapse" data-target="#collapseAdvanced" aria-expanded="false" aria-controls="collapseAdvanced">
                <h6 class="mb-0 font-weight-bold text-muted d-flex justify-content-between align-items-center" style="font-size: 13px;">
                    <span><i class="fas fa-cog mr-1.5 text-secondary"></i> উন্নত সেটিংস (Advanced Settings - ঐচ্ছিক)</span>
                    <i class="fas fa-chevron-down text-muted"></i>
                </h6>
            </div>
            <div id="collapseAdvanced" class="collapse" aria-labelledby="headingAdvanced">
                <div class="card-body bg-white p-3">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label for="zone_name" class="small font-weight-bold text-muted">জোনের শিরোনাম</label>
                            <input id="zone_name" name="zone_name" value="{{ old('zone_name', $rule->zone_name ?: 'Inside Dhaka') }}" class="form-control form-control-sm" required maxlength="120">
                            <input type="hidden" name="zone_code" value="{{ old('zone_code', $rule->zone_code ?: 'inside_dhaka') }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="method_name" class="small font-weight-bold text-muted">মাধ্যমের শিরোনাম</label>
                            <input id="method_name" name="method_name" value="{{ old('method_name', $rule->method_name ?: 'Home Delivery') }}" class="form-control form-control-sm" required maxlength="120">
                            <input type="hidden" name="shipping_method" value="{{ old('shipping_method', $rule->shipping_method ?: 'home_delivery') }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="base_weight_grams" class="small font-weight-bold text-muted">ডিফল্ট বেস ওজন (গ্রামে)</label>
                            <input id="base_weight_grams" type="number" min="100" max="100000" name="base_weight_grams" value="{{ old('base_weight_grams', $rule->base_weight_grams ?? 1000) }}" class="form-control form-control-sm" required>
                            <small class="text-muted">ডিফল্ট ১০০০ গ্রাম = ১ কেজি</small>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="sort_order" class="small font-weight-bold text-muted">প্রদর্শন ক্রম (Sort Order)</label>
                            <input id="sort_order" type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $rule->sort_order ?? 0) }}" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($rule->zone_code !== 'dhaka_sub_area')
            <input type="hidden" name="sub_areas" value="">
        @endif
    </div>
</div>
