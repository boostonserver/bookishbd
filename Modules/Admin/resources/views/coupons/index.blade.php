@extends('admin::layouts.app')

@section('title', 'Coupons & Vouchers (কুপন ও ডিসকাউন্ট ভাউচার)')

@section('page_header')
    <div class="admin-page-header d-flex justify-content-between align-items-center mb-3">
        <div>
            <span class="admin-page-eyebrow text-muted text-uppercase font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Promotion Management (প্রচারণা ও অফার)</span>
            <h1 class="admin-page-title mb-1" style="font-size: 24px; font-weight: 700;">
                <i class="fas fa-ticket-alt text-teal mr-2"></i>Coupons & Vouchers (কুপন ও ডিসকাউন্ট ভাউচার)
            </h1>
            <p class="admin-page-subtitle text-muted mb-0" style="font-size: 13px;">
                গ্রাহকদের জন্য কুপন কোড, ডিসকাউন্ট শর্তাবলী এবং ব্যবহারের সীমা ব্যবস্থাপনা করুন।
            </p>
        </div>

        <div>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary font-weight-bold px-3 py-2 shadow-sm">
                <i class="fas fa-plus mr-1"></i> Add New Coupon (নতুন কুপন যোগ করুন)
            </a>
        </div>
    </div>
@stop

