@extends('adminlte::page')

@section('title', 'Edit Book (বই সম্পাদনা করুন)')
@section('plugins.Select2', true)
@section('plugins.BsCustomFileInput', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0"><i class="fas fa-edit mr-2 text-primary"></i>Edit Book (বই সম্পাদনা করুন)</h1>
            <small class="text-muted">{{ $product->name }} · {{ $product->sku }}</small>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back (পেছনে যান)
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin::products.partials.form', ['product' => $product])
    </form>
@stop

@section('js')
    @include('admin::products.partials.scripts')
@stop
