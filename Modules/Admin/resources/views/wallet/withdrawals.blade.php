@extends('adminlte::page')

@section('title', 'Wallet Withdrawals (ওয়ালেট উত্তোলন ব্যবস্থাপনা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-wallet mr-2 text-success"></i>Wallet Withdrawals (ওয়ালেট উত্তোলন ব্যবস্থাপনা)</h1>
            <small class="text-muted">গ্রাহকদের ওয়ালেট ক্যাশ উত্তোলনের আবেদন যাচাই, বিকাশ/নগদ পেমেন্ট ও অনুমোদন করুন।</small>
        </div>
        <div>
            <a href="{{ route('admin.settings.index') }}#wallet-settings" class="btn btn-outline-secondary font-weight-bold shadow-sm mr-1">
                <i class="fas fa-sliders-h mr-1"></i> Wallet Settings (সেটিংস)
            </a>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-primary font-weight-bold shadow-sm">
                <i class="fas fa-users mr-1"></i> Customer List
            </a>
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

    {{-- STAT CARDS --}}
    <div class="row mb-4">
        {{-- Card 1: Pending --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.wallet.withdrawals.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'pending') active-metric-amber @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">অপেক্ষমান আবেদন (Pending)</span>
                            <h3 class="font-weight-bold my-1 text-warning">{{ number_format($counts['pending']) }}টি</h3>
                            <span class="small text-danger font-weight-bold">৳ {{ number_format((float) $counts['pending_amount'], 0) }} প্রদেয়</span>
                        </div>
                        <div class="metric-icon-circle bg-warning-soft">
                            <i class="fas fa-clock fa-lg text-warning"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 2: Approved --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.wallet.withdrawals.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'approved') active-metric-green @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">পরিশোধিত (Approved)</span>
                            <h3 class="font-weight-bold my-1 text-success">{{ number_format($counts['approved']) }}টি</h3>
                            <span class="small text-muted"><i class="fas fa-check-double text-success mr-1"></i>সফলভাবে পরিশোধিত</span>
                        </div>
                        <div class="metric-icon-circle bg-success-soft">
                            <i class="fas fa-check-circle fa-lg text-success"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 3: Rejected --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.wallet.withdrawals.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'rejected') active-metric-danger @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">বাতিলকৃত (Rejected)</span>
                            <h3 class="font-weight-bold my-1 text-danger">{{ number_format($counts['rejected']) }}টি</h3>
                            <span class="small text-muted"><i class="fas fa-undo text-danger mr-1"></i>টাকা ওয়ালেটে ফেরত</span>
                        </div>
                        <div class="metric-icon-circle bg-danger-soft">
                            <i class="fas fa-times-circle fa-lg text-danger"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Card 4: Total --}}
        <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
            <a href="{{ route('admin.wallet.withdrawals.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'all') active-metric-blue @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">মোট আবেদন (Total)</span>
                            <h3 class="font-weight-bold my-1 text-primary">{{ number_format($counts['all']) }}টি</h3>
                            <span class="small text-muted">সর্বমোট উত্তোলনের রেকর্ড</span>
                        </div>
                        <div class="metric-icon-circle bg-primary-soft">
                            <i class="fas fa-history fa-lg text-primary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- MAIN CONTENT CARD --}}
    <div class="card card-outline card-primary shadow-sm" style="border-radius: 8px;">
        <div class="card-header bg-white border-bottom p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                {{-- WordPress-Style Status Tabs --}}
                <ul class="nav nav-pills wp-status-pills m-0">
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('admin.wallet.withdrawals.index', ['status' => 'all', 'search' => $search]) }}">
                            All <span class="badge {{ $status === 'all' ? 'badge-light text-primary' : 'badge-secondary' }} ml-1">{{ $counts['all'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('admin.wallet.withdrawals.index', ['status' => 'pending', 'search' => $search]) }}">
                            Pending <span class="badge {{ $status === 'pending' ? 'badge-light text-warning' : 'badge-warning text-dark' }} ml-1">{{ $counts['pending'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('admin.wallet.withdrawals.index', ['status' => 'approved', 'search' => $search]) }}">
                            Approved <span class="badge {{ $status === 'approved' ? 'badge-light text-success' : 'badge-success' }} ml-1">{{ $counts['approved'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status === 'rejected' ? 'active' : '' }}" href="{{ route('admin.wallet.withdrawals.index', ['status' => 'rejected', 'search' => $search]) }}">
                            Rejected <span class="badge {{ $status === 'rejected' ? 'badge-light text-danger' : 'badge-danger' }} ml-1">{{ $counts['rejected'] }}</span>
                        </a>
                    </li>
                </ul>

                {{-- Search Filter Form --}}
                <form action="{{ route('admin.wallet.withdrawals.index') }}" method="GET" class="d-flex align-items-center gap-2 m-0">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="input-group input-group-sm" style="width: 280px;">
                        <input type="text" name="search" class="form-control" placeholder="গ্রাহক, ফোন বা ট্রানজেকশন খুঁজুন..." value="{{ $search }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                            @if(!empty($search))
                                <a href="{{ route('admin.wallet.withdrawals.index', ['status' => $status]) }}" class="btn btn-default text-danger" title="ক্লিয়ার ফিল্টার"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            @if($withdrawals->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                    <p class="mb-0 font-weight-bold">কোনো উত্তোলনের আবেদন পাওয়া যায়নি।</p>
                    <small>গ্রাহকরা তাদের ওয়ালেট ব্যালেন্স উইথড্র করলে এখানে তালিকা দেখতে পাবেন।</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-top-0" style="width: 130px;">আবেদন আইডি</th>
                                <th class="border-top-0">গ্রাহক তথ্য</th>
                                <th class="border-top-0">টাকার পরিমাণ</th>
                                <th class="border-top-0">পেমেন্ট মাধ্যম ও অ্যাকাউন্ট</th>
                                <th class="border-top-0">স্ট্যাটাস</th>
                                <th class="border-top-0">অনুমোদন / পেমেন্ট নোট</th>
                                <th class="border-top-0 text-right" style="width: 170px;">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($withdrawals as $w)
                                <tr>
                                    <td>
                                        <span class="font-monospace font-weight-bold text-dark">#{{ substr($w->public_id, -8) }}</span>
                                        <div class="small text-muted">{{ $w->created_at->format('d M Y, h:i A') }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($w->customer)
                                                <div>
                                                    <a href="{{ route('admin.customers.show', $w->customer->id) }}" class="font-weight-bold text-primary">
                                                        {{ $w->customer->name }}
                                                    </a>
                                                    <div class="small text-muted">
                                                        <i class="fas fa-phone-alt text-secondary mr-1"></i>{{ $w->customer->phone ?? 'N/A' }}
                                                    </div>
                                                    <div class="small text-muted" style="font-size: 11px;">
                                                        বর্তমান ওয়ালেট: <strong class="text-success">৳ {{ number_format((float) $w->customer->wallet_balance, 0) }}</strong>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">হিসাব পাওয়া যায়নি</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark" style="font-size: 16px;">৳ {{ number_format((float) $w->amount, 0) }}</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-light border text-uppercase font-weight-bold">{{ $w->payment_method }}</span>
                                            <span class="font-weight-bold ml-1 text-primary" style="font-size: 14px;">{{ $w->account_number }}</span>
                                        </div>
                                        @if($w->account_details)
                                            <div class="small text-muted mt-1" style="font-size: 11px;">{{ $w->account_details }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($w->status === 'pending')
                                            <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i>পেন্ডিং</span>
                                        @elseif($w->status === 'approved')
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i>পরিশোধিত</span>
                                        @elseif($w->status === 'rejected')
                                            <span class="badge badge-danger px-2 py-1"><i class="fas fa-times mr-1"></i>বাতিল</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($w->admin_trx_id)
                                            <div class="small"><strong>TrxID:</strong> <span class="font-monospace text-primary">{{ $w->admin_trx_id }}</span></div>
                                        @endif
                                        @if($w->processor)
                                            <div class="small text-muted">বাই: {{ $w->processor->name }}</div>
                                        @endif
                                        @if($w->admin_note)
                                            <div class="small text-muted font-italic">{{ $w->admin_note }}</div>
                                        @endif
                                        @if(!$w->admin_trx_id && !$w->admin_note)
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if($w->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-success font-weight-bold shadow-sm" data-toggle="modal" data-target="#approveModal-{{ $w->id }}">
                                                <i class="fas fa-check mr-1"></i> অনুমোদন
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold ml-1" data-toggle="modal" data-target="#rejectModal-{{ $w->id }}">
                                                <i class="fas fa-times"></i>
                                            </button>

                                            {{-- Approve Modal --}}
                                            <div class="modal fade text-left" id="approveModal-{{ $w->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                                        <form action="{{ route('admin.wallet.withdrawals.approve', $w->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header bg-success text-white">
                                                                <h5 class="modal-title font-weight-bold"><i class="fas fa-check-circle mr-1"></i> ওয়ালেট উত্তোলন অনুমোদন ও TrxID প্রদান</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="alert alert-light border mb-3">
                                                                    <div><strong>গ্রাহক:</strong> {{ $w->customer?->name }} ({{ $w->customer?->phone }})</div>
                                                                    <div><strong>প্রদেয় টাকা:</strong> <span class="text-success font-weight-bold">৳ {{ number_format((float) $w->amount, 0) }}</span></div>
                                                                    <div><strong>পেমেন্ট মেথড:</strong> <span class="text-uppercase font-weight-bold">{{ $w->payment_method }}</span> &rarr; {{ $w->account_number }}</div>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label class="font-weight-bold">বিকাশ/নগদ পেমেন্ট ট্রানজেকশন আইডি (TrxID) <span class="text-danger">*</span></label>
                                                                    <input type="text" name="admin_trx_id" class="form-control font-weight-bold font-monospace" placeholder="যেমন: 9J3K8L2M1" required>
                                                                    <small class="form-text text-muted">গ্রাহকের অ্যাকাউন্টে টাকা পাঠানোর পর TrxID টি এখানে প্রদান করুন।</small>
                                                                </div>

                                                                <div class="form-group mb-0">
                                                                    <label class="font-weight-bold">অ্যাডমিন নোট (ঐচ্ছিক)</label>
                                                                    <textarea name="admin_note" class="form-control" rows="2" placeholder="প্রয়োজনীয় কোনো নোট থাকলে লিখুন"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল</button>
                                                                <button type="submit" class="btn btn-success font-weight-bold px-4">
                                                                    <i class="fas fa-check mr-1"></i> অনুমোদন সম্পন্ন করুন
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Reject Modal --}}
                                            <div class="modal fade text-left" id="rejectModal-{{ $w->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                                        <form action="{{ route('admin.wallet.withdrawals.reject', $w->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title font-weight-bold"><i class="fas fa-times-circle mr-1"></i> ওয়ালেট উত্তোলন আবেদন বাতিল করুন</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="alert alert-warning">
                                                                    <i class="fas fa-info-circle mr-1"></i>
                                                                    আবেদনটি বাতিল করলে গ্রাহকের <strong>৳ {{ number_format((float) $w->amount, 0) }}</strong> স্বয়ংক্রিয়ভাবে তার ওয়ালেট ব্যালেন্সে ফেরত জমা হবে।
                                                                </div>

                                                                <div class="form-group mb-0">
                                                                    <label class="font-weight-bold">বাতিল করার সুনির্দিষ্ট কারণ <span class="text-danger">*</span></label>
                                                                    <textarea name="rejection_reason" class="form-control" rows="3" placeholder="যেমন: অ্যাকাউন্ট নম্বর ভুল বা তথ্য সঠিক নয়" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল</button>
                                                                <button type="submit" class="btn btn-danger font-weight-bold px-4">
                                                                    <i class="fas fa-undo mr-1"></i> বাতিল ও টাকা ফেরত দিন
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">সম্পন্ন</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top">
                    {{ $withdrawals->links() }}
                </div>
            @endif
        </div>
    </div>
@stop

@section('css')
<style>
    .metric-stat-card {
        border-radius: 12px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        border-left: 4px solid transparent !important;
    }
    .metric-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08) !important;
    }
    .active-metric-amber { border-left-color: #f59e0b !important; background: #fffdf5; }
    .active-metric-green { border-left-color: #10b981 !important; background: #f0fdf4; }
    .active-metric-danger { border-left-color: #ef4444 !important; background: #fef2f2; }
    .active-metric-blue { border-left-color: #3b82f6 !important; background: #eff6ff; }
    .metric-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-warning-soft { background: #fef3c7; }
    .bg-success-soft { background: #dcfce7; }
    .bg-danger-soft { background: #fee2e2; }
    .bg-primary-soft { background: #dbeafe; }
    .wp-status-pills .nav-link {
        color: #64748b;
        font-weight: 600;
        font-size: 13px;
        border-radius: 6px;
        padding: 5px 12px;
        margin-right: 4px;
    }
    .wp-status-pills .nav-link.active {
        background-color: #2271b1;
        color: #fff;
    }
</style>
@stop
