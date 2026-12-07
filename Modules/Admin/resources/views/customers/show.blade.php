@extends('adminlte::page')

@section('title', 'Customer Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Customer Details</h1>
            <small class="text-muted">Account and audit information</small>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="{{ $customer->name }}" theme="info" icon="fas fa-users">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $customer->id }}</dd>

            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $customer->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $customer->email }}</dd>

            <dt class="col-sm-3">Email Status</dt>
            <dd class="col-sm-9">
                @if ($customer->email_verified_at)
                    <span class="badge badge-success">
                        Verified {{ $customer->email_verified_at->format('d M Y, h:i A') }}
                    </span>
                @else
                    <span class="badge badge-secondary">Unverified</span>
                @endif
            </dd>

            <dt class="col-sm-3">Wallet Balance</dt>
            <dd class="col-sm-9">
                <span class="badge badge-success px-2 py-1 font-weight-bold" style="font-size: 13.5px;">
                    ৳ {{ number_format((float) ($customer->wallet_balance ?? 0), 0) }}
                </span>
            </dd>

            <dt class="col-sm-3">Point Balance</dt>
            <dd class="col-sm-9">
                <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold" style="font-size: 13.5px;">
                    🪙 {{ number_format((int) ($customer->point_balance ?? 0)) }} Pts
                </span>
            </dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $customer->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>

            <dt class="col-sm-3">Updated</dt>
            <dd class="col-sm-9">{{ $customer->updated_at?->format('d M Y, h:i A') ?? '—' }}</dd>
        </dl>

        <div class="mt-3">
            @can('customer.update')
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            @endcan
        </div>
    </x-adminlte-card>
@stop
