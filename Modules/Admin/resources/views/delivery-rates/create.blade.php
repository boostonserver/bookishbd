@extends('adminlte::page')
@section('title', 'নতুন ডেলিভারি রুল তৈরি করুন')
@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-0 font-weight-bold"><i class="fas fa-plus-circle text-primary mr-2"></i>নতুন ডেলিভারি রুল তৈরি করুন</h1>
        <small class="text-muted">জোন ও ডেলিভারি মেথড অনুযায়ী ১ম কেজি এবং অতিরিক্ত প্রতি কেজির রেট নির্ধারণ করুন।</small>
    </div>
    <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> ফিরে যান
    </a>
</div>
@stop
@section('content')
<form action="{{ route('admin.delivery-rates.store') }}" method="POST">
    @csrf
    @include('admin::delivery-rates.partials-form')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> বাতিল
                    </a>
                    <button class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> ডেলিভারি রুল সংরক্ষণ করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@stop
