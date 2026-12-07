@extends('adminlte::page')

@section('title', 'Customer Points Ledger (গ্রাহক পয়েন্ট তালিকা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-users mr-2 text-info"></i>Customer Points (গ্রাহকদের পয়েন্ট লেজার)</h1>
            <small class="text-muted">সকল নিবন্ধিত গ্রাহকের অর্জিত পয়েন্ট ব্যালেন্স ও ক্যাশ টাকার সমমূল্য পর্যবেক্ষণ করুন।</small>
        </div>
        <div>
            <a href="{{ route('admin.points.withdrawals.index') }}" class="btn btn-warning font-weight-bold shadow-sm mr-1">
                <i class="fas fa-hand-holding-usd mr-1"></i> Withdrawal Requests
            </a>
            <a href="{{ route('admin.points.settings') }}" class="btn btn-outline-secondary font-weight-bold shadow-sm">
                <i class="fas fa-sliders-h mr-1"></i> Point Settings
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- STATS CARDS --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 p-3" style="border-radius: 12px; background: #FAF5EA; border-left: 5px solid #f59e0b !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase small font-weight-bold text-muted">পয়েন্টধারী গ্রাহক</span>
                        <h3 class="font-weight-bold my-1 text-dark">{{ number_format($stats['total_customers_with_points']) }} জন</h3>
                        <span class="small text-muted">ব্যালেন্স > ০ পয়েন্ট</span>
                    </div>
                    <div class="p-3 bg-warning text-dark rounded-circle"><i class="fas fa-user-check fa-lg"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 p-3" style="border-radius: 12px; background: #EFF6FF; border-left: 5px solid #3b82f6 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase small font-weight-bold text-muted">চলমান মোট পয়েন্ট</span>
                        <h3 class="font-weight-bold my-1 text-primary">{{ number_format($stats['total_circulating_points']) }} Pts</h3>
                        <span class="small text-muted">গ্রাহকদের কাছে বর্তমান মোট পয়েন্ট</span>
                    </div>
                    <div class="p-3 bg-primary text-white rounded-circle"><i class="fas fa-coins fa-lg"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 p-3" style="border-radius: 12px; background: #ECFDF5; border-left: 5px solid #10b981 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase small font-weight-bold text-muted">মোট পয়েন্টের ক্যাশ মূল্য</span>
                        <h3 class="font-weight-bold my-1 text-success">৳ {{ number_format($stats['circulating_value_bdt'], 0) }}</h3>
                        <span class="small text-muted">গ্রাহকদের প্রদেয় দায় (Liability)</span>
                    </div>
                    <div class="p-3 bg-success text-white rounded-circle"><i class="fas fa-money-check-alt fa-lg"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100 p-3" style="border-radius: 12px; background: #F5F3FF; border-left: 5px solid #8b5cf6 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase small font-weight-bold text-muted">সর্বমোট পরিশোধিত ক্যাশ</span>
                        <h3 class="font-weight-bold my-1 text-purple" style="color: #8b5cf6;">৳ {{ number_format($stats['total_withdrawn_paid'], 0) }}</h3>
                        <span class="small text-muted">অনুমোদিত উইথড্রাল পেইড</span>
                    </div>
                    <div class="p-3 text-white rounded-circle" style="background: #8b5cf6;"><i class="fas fa-wallet fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- SEARCH & FILTER --}}
    <div class="card card-outline card-primary mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.points.customers') }}">
                <div class="row">
                    <div class="col-md-10 mb-2 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="গ্রাহকের নাম, ইমেইল বা ফোন নম্বর দিয়ে খুঁজুন...">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="submit" class="btn btn-primary flex-grow-1 mr-1 font-weight-bold">
                            <i class="fas fa-filter mr-1"></i> Search
                        </button>
                        @if(!empty($search))
                            <a href="{{ route('admin.points.customers') }}" class="btn btn-default" title="Reset Search">
                                <i class="fas fa-undo"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- CUSTOMER TABLE --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-body p-0">
            @if($customers->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-users-slash fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                    <p class="mb-0">কোনো গ্রাহকের তথ্য পাওয়া যায়নি।</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-top-0">গ্রাহক</th>
                                <th class="border-top-0">যোগাযোগ</th>
                                <th class="border-top-0 text-right">পয়েন্ট ব্যালেন্স</th>
                                <th class="border-top-0 text-right">টাকার সমমূল্য</th>
                                <th class="border-top-0 text-right">উত্তোলন রেকর্ড</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $pointService = app(\App\Services\Points\PointService::class);
                            @endphp
                            @foreach ($customers as $c)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $c->name }}</div>
                                        <div class="small text-muted">যোগদানের তারিখ: {{ $c->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div><i class="fas fa-phone-alt text-muted mr-1"></i>{{ $c->phone ?? 'N/A' }}</div>
                                        <div class="small text-muted"><i class="fas fa-envelope text-muted mr-1"></i>{{ $c->email }}</div>
                                    </td>
                                    <td class="text-right">
                                        <span class="font-weight-bold {{ $c->point_balance > 0 ? 'text-warning' : 'text-muted' }}" style="font-size: 16px;">
                                            🪙 {{ number_format($c->point_balance) }} Pts
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <span class="font-weight-bold {{ $c->point_balance > 0 ? 'text-success' : 'text-muted' }}" style="font-size: 16px;">
                                            ৳ {{ number_format($pointService->convertPointsToTaka($c->point_balance), 0) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        @php
                                            $withdrawnSum = $c->pointWithdrawals()->where('status', 'approved')->sum('amount_bdt');
                                        @endphp
                                        <span class="font-weight-bold text-dark">৳ {{ number_format((float) $withdrawnSum, 0) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
@stop
