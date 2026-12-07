@php
    $hasMatchingOldInput = old('_address_context') === $prefix;
    $fieldValue = static fn (string $field, mixed $fallback = null): mixed => $hasMatchingOldInput
        ? old($field, $address?->{$field} ?? $fallback)
        : ($address?->{$field} ?? $fallback);
@endphp

<input type="hidden" name="_address_context" value="{{ $prefix }}">

<div class="row">
    <div class="col-md-5">
        <div class="customer-field">
            <label for="{{ $prefix }}-label">ঠিকানার নাম <span class="customer-required">*</span></label>
            <input id="{{ $prefix }}-label" type="text" name="label" value="{{ $fieldValue('label') }}" class="customer-control @error('label') is-invalid @enderror" maxlength="50" placeholder="যেমন: বাসা বা অফিস" required>
            @error('label')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="col-md-7">
        <div class="customer-field">
            <label for="{{ $prefix }}-recipient-name">প্রাপকের নাম <span class="customer-required">*</span></label>
            <input id="{{ $prefix }}-recipient-name" type="text" name="recipient_name" value="{{ $fieldValue('recipient_name') }}" class="customer-control @error('recipient_name') is-invalid @enderror" maxlength="120" autocomplete="name" placeholder="যিনি বই গ্রহণ করবেন" required>
            @error('recipient_name')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<div class="customer-field">
    <label for="{{ $prefix }}-phone">মোবাইল নম্বর <span class="customer-required">*</span></label>
    <input id="{{ $prefix }}-phone" type="tel" name="phone" value="{{ $fieldValue('phone') }}" class="customer-control @error('phone') is-invalid @enderror" maxlength="30" autocomplete="tel" inputmode="tel" placeholder="01XXXXXXXXX" required>
    @error('phone')<span class="customer-field__error">{{ $message }}</span>@enderror
</div>

<div class="customer-field">
    <label for="{{ $prefix }}-address-line-1">পূর্ণ ঠিকানা <span class="customer-required">*</span></label>
    <input id="{{ $prefix }}-address-line-1" type="text" name="address_line_1" value="{{ $fieldValue('address_line_1') }}" class="customer-control @error('address_line_1') is-invalid @enderror" maxlength="255" autocomplete="address-line1" placeholder="বাড়ি নং, রোড নং, এলাকা ইত্যাদি" required>
    @error('address_line_1')<span class="customer-field__error">{{ $message }}</span>@enderror
</div>

<div class="customer-field">
    <label for="{{ $prefix }}-address-line-2">অতিরিক্ত নির্দেশনা (ঐচ্ছিক)</label>
    <input id="{{ $prefix }}-address-line-2" type="text" name="address_line_2" value="{{ $fieldValue('address_line_2') }}" class="customer-control @error('address_line_2') is-invalid @enderror" maxlength="255" autocomplete="address-line2" placeholder="কাছের ল্যান্ডমার্ক বা বিশেষ কোনো তথ্য">
    @error('address_line_2')<span class="customer-field__error">{{ $message }}</span>@enderror
</div>

<div class="row">
    <div class="col-md-5">
        <div class="customer-field">
            <label for="{{ $prefix }}-area">থানা / উপজেলা</label>
            <input id="{{ $prefix }}-area" type="text" name="area" value="{{ $fieldValue('area') }}" class="customer-control @error('area') is-invalid @enderror" maxlength="120" placeholder="যেমন: ধানমন্ডি">
            @error('area')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="customer-field">
            <label for="{{ $prefix }}-district">জেলা <span class="customer-required">*</span></label>
            <input id="{{ $prefix }}-district" type="text" name="district" value="{{ $fieldValue('district') }}" class="customer-control @error('district') is-invalid @enderror" maxlength="120" autocomplete="address-level2" placeholder="যেমন: ঢাকা" required>
            @error('district')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="customer-field">
            <label for="{{ $prefix }}-postcode">পোস্টকোড</label>
            <input id="{{ $prefix }}-postcode" type="text" name="postcode" value="{{ $fieldValue('postcode') }}" class="customer-control @error('postcode') is-invalid @enderror" maxlength="20" autocomplete="postal-code" placeholder="যেমন: ১২০৫">
            @error('postcode')<span class="customer-field__error">{{ $message }}</span>@enderror
        </div>
    </div>
</div>

<input type="hidden" name="country" value="BD">
<input type="hidden" name="is_default" value="0">
<label class="customer-switch">
    <input type="checkbox" name="is_default" value="1" @checked((bool) $fieldValue('is_default', false))>
    <span class="customer-switch__track" aria-hidden="true"><span></span></span>
    <span><strong>ডিফল্ট ঠিকানা হিসেবে ব্যবহার করুন</strong><small>ভবিষ্যতের বই অর্ডারের সময় স্বয়ংক্রিয়ভাবে এই ঠিকানা নির্বাচিত থাকবে।</small></span>
</label>
