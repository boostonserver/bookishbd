@extends('adminlte::page')

@section('title', 'Add New Book (নতুন বই যোগ করুন)')
@section('plugins.Select2', true)
@section('plugins.BsCustomFileInput', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0"><i class="fas fa-book mr-2 text-primary"></i>Add New Book (নতুন বই যোগ করুন)</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back (পেছনে যান)
        </a>
    </div>
@stop

@section('content')
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin::products.partials.form')
    </form>
@stop

@section('js')
    @include('admin::products.partials.scripts')
@stop
