@extends('adminlte::page')

@section('title', 'Edit Administrator (অ্যাডমিন সম্পাদন)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">
                <i class="fas fa-user-edit mr-2 text-primary"></i>Edit Admin (অ্যাডমিন এডিট)
            </h1>
            <small class="text-muted">অ্যাডমিন তথ্য ও লগইন ক্রেডেনশিয়াল আপডেট করুন।</small>
        </div>

        <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary font-weight-bold">
            <i class="fas fa-arrow-left mr-1"></i> Back to List (তালিকায় ফিরুন)
        </a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-user-shield mr-1"></i> Admin Details ({{ $admin->name }})
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.admins.update', $admin) }}">
            @csrf
            @method('PUT')

            <div class="card-body p-4">
                @include('admin::admins.partials.form', ['admin' => $admin])
            </div>

            <div class="card-footer bg-light text-right">
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary mr-2">বাতিল</a>
                <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                    <i class="fas fa-save mr-1"></i> Save Changes (সংরক্ষণ করুন)
                </button>
            </div>
        </form>
    </div>
@stop
