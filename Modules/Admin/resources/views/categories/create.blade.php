@extends('adminlte::page')

@section('title', 'Create Category')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Create Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>
@stop

@section('content')
    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin::categories.partials.form')
    </form>
@stop
