@extends('admin::layouts.app')

@section('title', 'Create Special Offer (নতুন স্পেশাল অফার তৈরি করুন)')
@section('plugins.Select2', true)

@push('admin_css')
    @vite('Modules/Admin/resources/assets/css/offers.css')
@endpush

@push('admin_js')
    <script src="{{ asset('js/admin-offers.js') }}?v={{ file_exists(public_path('js/admin-offers.js')) ? filemtime(public_path('js/admin-offers.js')) : '1.0' }}"></script>
@endpush

@section('page_header')
    <div class="admin-page-header">
        <div>
            <a href="{{ route('admin.offers.index') }}" class="admin-back-link">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                Back to Offers (পেছনে যান)
            </a>
            <span class="admin-page-eyebrow">Promotion Management (প্রচারণা ও অফার ব্যবস্থাপনা)</span>
            <h1 class="admin-page-title"><i class="fas fa-tags mr-2 text-primary"></i>Create Special Offer (নতুন স্পেশাল অফার তৈরি করুন)</h1>
            <p class="admin-page-subtitle">
                বইয়ের নির্দিষ্ট ছাড় বা কম্বো অফার ক্যাম্পেইন কনফিগার করুন।
            </p>
        </div>
    </div>
@stop

@section('page_content')
    @if ($errors->any())
        <div class="alert alert-danger offer-alert" role="alert">
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
            <div>
                <strong>Please review the highlighted fields.</strong>
                <p class="mb-0">The offer was not saved because some information is invalid.</p>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.offers.store') }}"
        class="offer-form"
        data-offer-form
        enctype="multipart/form-data"
    >
        @csrf

        @include('admin::offers.partials.form', [
            'submitLabel' => 'Create Special Offer (অফার সংরক্ষণ করুন)',
        ])
    </form>
@stop
