@extends('admin::layouts.app')

@section('title', 'Coupon Usages Log (কুপন ব্যবহারের ইতিহাস) - ' . $coupon->code)

@section('page_header')
    <div class="admin-page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fas fa-arrow-left mr-1"></i> Back to Coupons (তালিকায় ফিরুন)
            </a>
            <h1 class="admin-page-title mb-1" style="font-size: 24px; font-weight: 700;">
                <i class="fas fa-history text-info mr-2"></i> Usages Log: <span class="font-mono text-dark">{{ $coupon->code }}</span>
            </h1>
            <p class="admin-page-subtitle text-muted mb-0" style="font-size: 13px;">
                এই কুপনটি কোন কোন অর্ডারে কত টাকা ডিসকাউন্ট হিসেবে ব্যবহৃত হয়েছে তার বিবরণ।
            </p>
        </div>

        <div>
            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-edit mr-1"></i> Edit Coupon
            </a>
        </div>
    </div>
@stop

@section('page_content')
    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-info-light p-3 mr-3 text-info d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e8f4fd;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Total Orders (মোট অর্ডার)</span>
                    <strong class="h4 mb-0 font-weight-bold">{{ number_format($coupon->total_used) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-success-light p-3 mr-3 text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e6f4ea;">
                    <i class="fas fa-hand-holding-usd fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Total Discount Given (মোট প্রদত্ত ছাড়)</span>
                    <strong class="h4 mb-0 font-weight-bold text-success">
                        ৳{{ number_format((float) $coupon->usages()->sum('discount_amount'), 0) }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-primary-light p-3 mr-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e8f0fe;">
                    <i class="fas fa-calculator fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Average Savings/Order (গড় ছাড়)</span>
                    <strong class="h4 mb-0 font-weight-bold text-primary">
                        ৳{{ number_format((float) ($coupon->usages()->avg('discount_amount') ?? 0), 0) }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Usages Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-list mr-1"></i> Order Redemptions List (অর্ডারভিত্তিক ব্যবহারের তালিকা)
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead class="bg-light text-muted font-weight-bold" style="border-top: 0;">
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Order Number</th>
                            <th>Customer Information</th>
                            <th>Discount Amount</th>
                            <th>Order Grand Total</th>
                            <th>Order Status</th>
                            <th class="text-right">Used At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usages as $index => $usage)
                            <tr>
                                <td>{{ $usages->firstItem() + $index }}</td>
                                <td>
                                    @if($usage->order)
                                        <a href="{{ route('admin.orders.show', $usage->order) }}" class="font-weight-bold font-mono text-primary text-decoration-none" target="_blank">
                                            #{{ $usage->order->order_number }} <i class="fas fa-external-link-alt fa-xs ml-0.5"></i>
                                        </a>
                                    @else
                                        <span class="text-muted font-mono">Order #{{ $usage->order_id }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $usage->customer?->name ?? 'Guest Customer' }}</strong>
                                    </div>
                                    <div class="text-muted small" style="font-size: 11px;">
                                        @if($usage->customer_phone)
                                            <span><i class="fas fa-phone fa-xs mr-1"></i>{{ $usage->customer_phone }}</span>
                                        @endif
                                        @if($usage->customer_email)
                                            <span class="ml-2"><i class="fas fa-envelope fa-xs mr-1"></i>{{ $usage->customer_email }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-success font-weight-bold px-2 py-1" style="font-size: 12px;">
                                        -৳{{ number_format((float) $usage->discount_amount, 0) }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="font-mono">
                                        ৳{{ number_format((float) ($usage->order?->grand_total ?? 0), 0) }}
                                    </strong>
                                </td>
                                <td>
                                    @if($usage->order)
                                        <span class="badge badge-light border text-uppercase" style="font-size: 10px;">
                                            {{ $usage->order->status->value ?? $usage->order->status }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-right text-muted">
                                    {{ $usage->created_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-history fa-3x mb-3 text-secondary" style="opacity: 0.3;"></i>
                                        <p class="h6 mb-1 font-weight-bold">No redemptions yet</p>
                                        <p class="small text-muted mb-0">এই কুপনটি এখনো কোনো অর্ডারে ব্যবহৃত হয়নি।</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($usages->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Showing {{ $usages->firstItem() }} to {{ $usages->lastItem() }} of {{ $usages->total() }} records</span>
                <div>{{ $usages->links() }}</div>
            </div>
        @endif
    </div>
@stop
