@extends('adminlte::page')

@section('title', 'Create Administrator (নতুন অ্যাডমিন তৈরি)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">
                <i class="fas fa-user-plus mr-2 text-success"></i>New Administrator (নতুন অ্যাডমিন)
            </h1>
            <small class="text-muted">সিস্টেম পরিচালনার জন্য নতুন অ্যাডমিন ইউজার যোগ করুন।</small>
        </div>

        <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary font-weight-bold">
            <i class="fas fa-arrow-left mr-1"></i> Back to List (তালিকায় ফিরুন)
        </a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-success shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-user-shield mr-1"></i> Admin Information
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.admins.store') }}">
            @csrf

            <div class="card-body p-4">
                @include('admin::admins.partials.form')
            </div>

            <div class="card-footer bg-light text-right">
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary mr-2">বাতিল</a>
                <button type="submit" class="btn btn-success font-weight-bold px-4 shadow-sm">
                    <i class="fas fa-check mr-1"></i> Create Admin (অ্যাডমিন তৈরি করুন)
                </button>
            </div>
        </form>
    </div>
@stop
