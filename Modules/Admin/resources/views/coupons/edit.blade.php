@extends('admin::layouts.app')

@section('title', 'Edit Coupon (কুপন সম্পাদনা করুন) - ' . $coupon->code)
@section('plugins.Select2', true)

@section('page_header')
    <div class="admin-page-header mb-3">
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fas fa-arrow-left mr-1"></i> Back to Coupons (তালিকায় ফিরুন)
        </a>
        <h1 class="admin-page-title mb-1" style="font-size: 24px; font-weight: 700;">
            <i class="fas fa-edit text-warning mr-2"></i> Edit Coupon (কুপন সম্পাদনা): <span class="font-mono text-primary">{{ $coupon->code }}</span>
        </h1>
        <p class="admin-page-subtitle text-muted mb-0" style="font-size: 13px;">
            কুপন কোডের ডিসকাউন্ট ভ্যালু, শর্তাবলী এবং ব্যবহারের মেয়াদ পরিবর্তন করুন।
        </p>
    </div>
@stop

@section('page_content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i> <strong>অনুগ্রহ করে ফর্মের ভুলগুলো সংশোধন করুন:</strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}" id="coupon-form">
        @csrf
        @method('PUT')

        @include('admin::coupons.partials.form', [
            'submitLabel' => 'Update Coupon (পরিবর্তন সংরক্ষণ করুন)',
        ])
    </form>
@stop
