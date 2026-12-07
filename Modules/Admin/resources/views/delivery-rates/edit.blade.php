@extends('adminlte::page')
@section('title', 'ডেলিভারি রুল সম্পাদনা করুন')
@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-0 font-weight-bold"><i class="fas fa-edit text-primary mr-2"></i>ডেলিভারি রুল সম্পাদনা করুন</h1>
        <small class="text-muted">{{ $rule->zone_name }} · {{ $rule->method_name }}</small>
    </div>
    <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> ফিরে যান
    </a>
</div>
@stop
@section('content')
<form action="{{ route('admin.delivery-rates.update', $rule) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin::delivery-rates.partials-form')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> বাতিল
                    </a>
                    <div class="d-flex align-items-center">
                        @can('delivery-charge.delete')
                            <button type="button" class="btn btn-outline-danger mr-2" onclick="if(confirm('আপনি কি নিশ্চিত এই ডেলিভারি রুলটি ডিলিট করতে চান?')) { document.getElementById('delete-rule-form').submit(); }">
                                <i class="fas fa-trash-alt mr-1"></i> ডিলিট করুন
                            </button>
                        @endcan
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> পরিবর্তন সংরক্ষণ করুন
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@can('delivery-charge.delete')
    <form id="delete-rule-form" action="{{ route('admin.delivery-rates.destroy', $rule) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endcan
@stop
