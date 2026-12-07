@extends('admin::layouts.app')

@section('title', 'Order Management (অর্ডার ব্যবস্থাপনা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-shopping-cart mr-2 text-primary"></i>Order Management (সকল অর্ডার)</h1>
            <small class="text-muted">গ্রাহকদের সকল অর্ডার, পেমেন্ট ও ডেলিভারি স্ট্যাটাস পরিচালনা করুন।</small>
        </div>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Executive Order Metric Cards (অর্ডার পরিসংখ্যান ও সারসংক্ষেপ) --}}
    <div class="row mb-3">
        {{-- Card 1: Total Orders --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(empty($filters['status']) && empty($filters['customer_type']) && empty($filters['order_kind'])) active-metric-blue @endif">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">মোট অর্ডার (Total Orders)</span>
                            <h3 class="font-weight-bold my-1 text-dark">{{ number_format($statusCounts['all'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-calendar-day text-primary mr-1"></i>আজকে নতুন: <strong>{{ number_format($statusCounts['today_orders'] ?? 0) }}</strong> টি</span>
                        </div>
                        <div class="metric-icon-circle bg-primary-soft">
                            <i class="fas fa-shopping-bag fa-lg text-primary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 2: Pending Orders --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['status'] ?? null) === 'pending') active-metric-warning @endif">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">অপেক্ষমান (Pending)</span>
                            <h3 class="font-weight-bold my-1 text-warning">{{ number_format($statusCounts['pending'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-bell text-warning mr-1"></i>যাচাই ও কনফার্ম প্রয়োজন</span>
                        </div>
                        <div class="metric-icon-circle bg-warning-soft">
                            <i class="fas fa-clock fa-lg text-warning"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 3: Registered Account Orders --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <a href="{{ route('admin.orders.index', ['customer_type' => 'registered']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['customer_type'] ?? null) === 'registered') active-metric-green @endif">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">নিবন্ধিত গ্রাহক (Registered)</span>
                            <h3 class="font-weight-bold my-1 text-success">{{ number_format($statusCounts['registered'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-user-check text-success mr-1"></i>গ্রাহক অ্যাকাউন্ট থেকে অর্জিত</span>
                        </div>
                        <div class="metric-icon-circle bg-success-soft">
                            <i class="fas fa-user-shield fa-lg text-success"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 4: Guest Orders --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <a href="{{ route('admin.orders.index', ['customer_type' => 'guest']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if(($filters['customer_type'] ?? null) === 'guest') active-metric-secondary @endif">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">গেস্ট অর্ডার (Guest)</span>
                            <h3 class="font-weight-bold my-1 text-secondary">{{ number_format($statusCounts['guest'] ?? 0) }}</h3>
                            <span class="small text-muted"><i class="fas fa-user-clock text-secondary mr-1"></i>অ্যাকাউন্ট ছাড়া সরাসরি অর্ডার</span>
                        </div>
                        <div class="metric-icon-circle bg-secondary-soft">
                            <i class="fas fa-user-clock fa-lg text-secondary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Top Section Switcher (Regular vs Pre-Order) --}}
    <div class="d-flex align-items-center mb-3 p-2 rounded" style="background: #F4F6F9; border: 1px solid #DEE2E6; gap: 8px;">
        <span class="text-muted font-weight-bold mr-2 small text-uppercase"><i class="fas fa-filter mr-1"></i> অর্ডার বিভাগ:</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm {{ empty($filters['order_kind']) && ($filters['payment_status'] ?? null) !== 'pending_verification' ? 'btn-primary' : 'btn-outline-secondary' }} shadow-none font-weight-bold">
            <i class="fas fa-box mr-1"></i> সাধারণ ও কম্বো অর্ডার ({{ ($statusCounts['all'] ?? 0) - ($statusCounts['preorder'] ?? 0) }})
        </a>
        <a href="{{ route('admin.orders.index', ['order_kind' => 'preorder']) }}" class="btn btn-sm {{ ($filters['order_kind'] ?? null) === 'preorder' ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-warning text-dark' }} shadow-none font-weight-bold">
            <i class="fas fa-bolt mr-1"></i> ⚡ প্রি-অর্ডার ব্যবস্থাপনা ({{ $statusCounts['preorder'] ?? 0 }})
        </a>
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="btn btn-sm {{ ($filters['payment_status'] ?? null) === 'pending_verification' ? 'btn-danger text-white font-weight-bold' : 'btn-outline-danger' }} shadow-none font-weight-bold">
            <i class="fas fa-receipt mr-1"></i> ম্যানুয়াল পেমেন্ট যাচাই ({{ $statusCounts['pending_verification'] ?? 0 }})
        </a>
    </div>

    {{-- WordPress-Style Status Tabs with Live Badges --}}
    <ul class="subsubsub wp-status-tabs mb-3">
        <li class="all">
            <a href="{{ route('admin.orders.index', array_filter(['order_kind' => $filters['order_kind'] ?? null])) }}" @class(['current' => empty($filters['status'])])>
                All (সকল) <span class="count">({{ ($filters['order_kind'] ?? null) === 'preorder' ? ($statusCounts['preorder'] ?? 0) : ($statusCounts['all'] ?? 0) }})</span>
            </a> |
        </li>
        <li class="pending">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" @class(['current' => ($filters['status'] ?? null) === 'pending'])>
                Pending (পেন্ডিং) <span class="count">({{ $statusCounts['pending'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="confirmed">
            <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}" @class(['current' => ($filters['status'] ?? null) === 'confirmed'])>
                Confirmed (কনফার্মড) <span class="count">({{ $statusCounts['confirmed'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="processing">
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" @class(['current' => ($filters['status'] ?? null) === 'processing'])>
                Processing (প্রসেসিং) <span class="count">({{ $statusCounts['processing'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="shipped">
            <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" @class(['current' => ($filters['status'] ?? null) === 'shipped'])>
                Shipped (কুরিয়ারে প্রেরিত) <span class="count">({{ $statusCounts['shipped'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="delivered">
            <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" @class(['current' => ($filters['status'] ?? null) === 'delivered'])>
                Delivered (ডেলিভার্ড) <span class="count">({{ $statusCounts['delivered'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="cancelled">
            <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" @class(['current' => ($filters['status'] ?? null) === 'cancelled'])>
                Cancelled (বাতিলকৃত) <span class="count">({{ $statusCounts['cancelled'] ?? 0 }})</span>
            </a> |
        </li>
        <li class="preorder">
            <a href="{{ route('admin.orders.index', ['order_kind' => 'preorder']) }}" @class(['current' => ($filters['order_kind'] ?? null) === 'preorder']) class="text-warning font-weight-bold">
                ⚡ Pre-Orders (প্রি-অর্ডার) <span class="count">({{ $statusCounts['preorder'] ?? 0 }})</span>
            </a>
        </li>
    </ul>

    <div class="card card-outline card-primary">
        {{-- Advanced Filter Box --}}
        <div class="card-header bg-light">
            <form id="order-filter-form" action="{{ route('admin.orders.index') }}" method="GET">
                <div class="row">
                    <div class="col-xl-3 col-md-4 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="অর্ডার নং, ফোন বা ইমেইল">
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 mb-2">
                        <select name="status" class="form-control">
                            <option value="">সকল স্ট্যাটাস (All Statuses)</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 mb-2">
                        <select name="payment_status" class="form-control">
                            <option value="">পেমেন্ট অবস্থা (Payment)</option>
                            <option value="pending_verification" @selected(request('payment_status') === 'pending_verification')>
                                ম্যানুয়াল পেমেন্ট যাচাই (Pending Manual)
                            </option>
                            @foreach ($paymentStatuses as $status)
                                <option value="{{ $status->value }}" @selected(request('payment_status') === $status->value)>
                                    {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 mb-2">
                        <select name="payment_method" class="form-control">
                            <option value="">পেমেন্ট মেথড (Method)</option>
                            @foreach ($paymentMethods as $method)
                                <option value="{{ $method->value }}" @selected(request('payment_method') === $method->value)>
                                    {{ $method->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-3 col-md-4 mb-2">
                        <select name="order_kind" class="form-control">
                            <option value="">অর্ডারের ধরন (Order Type)</option>
                            @foreach (['regular' => 'Regular Orders (সাধারণ অর্ডার)', 'combo' => 'Combo Orders (কম্বো অর্ডার)', 'preorder' => '⚡ Pre-orders (প্রি-অর্ডার)', 'mixed' => 'Mixed Orders (মিক্সড)'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('order_kind') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mt-1">
                    <div class="col-xl-3 col-md-6 mb-2 d-flex align-items-center">
                        <span class="mr-2 text-muted small font-weight-bold">তারিখ:</span>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm mr-1" title="হতে (From Date)">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm" title="পর্যন্ত (To Date)">
                    </div>
                    <div class="col-xl-3 col-md-3 mb-2">
                        <select name="customer_type" class="form-control form-control-sm">
                            <option value="">সকল গ্রাহক ধরন (Account Type)</option>
                            <option value="registered" @selected(request('customer_type') === 'registered')>🟢 শুধু নিবন্ধিত গ্রাহক (Registered)</option>
                            <option value="guest" @selected(request('customer_type') === 'guest')>⚪ শুধু গেস্ট অর্ডার (Guest Orders)</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-3 mb-2">
                        <select name="per_page" class="form-control form-control-sm">
                            @foreach ([20, 30, 50, 100] as $size)
                                <option value="{{ $size }}" @selected((int)request('per_page', 30) === $size)>{{ $size }} per page (প্রতি পেজে)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-4 col-md-12 mb-2 d-flex">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1 mr-1 font-weight-bold shadow-sm">
                            <i class="fas fa-filter mr-1"></i> Filter (ফিল্টার)
                        </button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-default btn-sm shadow-sm" title="Reset Filters">
                            <i class="fas fa-undo mr-1"></i> রিসেট
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Bulk Actions Form --}}
        <form id="orderBulkForm" method="POST" action="{{ route('admin.orders.bulk-action') }}">
            @csrf
            <input type="hidden" name="captcha_answer" id="bulkCaptchaAnswer">
            <input type="hidden" name="captcha_expected" id="bulkCaptchaExpected">

            {{-- Bulk Actions Toolbar --}}
            <div class="px-3 pt-3 pb-2 border-bottom bg-white">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <select name="action" id="orderBulkActionSelect" class="form-control form-control-sm d-inline-block w-auto">
                            <option value="">— বাল্ক অ্যাকশন নির্বাচন করুন (Bulk Actions) —</option>
                            <option value="confirm">✅ কনফার্ম করুন (Mark as Confirmed)</option>
                            <option value="process">📦 প্রসেসিং ও প্যাকেজিং (Mark as Processing)</option>
                            <option value="ship">🚚 কুরিয়ারে পাঠান (Mark as Shipped)</option>
                            <option value="deliver">🎉 ডেলিভার্ড চিহ্নিত করুন (Mark as Delivered)</option>
                            <option value="cancel">❌ অর্ডার বাতিল করুন (Mark as Cancelled - ক্যাপচা সহ)</option>
                            <option value="delete" class="text-danger font-weight-bold">🗑️ পার্মানেন্ট ডিলিট (Delete from Database - ক্যাপচা সহ)</option>
                        </select>
                        <button type="button" id="orderBulkApplyBtn" class="btn btn-outline-primary btn-sm font-weight-bold" disabled>
                            <i class="fas fa-bolt mr-1"></i> প্রয়োগ করুন (Apply)
                        </button>
                        <span id="orderBulkCounter" class="badge badge-info ml-2" style="display: none; font-size: 12px; padding: 6px 10px;">
                            0 টি অর্ডার নির্বাচিত
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> একাধিক অর্ডার সিলেক্ট করে একসাথে স্ট্যাটাস পরিবর্তন করুন
                    </div>
                </div>
            </div>

            <div class="card-body p-0 position-relative">
                <div id="orders-loading" class="d-none position-absolute w-100 h-100 align-items-center justify-content-center"
                    style="z-index:5;background:rgba(255,255,255,.75)">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                </div>
                <div id="orders-table-container">
                    @include('admin::orders.partials.table', ['orders' => $orders])
                </div>
            </div>
        </form>
    </div>

    {{-- Safety Captcha Modal for Critical Bulk Actions --}}
    <div class="modal fade" id="orderBulkActionModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-shield-alt mr-2 text-warning"></i>বাল্ক অ্যাকশন নিশ্চিতকরণ (Security Verification)
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">আপনি নির্বাচিত <strong id="modalOrderCount" class="text-danger">0</strong> টি অর্ডারের ওপর <strong id="modalOrderAction" class="text-primary"></strong> অ্যাকশন প্রয়োগ করতে যাচ্ছেন।</p>
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i> ভুলবশত অর্ডার স্ট্যাটাস পরিবর্তন এড়াতে নিচের সাধারণ গণিতটির সঠিক উত্তর লিখুন:
                    </div>

                    <div class="form-group text-center my-3">
                        <label class="d-block font-weight-bold text-muted mb-1">নিরাপত্তা যোগফল যাচাই:</label>
                        <span id="orderCaptchaBadge" class="badge badge-dark p-2 px-3 mb-2" style="font-size: 18px; letter-spacing: 2px;">5 + 3 = ?</span>
                        <input type="number" id="orderCaptchaInput" class="form-control form-control-lg text-center font-weight-bold mx-auto" style="max-width: 160px;" placeholder="উত্তর লিখুন">
                        <div id="orderCaptchaFeedback" class="small mt-1 text-muted">সঠিক ফলাফল টাইপ করুন</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল করুন (Cancel)</button>
                    <button type="button" id="orderModalConfirmBtn" class="btn btn-primary font-weight-bold" disabled>
                        <i class="fas fa-check-circle mr-1"></i> নিশ্চিত করছি (Confirm & Apply)
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .wp-status-tabs {
            list-style: none;
            padding: 0;
            margin: 8px 0 16px 0;
            font-size: 13px;
            color: #666;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .wp-status-tabs li {
            display: inline;
        }
        .wp-status-tabs li a {
            color: #0073aa;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .wp-status-tabs li a:hover {
            color: #00a0d2;
            background: #eef2f7;
        }
        .wp-status-tabs li a.current {
            font-weight: 700;
            color: #111;
            background: #e2e8f0;
        }
        .wp-status-tabs li a .count {
            color: #64748b;
            font-weight: normal;
        }
        .wp-status-tabs li a.current .count {
            color: #0f172a;
            font-weight: bold;
        }
        .metric-stat-card {
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .metric-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04) !important;
        }
        .metric-stat-card.active-metric-blue {
            border: 2px solid #2271b1 !important;
            background: #f0f7fd;
        }
        .metric-stat-card.active-metric-warning {
            border: 2px solid #f59e0b !important;
            background: #fffbeb;
        }
        .metric-stat-card.active-metric-green {
            border: 2px solid #10b981 !important;
            background: #ecfdf5;
        }
        .metric-stat-card.active-metric-secondary {
            border: 2px solid #64748b !important;
            background: #f8fafc;
        }
        .metric-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .bg-primary-soft { background-color: #eff6ff; }
        .bg-warning-soft { background-color: #fffbeb; }
        .bg-success-soft { background-color: #ecfdf5; }
        .bg-secondary-soft { background-color: #f1f5f9; }
    </style>
@stop

@section('js')
    <script>
        window.OrderAdminIndex = {
            url: @json(route('admin.orders.index'))
        };

        $(function () {
            const bulkForm = document.getElementById('orderBulkForm');
            const bulkSelect = document.getElementById('orderBulkActionSelect');
            const applyBtn = document.getElementById('orderBulkApplyBtn');
            const bulkCounter = document.getElementById('orderBulkCounter');
            const modal = $('#orderBulkActionModal');
            const modalCount = document.getElementById('modalOrderCount');
            const modalAction = document.getElementById('modalOrderAction');
            const modalConfirmBtn = document.getElementById('orderModalConfirmBtn');
            const captchaBadge = document.getElementById('orderCaptchaBadge');
            const captchaInput = document.getElementById('orderCaptchaInput');
            const captchaFeedback = document.getElementById('orderCaptchaFeedback');
            const hiddenCaptchaAnswer = document.getElementById('bulkCaptchaAnswer');
            const hiddenCaptchaExpected = document.getElementById('bulkCaptchaExpected');

            let captchaAnswer = 0;

            function updateBulkState() {
                const checkedBoxes = document.querySelectorAll('.order-row-cb:checked');
                const count = checkedBoxes.length;

                if (count > 0) {
                    bulkCounter.style.display = 'inline-block';
                    bulkCounter.textContent = `${count} টি অর্ডার নির্বাচিত`;
                } else {
                    bulkCounter.style.display = 'none';
                }

                if (count > 0 && bulkSelect && bulkSelect.value) {
                    applyBtn.removeAttribute('disabled');
                } else if (applyBtn) {
                    applyBtn.setAttribute('disabled', 'disabled');
                }
            }

            // Master Select All delegation
            $(document).on('change', '#orderSelectAll', function () {
                const isChecked = this.checked;
                document.querySelectorAll('.order-row-cb').forEach(cb => cb.checked = isChecked);
                updateBulkState();
            });

            // Row Checkbox change delegation
            $(document).on('change', '.order-row-cb', function () {
                const all = document.querySelectorAll('.order-row-cb');
                const checked = document.querySelectorAll('.order-row-cb:checked');
                const master = document.getElementById('orderSelectAll');
                if (master) master.checked = (all.length > 0 && all.length === checked.length);
                updateBulkState();
            });

            if (bulkSelect) {
                bulkSelect.addEventListener('change', updateBulkState);
            }

            // Captcha Generator
            function generateCaptcha() {
                const num1 = Math.floor(Math.random() * 9) + 1;
                const num2 = Math.floor(Math.random() * 9) + 1;
                captchaAnswer = num1 + num2;
                captchaBadge.textContent = `${num1} + ${num2} = ?`;
                captchaInput.value = '';
                captchaInput.classList.remove('is-valid', 'is-invalid');
                captchaFeedback.textContent = 'সঠিক ফলাফল টাইপ করুন';
                captchaFeedback.className = 'small mt-1 text-muted';
                modalConfirmBtn.setAttribute('disabled', 'disabled');

                if (hiddenCaptchaExpected) hiddenCaptchaExpected.value = captchaAnswer;
            }

            if (captchaInput) {
                captchaInput.addEventListener('input', function () {
                    const val = parseInt(captchaInput.value, 10);
                    if (val === captchaAnswer) {
                        captchaInput.classList.add('is-valid');
                        captchaInput.classList.remove('is-invalid');
                        captchaFeedback.textContent = 'যাচাই সফল হয়েছে! ✅';
                        captchaFeedback.className = 'small mt-1 text-success font-weight-bold';
                        modalConfirmBtn.removeAttribute('disabled');
                        if (hiddenCaptchaAnswer) hiddenCaptchaAnswer.value = captchaInput.value;
                    } else {
                        captchaInput.classList.remove('is-valid');
                        captchaInput.classList.add('is-invalid');
                        captchaFeedback.textContent = 'ভুল উত্তর! সঠিক যোগফল দিন';
                        captchaFeedback.className = 'small mt-1 text-danger';
                        modalConfirmBtn.setAttribute('disabled', 'disabled');
                    }
                });
            }

            // Apply Button Click
            if (applyBtn) {
                applyBtn.addEventListener('click', function () {
                    const checkedBoxes = document.querySelectorAll('.order-row-cb:checked');
                    if (checkedBoxes.length === 0 || !bulkSelect.value) return;

                    const actionText = bulkSelect.options[bulkSelect.selectedIndex].text;
                    modalCount.textContent = checkedBoxes.length;
                    modalAction.textContent = `"${actionText}"`;

                    if (bulkSelect.value === 'cancel') {
                        modalConfirmBtn.className = 'btn btn-danger font-weight-bold';
                    } else {
                        modalConfirmBtn.className = 'btn btn-primary font-weight-bold';
                    }

                    generateCaptcha();
                    modal.modal('show');
                });
            }

            // Modal Confirm & Submit Form
            if (modalConfirmBtn) {
                modalConfirmBtn.addEventListener('click', function () {
                    modal.modal('hide');
                    bulkForm.submit();
                });
            }
        });
    </script>
    @vite('resources/js/admin/orders.js')
@stop