@section('page_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-primary-light p-3 mr-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e8f0fe;">
                    <i class="fas fa-ticket-alt fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Total Coupons (মোট কুপন)</span>
                    <strong class="h4 mb-0 font-weight-bold">{{ number_format($counts['total']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-success-light p-3 mr-3 text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e6f4ea;">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Active Coupons (সক্রিয় কুপন)</span>
                    <strong class="h4 mb-0 font-weight-bold text-success">{{ number_format($counts['active']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-danger-light p-3 mr-3 text-danger d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #fce8e6;">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Expired (মেয়াদ শেষ)</span>
                    <strong class="h4 mb-0 font-weight-bold text-danger">{{ number_format($counts['expired']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card border-0 shadow-sm rounded-lg bg-white p-3 d-flex flex-row align-items-center">
                <div class="rounded-circle bg-info-light p-3 mr-3 text-info d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #e8f4fd;">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                </div>
                <div>
                    <span class="text-muted d-block font-weight-bold" style="font-size: 12px;">Total Redemptions (মোট ব্যবহার)</span>
                    <strong class="h4 mb-0 font-weight-bold text-info">{{ number_format($counts['total_usages']) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- WordPress Status Filter Tabs --}}
    <ul class="nav nav-pills mb-3" style="font-size: 13px;">
        <li class="nav-item">
            <a class="nav-link {{ empty($filters['status']) ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
                All (সকল) <span class="badge badge-light ml-1">{{ $counts['total'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($filters['status'] ?? null) === 'active' ? 'active' : '' }}" href="{{ route('admin.coupons.index', ['status' => 'active']) }}">
                Active (সক্রিয়) <span class="badge badge-light ml-1">{{ $counts['active'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($filters['status'] ?? null) === 'expired' ? 'active' : '' }}" href="{{ route('admin.coupons.index', ['status' => 'expired']) }}">
                Expired (মেয়াদ শেষ) <span class="badge badge-light ml-1">{{ $counts['expired'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ ($filters['status'] ?? null) === 'inactive' ? 'active' : '' }}" href="{{ route('admin.coupons.index', ['status' => 'inactive']) }}">
                Inactive (নিষ্ক্রিয়)
            </a>
        </li>
    </ul>

    {{-- Filter Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.coupons.index') }}" class="form-row align-items-center">
                @if(!empty($filters['status']))
                    <input type="hidden" name="status" value="{{ $filters['status'] }}">
                @endif

                <div class="col-md-5 my-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control border-left-0" placeholder="Search by coupon code or name (কুপন কোড বা নাম দিয়ে খুঁজুন)...">
                    </div>
                </div>

                <div class="col-md-4 my-1">
                    <select name="type" class="form-control custom-select">
                        <option value="">-- All Discount Types (সকল ডিসকাউন্ট টাইপ) --</option>
                        <option value="percentage" {{ ($filters['type'] ?? '') === 'percentage' ? 'selected' : '' }}>Percentage discount (%)</option>
                        <option value="fixed_cart" {{ ($filters['type'] ?? '') === 'fixed_cart' ? 'selected' : '' }}>Fixed cart discount (৳)</option>
                        <option value="free_shipping" {{ ($filters['type'] ?? '') === 'free_shipping' ? 'selected' : '' }}>Free shipping (৳০ ডেলিভারি)</option>
                    </select>
                </div>

                <div class="col-md-3 my-1 d-flex">
                    <button type="submit" class="btn btn-secondary mr-2 flex-grow-1">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead class="bg-light text-muted font-weight-bold" style="border-top: 0;">
                        <tr>
                            <th style="width: 170px;">Coupon Code</th>
                            <th>Discount</th>
                            <th>Targeting</th>
                            <th>Spend Limits</th>
                            <th>Stacking Rules</th>
                            <th>Usage / Limit</th>
                            <th>Validity</th>
                            <th class="text-center" style="width: 90px;">Status</th>
                            <th class="text-right" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            @php
                                $isExpired = $coupon->isExpired();
                                $hasStarted = $coupon->hasStarted();
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-xs btn-outline-secondary mr-1.5 py-0 px-1 copy-btn" data-code="{{ $coupon->code }}" title="Copy Code">
                                            <i class="far fa-copy"></i>
                                        </button>
                                        <div>
                                            <span class="badge badge-dark font-mono px-2 py-1 text-uppercase" style="font-size: 12px; letter-spacing: 0.5px; background: #1f2937;">
                                                {{ $coupon->code }}
                                            </span>
                                            @if($coupon->name)
                                                <div class="text-muted text-truncate mt-0.5" style="max-width: 160px; font-size: 11px;">
                                                    {{ $coupon->name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($coupon->type->value === 'percentage')
                                        <span class="badge badge-primary font-weight-bold px-2 py-1" style="font-size: 11px;">
                                            <i class="fas fa-percent mr-1"></i> {{ (float) $coupon->amount }}% OFF
                                        </span>
                                        @if($coupon->max_discount_amount)
                                            <div class="text-muted mt-0.5" style="font-size: 11px;">
                                                Max: ৳{{ number_format((float) $coupon->max_discount_amount, 0) }}
                                            </div>
                                        @endif
                                    @elseif($coupon->type->value === 'fixed_cart')
                                        <span class="badge badge-success font-weight-bold px-2 py-1" style="font-size: 11px;">
                                            ৳{{ number_format((float) $coupon->amount, 0) }} OFF
                                        </span>
                                    @elseif($coupon->type->value === 'free_shipping')
                                        <span class="badge badge-info font-weight-bold px-2 py-1" style="font-size: 11px;">
                                            <i class="fas fa-truck mr-1"></i> Free Shipping
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($coupon->target_type === 'all')
                                        <span class="badge badge-secondary px-2 py-1" style="font-size: 11px;">
                                            <i class="fas fa-globe mr-1"></i> Storewide
                                        </span>
                                    @elseif($coupon->target_type === 'category')
                                        <span class="badge badge-warning px-2 py-1 text-dark" style="font-size: 11px;">
                                            <i class="fas fa-folder mr-1"></i> {{ count((array) ($coupon->target_ids ?? [])) }} Categories
                                        </span>
                                    @elseif($coupon->target_type === 'product')
                                        <span class="badge badge-info px-2 py-1" style="font-size: 11px;">
                                            <i class="fas fa-book mr-1"></i> {{ count((array) ($coupon->target_ids ?? [])) }} Books
                                        </span>
                                    @elseif($coupon->target_type === 'customer')
                                        <span class="badge badge-purple px-2 py-1 text-white" style="font-size: 11px; background: #6f42c1;">
                                            <i class="fas fa-user-lock mr-1"></i> Specific Customers
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($coupon->min_spend || $coupon->max_spend)
                                        @if($coupon->min_spend)
                                            <div style="font-size: 11px;">Min: <strong>৳{{ number_format((float) $coupon->min_spend, 0) }}</strong></div>
                                        @endif
                                        @if($coupon->max_spend)
                                            <div class="text-muted" style="font-size: 11px;">Max: <strong>৳{{ number_format((float) $coupon->max_spend, 0) }}</strong></div>
                                        @endif
                                    @else
                                        <span class="text-muted" style="font-size: 11px;">No min spend</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-column gap-1" style="font-size: 10px;">
                                        @if($coupon->exclude_sale_items)
                                            <span class="text-danger"><i class="fas fa-times-circle mr-1"></i> No Sale Items</span>
                                        @else
                                            <span class="text-muted"><i class="fas fa-check-circle mr-1"></i> Includes Sale</span>
                                        @endif

                                        @if($coupon->allow_on_combos)
                                            <span class="text-success"><i class="fas fa-check-circle mr-1"></i> Allows Combos</span>
                                        @else
                                            <span class="text-muted"><i class="fas fa-ban mr-1"></i> No Combos</span>
                                        @endif

                                        @if($coupon->allow_on_preorders)
                                            <span class="text-success"><i class="fas fa-check-circle mr-1"></i> Allows Preorders</span>
                                        @else
                                            <span class="text-muted"><i class="fas fa-ban mr-1"></i> No Preorders</span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div>
                                        <strong>{{ $coupon->total_used }}</strong>
                                        <span class="text-muted">/ {{ $coupon->usage_limit_total ? $coupon->usage_limit_total : '∞' }}</span>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 10px;">
                                        Max/user: {{ $coupon->usage_limit_per_user ?? '∞' }}
                                    </small>
                                </td>

                                <td>
                                    @if($coupon->expires_at)
                                        @if($isExpired)
                                            <span class="badge badge-danger">Expired</span>
                                            <div class="text-muted" style="font-size: 10px;">{{ $coupon->expires_at->format('d M Y') }}</div>
                                        @else
                                            <span class="badge badge-success">Until {{ $coupon->expires_at->format('d M Y') }}</span>
                                            @if(!$hasStarted)
                                                <div class="text-warning font-weight-bold" style="font-size: 10px;">Starts {{ $coupon->starts_at?->format('d M Y') }}</div>
                                            @endif
                                        @endif
                                    @else
                                        <span class="badge badge-light border text-muted">Never expires</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <form method="POST" action="{{ route('admin.coupons.toggle-status', $coupon) }}" class="d-inline status-toggle-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none" title="Click to toggle status">
                                            @if($coupon->is_active && ! $isExpired)
                                                <span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i> Active</span>
                                            @elseif($isExpired)
                                                <span class="badge badge-secondary px-2 py-1">Expired</span>
                                            @else
                                                <span class="badge badge-secondary px-2 py-1"><i class="fas fa-pause mr-1"></i> Inactive</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>

                                <td class="text-right">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.coupons.usages', $coupon) }}" class="btn btn-outline-info" title="View Usages Log (ব্যবহারের ইতিহাস)">
                                            <i class="fas fa-history"></i>
                                        </a>
                                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline-primary" title="Edit Coupon (সম্পাদনা)">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="d-inline delete-coupon-form" onsubmit="return confirm('Are you sure you want to delete coupon {{ $coupon->code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Coupon (মুছে ফেলুন)">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-ticket-alt fa-3x mb-3 text-secondary" style="opacity: 0.3;"></i>
                                        <p class="h5 mb-2 font-weight-bold">No coupons found</p>
                                        <p class="small text-muted mb-3">এখনো কোনো কুপন তৈরি করা হয়নি অথবা ফিল্টারের সাথে মিলছে না।</p>
                                        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Create First Coupon
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($coupons->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Showing {{ $coupons->firstItem() }} to {{ $coupons->lastItem() }} of {{ $coupons->total() }} coupons</span>
                <div>{{ $coupons->links() }}</div>
            </div>
        @endif
    </div>
@stop

@push('admin_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.copy-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const code = this.getAttribute('data-code');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(code).then(() => {
                        const originalHtml = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
                        setTimeout(() => { btn.innerHTML = originalHtml; }, 1500);
                    });
                }
            });
        });
    });
</script>
@endpush
