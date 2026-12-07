@extends('admin::layouts.app')

@section('title', 'Edit Special Offer (অফার সম্পাদনা করুন)')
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
            <h1 class="admin-page-title"><i class="fas fa-edit mr-2 text-primary"></i>Edit Special Offer (অফার সম্পাদনা করুন)</h1>
            <p class="admin-page-subtitle">
                {{ $offer->name }} · Version {{ $offer->version }}
            </p>
        </div>

        <span class="admin-page-meta">
            <i class="fas fa-fingerprint" aria-hidden="true"></i>
            {{ $offer->public_id }}
        </span>
    </div>
@stop

@section('page_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show offer-alert" role="alert">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <div>
                <strong>Saved successfully.</strong>
                <p class="mb-0">{{ session('success') }}</p>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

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
        action="{{ route('admin.offers.update', $offer) }}"
        class="offer-form"
        data-offer-form
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')
        <input type="hidden" name="version" value="{{ $offer->version }}">

        @include('admin::offers.partials.form', [
            'submitLabel' => 'Update Special Offer (অফার আপডেট করুন)',
        ])
    </form>
@stop
