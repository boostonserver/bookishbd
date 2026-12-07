@extends('adminlte::page')

@section('title', 'Edit Category')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0">Edit Category</h1>
            <small class="text-muted">{{ $category->name }}</small>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>
@stop

@section('content')
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin::categories.partials.form', ['category' => $category])
    </form>
@stop
