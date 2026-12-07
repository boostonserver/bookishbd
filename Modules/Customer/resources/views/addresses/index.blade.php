@extends('customer::layouts.app')

@section('title', 'আমার সংরক্ষিত ঠিকানা (Addresses)')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">ডেলিভারি তথ্য</span>
            <h1 class="customer-page-title">সংরক্ষিত ঠিকানাসমূহ</h1>
            <p class="customer-page-subtitle">বই সহজে ডেলিভারি পাওয়ার জন্য আপনার সঠিক ঠিকানা সংরক্ষণ ও পরিচালনা করুন।</p>
        </div>
        <div class="customer-page-meta"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>{{ $addresses->count() }} টি ঠিকানা সংরক্ষিত</span></div>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <div class="row">
        <div class="col-xl-5">
            <section class="customer-card customer-card--sticky">
                <header class="customer-card__header">
                    <div><span class="customer-card__eyebrow">নতুন ডেলিভারি লোকেশন</span><h3><i class="fas fa-plus-circle" aria-hidden="true"></i> নতুন ঠিকানা যোগ করুন</h3></div>
                </header>
                <div class="customer-card__body">
                    <form method="POST" action="{{ route('customer.addresses.store') }}" data-customer-form>
                        @csrf
                        @include('customer::addresses.partials.fields', ['address' => null, 'prefix' => 'new'])
                        <div class="customer-form-actions">
                            <button type="submit" class="customer-btn customer-btn--primary customer-btn--block" data-submit-button data-loading-text="ঠিকানা সংরক্ষণ হচ্ছে...">
                                <span data-submit-label><i class="fas fa-save" aria-hidden="true"></i> ঠিকানা সংরক্ষণ করুন</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-xl-7">
            <div class="customer-address-list">
                @forelse ($addresses as $address)
                    <article class="customer-address-card {{ $address->is_default ? 'customer-address-card--default' : '' }}">
                        <header class="customer-address-card__header">
                            <div>
                                <span class="customer-address-card__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                                <div>
                                    <div class="customer-address-card__title-row">
                                        <h3>{{ $address->label }}</h3>
                                        @if ($address->is_default)<span class="customer-status customer-status--active">ডিফল্ট</span>@endif
                                    </div>
                                    <span>{{ $address->recipient_name }} · {{ $address->phone }}</span>
                                </div>
                            </div>
                            <button type="button" class="customer-btn customer-btn--sm customer-btn--outline" data-address-toggle="address-editor-{{ $address->getKey() }}" aria-expanded="{{ old('_address_context') === 'address-'.$address->getKey() ? 'true' : 'false' }}">
                                <i class="fas fa-edit" aria-hidden="true"></i> সম্পাদনা
                            </button>
                        </header>

                        <div class="customer-address-card__body">
                            <address>
                                {{ $address->address_line_1 }}
                                @if ($address->address_line_2)<br>{{ $address->address_line_2 }}@endif
                                <br>
                                {{ collect([$address->area, $address->district, $address->postcode])->filter()->implode(', ') }}
                                <br>{{ strtoupper($address->country) }}
                            </address>
                        </div>

                        <div id="address-editor-{{ $address->getKey() }}" class="customer-address-editor" @if (old('_address_context') !== 'address-'.$address->getKey()) hidden @endif>
                            <form method="POST" action="{{ route('customer.addresses.update', $address) }}" data-customer-form>
                                @csrf
                                @method('PUT')
                                @include('customer::addresses.partials.fields', ['address' => $address, 'prefix' => 'address-'.$address->getKey()])
                                <div class="customer-form-actions customer-form-actions--split">
                                    <button type="submit" class="customer-btn customer-btn--primary" data-submit-button data-loading-text="আপডেট হচ্ছে..."><span data-submit-label><i class="fas fa-save" aria-hidden="true"></i> আপডেট সম্পন্ন করুন</span></button>
                                    <button type="button" class="customer-btn customer-btn--outline" data-address-toggle="address-editor-{{ $address->getKey() }}" aria-expanded="true">বাতিল</button>
                                </div>
                            </form>
                        </div>

                        <footer class="customer-address-card__footer">
                            <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}" data-confirm-form data-confirm-message="আপনি কি এই ঠিকানাটি স্থায়ীভাবে মুছে ফেলতে চান?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="customer-link-button customer-link-button--danger"><i class="fas fa-trash-alt" aria-hidden="true"></i> ঠিকানা মুছুন</button>
                            </form>
                        </footer>
                    </article>
                @empty
                    <div class="customer-empty-state">
                        <span class="customer-empty-state__icon"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span>
                        <h3>কোনো সংরক্ষিত ঠিকানা নেই</h3>
                        <p>নতুন ডেলিভারি ঠিকানা যোগ করতে বাম পাশের ফর্মটি পূরণ করুন।</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@stop
