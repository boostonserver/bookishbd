@extends('adminlte::page')

@section('title', 'Dashboard (ড্যাশবোর্ড) | Granthobazar')

@section('content')
    {{-- Operational Attention Alerts (জরুরি নোটিশ) --}}
    @if($stats['pending_orders'] > 0 || $stats['low_stock_products'] > 0 || ($stats['pending_withdrawals'] ?? 0) > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="p-3 rounded border shadow-sm bg-white d-flex justify-content-between align-items-center flex-wrap" style="border-left: 5px solid #f59e0b !important;">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="badge badge-warning p-2 mr-2"><i class="fas fa-bell fa-lg"></i></span>
                        <div>
                            <strong class="text-dark d-block">Action Required (জরুরি মনোযোগ প্রয়োজন):</strong>
                            <span class="text-muted small">
                                @if($stats['pending_orders'] > 0)
                                    ⚠️ আপনার <strong>{{ $stats['pending_orders'] }}টি নতুন অর্ডার</strong> পেন্ডিং আছে যা কনফার্ম করা প্রয়োজন।
                                @endif
                                @if($stats['low_stock_products'] > 0)
                                    📉 <strong>{{ $stats['low_stock_products'] }}টি বইয়ের স্টক</strong> ৫টির নিচে নেমে গেছে!
                                @endif
                                @if(($stats['pending_withdrawals'] ?? 0) > 0)
                                    🪙 আপনার <strong>{{ $stats['pending_withdrawals'] }}টি পয়েন্ট উত্তোলন আবেদন</strong> অপেক্ষমান আছে (মোট ৳{{ number_format((float) $stats['pending_withdrawals_amount'], 0) }})।
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="mt-2 mt-md-0 d-flex flex-wrap gap-1" style="gap: 6px;">
                        @if($stats['pending_orders'] > 0)
                            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-sm btn-warning font-weight-bold shadow-sm">
                                <i class="fas fa-clock mr-1"></i> View Pending Orders
                            </a>
                        @endif
                        @if(($stats['pending_withdrawals'] ?? 0) > 0)
                            <a href="{{ route('admin.points.withdrawals.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning text-dark font-weight-bold shadow-sm">
                                <i class="fas fa-hand-holding-usd mr-1"></i> Point Withdrawals ({{ $stats['pending_withdrawals'] }})
                            </a>
                        @endif
                        @if($stats['low_stock_products'] > 0)
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary font-weight-bold shadow-sm">
                                <i class="fas fa-boxes mr-1"></i> Manage Stock
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Top 4 SaaS Statistic Cards --}}
    <div class="row mb-3">
        {{-- Total Revenue --}}
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 stat-card" style="border-radius: 10px; background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: #fff;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-light" style="letter-spacing: 0.5px; opacity: 0.9;">Total Sales (মোট রেভিনিউ)</span>
                            <h2 class="font-weight-bold my-2 text-white" style="font-size: 26px;">৳ {{ number_format($stats['total_sales'], 0) }}</h2>
                            <div class="small" style="opacity: 0.95;">
                                <span>আজকে: <strong>৳{{ number_format($stats['today_sales']) }}</strong></span> | 
                                <span>এই মাসে: <strong>৳{{ number_format($stats['month_sales']) }}</strong></span>
                            </div>
                        </div>
                        <div class="stat-icon-bg">
                            <i class="fas fa-wallet fa-2x" style="opacity: 0.35;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 stat-card" style="border-radius: 10px; background: linear-gradient(135deg, #065f46, #10b981); color: #fff;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-light" style="letter-spacing: 0.5px; opacity: 0.9;">Total Orders (মোট অর্ডার)</span>
                            <h2 class="font-weight-bold my-2 text-white" style="font-size: 26px;">{{ number_format($stats['total_orders']) }}</h2>
                            <div class="small" style="opacity: 0.95;">
                                <span class="badge badge-warning text-dark font-weight-bold px-2 py-1 mr-1">Pending: {{ $stats['pending_orders'] }}</span>
                                <span class="badge badge-light text-dark font-weight-bold px-2 py-1">Delivered: {{ $stats['delivered_orders'] }}</span>
                            </div>
                        </div>
                        <div class="stat-icon-bg">
                            <i class="fas fa-shopping-bag fa-2x" style="opacity: 0.35;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Books & Inventory --}}
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 stat-card" style="border-radius: 10px; background: linear-gradient(135deg, #854d0e, #eab308); color: #fff;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-light" style="letter-spacing: 0.5px; opacity: 0.9;">Book Catalog (বইয়ের স্টক)</span>
                            <h2 class="font-weight-bold my-2 text-white" style="font-size: 26px;">{{ number_format($stats['total_products']) }} Books</h2>
                            <div class="small" style="opacity: 0.95;">
                                @if($stats['low_stock_products'] > 0)
                                    <span class="badge badge-danger px-2 py-1 mr-1">Low Stock: {{ $stats['low_stock_products'] }}</span>
                                @else
                                    <span class="badge badge-light text-success px-2 py-1 mr-1">Stock Healthy</span>
                                @endif
                                <span>Authors: <strong>{{ $stats['total_authors'] }}</strong></span>
                            </div>
                        </div>
                        <div class="stat-icon-bg">
                            <i class="fas fa-book fa-2x" style="opacity: 0.35;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Customers --}}
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 stat-card" style="border-radius: 10px; background: linear-gradient(135deg, #4c1d95, #8b5cf6); color: #fff;">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-light" style="letter-spacing: 0.5px; opacity: 0.9;">Total Customers (পাঠক ও গ্রাহক)</span>
                            <h2 class="font-weight-bold my-2 text-white" style="font-size: 26px;">{{ number_format($stats['total_customers']) }}</h2>
                            <div class="small" style="opacity: 0.95;">
                                <span class="badge badge-light text-dark px-2 py-1 mr-1">+{{ $stats['new_customers_this_month'] }} this month</span>
                                <span>Publishers: <strong>{{ $stats['total_publishers'] }}</strong></span>
                            </div>
                        </div>
                        <div class="stat-icon-bg">
                            <i class="fas fa-users fa-2x" style="opacity: 0.35;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Action Hub --}}
    <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
        <div class="card-body p-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
            <span class="font-weight-bold text-dark"><i class="fas fa-bolt text-warning mr-1"></i> Quick Action Hub:</span>
            <div class="d-flex flex-wrap gap-2" style="gap: 8px;">
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-success font-weight-bold shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Add New Book
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary font-weight-bold shadow-sm">
                    <i class="fas fa-shopping-cart mr-1"></i> Manage Orders
                </a>
                <a href="{{ route('admin.offers.index') }}" class="btn btn-sm btn-info font-weight-bold shadow-sm">
                    <i class="fas fa-tag mr-1"></i> Special Offers
                </a>
                <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-sm btn-secondary font-weight-bold shadow-sm">
                    <i class="fas fa-truck mr-1"></i> Delivery Charges
                </a>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-dark font-weight-bold shadow-sm">
                    <i class="fas fa-user-friends mr-1"></i> Customers
                </a>
                <a href="{{ route('admin.points.withdrawals.index') }}" class="btn btn-sm btn-warning text-dark font-weight-bold shadow-sm">
                    <i class="fas fa-hand-holding-usd mr-1"></i> Point Withdrawals
                    @if(($stats['pending_withdrawals'] ?? 0) > 0)
                        <span class="badge badge-danger ml-1">{{ $stats['pending_withdrawals'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.profile.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold shadow-sm">
                    <i class="fas fa-user-shield mr-1"></i> My Profile
                </a>
            </div>
        </div>
    </div>

    {{-- Analytics & Charts Row --}}
    <div class="row mb-4">
        {{-- Monthly Sales Trend (8 Columns) --}}
        <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="card shadow-sm border h-100" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-chart-area mr-2 text-primary"></i>Sales & Orders Trend (গত ৬ মাসের সেলস ও অর্ডার গ্রাফ)
                    </h5>
                    <span class="badge badge-light border text-muted">Monthly Overview</span>
                </div>
                <div class="card-body p-3">
                    <div style="height: 310px; position: relative;">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order Status Breakdown (4 Columns) --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border h-100" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-chart-pie mr-2 text-info"></i>Order Distribution (অর্ডার স্ট্যাটাস)
                    </h5>
                    <span class="badge badge-light border text-muted">{{ $stats['total_orders'] }} Orders</span>
                </div>
                <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 230px; width: 100%; position: relative;">
                        <canvas id="orderStatusChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center flex-wrap gap-2 mt-3 text-center small" style="gap: 6px;">
                        <span class="badge badge-warning text-dark px-2 py-1">Pending: {{ $stats['pending_orders'] }}</span>
                        <span class="badge badge-info px-2 py-1">Processing: {{ $stats['processing_orders'] }}</span>
                        <span class="badge badge-primary px-2 py-1">Shipped: {{ $stats['shipped_orders'] }}</span>
                        <span class="badge badge-success px-2 py-1">Delivered: {{ $stats['delivered_orders'] }}</span>
                        <span class="badge badge-danger px-2 py-1">Cancelled: {{ $stats['cancelled_orders'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Data Tables: Recent Orders & Top Selling Books --}}
    <div class="row">
        {{-- Recent Orders (7 Columns) --}}
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="card shadow-sm border h-100" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-shopping-basket mr-2 text-success"></i>Recent Orders (সাম্প্রতিক অর্ডারসমূহ)
                    </h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-xs btn-outline-primary font-weight-bold px-2 py-1">
                        View All (সকল অর্ডার) <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover table-striped mb-0 text-sm align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer (গ্রাহক)</th>
                                <th>Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-weight-bold text-primary">
                                            {{ $order->order_number }}
                                        </a>
                                        <div class="text-muted small" style="font-size: 11px;">
                                            {{ $order->created_at?->format('d M, h:i A') }}
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark">{{ $order->customer?->name ?? $order->customer_name }}</strong>
                                        <div class="text-muted small" style="font-size: 11px;">
                                            <i class="fas fa-phone-alt mr-1"></i>{{ $order->customer_phone }}
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark">৳{{ number_format((float)$order->grand_total, 0) }}</strong>
                                        <div style="font-size: 10.5px;">
                                            @if($order->payment_status?->value === 'paid')
                                                <span class="text-success"><i class="fas fa-check-circle"></i> Paid</span>
                                            @else
                                                <span class="text-danger"><i class="fas fa-clock"></i> Unpaid</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-{{ $order->status->badgeClass() }} px-2 py-1" style="font-size: 11px;">
                                            {{ $order->status->label() }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-xs btn-outline-info font-weight-bold" title="অর্ডার বিস্তারিত">
                                            <i class="fas fa-eye mr-1"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block text-secondary"></i> কোনো অর্ডার পাওয়া যায়নি।
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Selling Books (5 Columns) --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border h-100" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-medal mr-2 text-warning"></i>Popular Books (জনপ্রিয় ও বিক্রিত বই)
                    </h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-xs btn-outline-primary font-weight-bold px-2 py-1">
                        Catalog <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($topProducts as $product)
                            <li class="list-group-item d-flex align-items-center justify-content-between p-3">
                                <div class="d-flex align-items-center">
                                    @php
                                        $coverImg = $product->primaryImage?->image_url ?? asset('images/book-placeholder.png');
                                    @endphp
                                    <div class="mr-3 position-relative" style="width: 44px; height: 58px; flex-shrink: 0; background: #f1f5f9; border-radius: 4px; overflow: hidden; border: 1px solid #e2e8f0;">
                                        <img src="{{ $coverImg }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;"
                                             onerror="this.src='https://placehold.co/80x110?text=Book'">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="text-dark font-weight-bold text-decoration-none d-block text-truncate" style="max-width: 180px;" title="{{ $product->name }}">
                                            {{ $product->name }}
                                        </a>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-user-edit mr-1"></i>{{ $product->authors->pluck('name')->implode(', ') ?: 'Unknown Author' }}
                                        </small>
                                        <span class="text-success font-weight-bold small">৳{{ number_format((float)$product->price, 0) }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="badge badge-primary px-2 py-1 font-weight-bold d-block mb-1" style="font-size: 11px;">
                                        {{ $product->total_sold ?? 0 }} Sold
                                    </span>
                                    @if($product->stock_quantity <= 5)
                                        <span class="badge badge-danger" style="font-size: 9.5px;">Stock: {{ $product->stock_quantity }}</span>
                                    @else
                                        <span class="badge badge-light border text-muted" style="font-size: 9.5px;">Stock: {{ $product->stock_quantity }}</span>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                <i class="fas fa-book-open fa-2x mb-2 d-block text-secondary"></i> কোনো বই পাওয়া যায়নি।
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }
        .stat-icon-bg {
            position: absolute;
            right: 15px;
            bottom: 15px;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Sales & Orders Trend Line Chart
            var salesMonths = @json($chartMonths);
            var salesData = @json($salesTrend);
            var ordersData = @json($ordersTrend);

            var ctxTrend = document.getElementById('salesTrendChart').getContext('2d');
            new Chart(ctxTrend, {
                type: 'line',
                data: {
                    labels: salesMonths,
                    datasets: [
                        {
                            label: 'Revenue (৳)',
                            data: salesData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.35,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Orders Count',
                            data: ordersData,
                            borderColor: '#10b981',
                            backgroundColor: 'transparent',
                            borderWidth: 2.5,
                            borderDash: [5, 5],
                            tension: 0.35,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Revenue (৳)'
                            },
                            ticks: {
                                callback: function(val) { return '৳' + val.toLocaleString(); }
                            },
                            grid: { color: '#f1f5f9' }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Orders'
                            },
                            grid: { drawOnChartArea: false }
                        },
                        x: {
                            grid: { color: '#f1f5f9' }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 6 }
                        }
                    }
                }
            });

            // 2. Order Status Donut Chart
            var ctxStatus = document.getElementById('orderStatusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [
                            {{ $stats['pending_orders'] }},
                            {{ $stats['processing_orders'] }},
                            {{ $stats['shipped_orders'] }},
                            {{ $stats['delivered_orders'] }},
                            {{ $stats['cancelled_orders'] }}
                        ],
                        backgroundColor: ['#f59e0b', '#06b6d4', '#3b82f6', '#10b981', '#ef4444'],
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>
@stop
