@extends('adminlte::page')

@section('title', 'Point Withdrawals (পয়েন্ট উত্তোলন ব্যবস্থাপনা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-hand-holding-usd mr-2 text-warning"></i>Point Withdrawals (পয়েন্ট উত্তোলন ব্যবস্থাপনা)</h1>
            <small class="text-muted">গ্রাহকদের রিওয়ার্ড পয়েন্ট উত্তোলনের আবেদন যাচাই, বিকাশ/নগদ পেমেন্ট ও অনুমোদন করুন।</small>
        </div>
        <div>
            <a href="{{ route('admin.points.settings') }}" class="btn btn-outline-secondary font-weight-bold shadow-sm mr-1">
                <i class="fas fa-sliders-h mr-1"></i> Point Settings (সেটিংস)
            </a>
            <a href="{{ route('admin.points.customers') }}" class="btn btn-primary font-weight-bold shadow-sm">
                <i class="fas fa-users mr-1"></i> Customer Balances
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
            <a href="{{ route('admin.points.withdrawals.index', ['status' => 'pending']) }}" class="text-decoration-none">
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
            <a href="{{ route('admin.points.withdrawals.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'approved') active-metric-green @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">পরিশোধিত (Approved)</span>
                            <h3 class="font-weight-bold my-1 text-success">{{ number_format($counts['approved']) }}টি</h3>
                            <span class="small text-muted"><i class="fas fa-check-double text-success mr-1"></i>সফলভাবে পরিশোধ</span>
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
            <a href="{{ route('admin.points.withdrawals.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'rejected') active-metric-danger @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">বাতিলকৃত (Rejected)</span>
                            <h3 class="font-weight-bold my-1 text-danger">{{ number_format($counts['rejected']) }}টি</h3>
                            <span class="small text-muted"><i class="fas fa-undo text-danger mr-1"></i>পয়েন্ট ফেরত দেওয়া হয়েছে</span>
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
            <a href="{{ route('admin.points.withdrawals.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 metric-stat-card @if($status === 'all') active-metric-blue @endif">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-uppercase small font-weight-bold text-muted" style="letter-spacing: 0.5px;">সর্বমোট আবেদন (Total)</span>
                            <h3 class="font-weight-bold my-1 text-dark">{{ number_format($counts['all']) }}টি</h3>
                            <span class="small text-muted"><i class="fas fa-layer-group text-primary mr-1"></i>সকল উত্তোলনের রেকর্ড</span>
                        </div>
                        <div class="metric-icon-circle bg-primary-soft">
                            <i class="fas fa-list-alt fa-lg text-primary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- WORDPRESS STYLE STATUS TABS --}}
    <ul class="subsubsub wp-status-tabs mb-3">
        <li class="all"><a href="{{ route('admin.points.withdrawals.index') }}" @class(['current' => $status === 'all'])>All (সকল আবেদন) <span class="count">({{ number_format($counts['all']) }})</span></a> |</li>
        <li class="pending"><a href="{{ route('admin.points.withdrawals.index', ['status' => 'pending']) }}" @class(['current' => $status === 'pending'])>Pending (অপেক্ষমান) <span class="count">({{ number_format($counts['pending']) }})</span></a> |</li>
        <li class="approved"><a href="{{ route('admin.points.withdrawals.index', ['status' => 'approved']) }}" @class(['current' => $status === 'approved'])>Approved (পরিশোধিত) <span class="count">({{ number_format($counts['approved']) }})</span></a> |</li>
        <li class="rejected"><a href="{{ route('admin.points.withdrawals.index', ['status' => 'rejected']) }}" @class(['current' => $status === 'rejected'])>Rejected (বাতিল) <span class="count">({{ number_format($counts['rejected']) }})</span></a></li>
    </ul>

    {{-- FILTER & SEARCH CARD --}}
    <div class="card card-outline card-primary mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.points.withdrawals.index') }}">
                @if($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="row">
                    <div class="col-md-9 mb-2 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="গ্রাহকের নাম, ইমেইল, ফোন নম্বর, একাউন্ট নম্বর বা TrxID দিয়ে খুঁজুন...">
                        </div>
                    </div>
                    <div class="col-md-3 d-flex">
                        <button type="submit" class="btn btn-primary flex-grow-1 mr-1 font-weight-bold">
                            <i class="fas fa-filter mr-1"></i> Search (খুঁজুন)
                        </button>
                        @if(!empty($search) || $status !== 'all')
                            <a href="{{ route('admin.points.withdrawals.index') }}" class="btn btn-default" title="Reset Filters">
                                <i class="fas fa-undo"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-body p-0">
            @if($withdrawals->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                    <p class="mb-0">কোনো উত্তোলনের আবেদন পাওয়া যায়নি।</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-top-0">আইডি ও তারিখ</th>
                                <th class="border-top-0">গ্রাহকের বিবরণ</th>
                                <th class="border-top-0">পয়েন্ট ও টাকা</th>
                                <th class="border-top-0">পেমেন্ট মেথড ও নম্বর</th>
                                <th class="border-top-0">স্ট্যাটাস</th>
                                <th class="border-top-0">পেমেন্ট রেফারেন্স</th>
                                <th class="border-top-0 text-right">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($withdrawals as $w)
                                <tr>
                                    <td>
                                        <span class="badge badge-light border font-weight-bold" style="font-family: monospace;">
                                            #{{ substr($w->public_id, -8) }}
                                        </span>
                                        <div class="small text-muted mt-1">
                                            {{ $w->created_at->format('d M Y, h:i A') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $w->customer->name }}</div>
                                        <div class="small text-muted"><i class="fas fa-phone-alt mr-1"></i>{{ $w->customer->phone ?? 'N/A' }}</div>
                                        <div class="small text-muted"><i class="fas fa-envelope mr-1"></i>{{ $w->customer->email }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-warning" style="font-size: 15px;">
                                            🪙 {{ number_format($w->points_requested) }} Pts
                                        </div>
                                        <div class="font-weight-bold text-success" style="font-size: 16px;">
                                            ৳ {{ number_format((float) $w->amount_bdt, 0) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary text-uppercase px-2 py-1 font-weight-bold">{{ $w->payment_method }}</span>
                                        <div class="font-weight-bold text-dark mt-1" style="font-size: 15px; letter-spacing: 0.5px;">
                                            {{ $w->account_number }}
                                        </div>
                                        @if(!empty($w->account_details))
                                            <div class="small text-muted" style="max-width: 200px;">{{ $w->account_details }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($w->status === 'pending')
                                            <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold">
                                                <i class="fas fa-clock mr-1"></i> অপেক্ষমান (Pending)
                                            </span>
                                        @elseif($w->status === 'approved')
                                            <span class="badge badge-success px-2 py-1 font-weight-bold">
                                                <i class="fas fa-check-circle mr-1"></i> পরিশোধিত (Paid)
                                            </span>
                                        @elseif($w->status === 'rejected')
                                            <span class="badge badge-danger px-2 py-1 font-weight-bold">
                                                <i class="fas fa-times-circle mr-1"></i> বাতিল (Rejected)
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($w->admin_trx_id))
                                            <div>TrxID: <strong class="text-primary">{{ $w->admin_trx_id }}</strong></div>
                                        @endif
                                        @if(!empty($w->admin_note))
                                            <div class="small text-muted">{{ $w->admin_note }}</div>
                                        @endif
                                        @if($w->processed_at)
                                            <div class="small text-muted">তারিখ: {{ $w->processed_at->format('d M Y') }}</div>
                                        @endif
                                        @if(empty($w->admin_trx_id) && empty($w->admin_note))
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if($w->isPending())
                                            <button type="button" class="btn btn-sm btn-success font-weight-bold mr-1 approve-btn" 
                                                data-id="{{ $w->id }}"
                                                data-public-id="{{ $w->public_id }}"
                                                data-customer="{{ $w->customer->name }}"
                                                data-amount="৳ {{ number_format((float) $w->amount_bdt, 0) }}"
                                                data-method="{{ strtoupper($w->payment_method) }}"
                                                data-account="{{ $w->account_number }}">
                                                <i class="fas fa-check mr-1"></i> পরিশোধ
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger reject-btn"
                                                data-id="{{ $w->id }}"
                                                data-public-id="{{ $w->public_id }}"
                                                data-customer="{{ $w->customer->name }}"
                                                data-points="{{ number_format($w->points_requested) }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @else
                                            <span class="badge badge-light border text-muted">Completed</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $withdrawals->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- APPROVE MODAL --}}
    <div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <div class="modal-header bg-success text-white border-0">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-check-circle mr-1"></i> উইথড্রাল অনুমোদন ও ট্রানজেকশন রেকর্ড
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="approveForm" method="POST" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="p-3 rounded bg-light border mb-3">
                            <div>গ্রাহক: <strong id="approveCustomerName"></strong></div>
                            <div>প্রদেয় টাকা: <strong class="text-success" id="approveAmount" style="font-size: 16px;"></strong></div>
                            <div>মাধ্যম ও নম্বর: <strong class="text-primary" id="approveAccount"></strong></div>
                        </div>

                        <div class="form-group">
                            <label for="adminTrxId" class="font-weight-bold">বিকাশ/নগদ/ব্যাংক Transaction ID (TrxID) <span class="text-danger">*</span></label>
                            <input type="text" name="admin_trx_id" id="adminTrxId" class="form-control form-control-lg" placeholder="e.g. BL90X981A7" required>
                            <small class="form-text text-muted">গ্রাহকের বিকাশ বা নগদে টাকা পাঠানোর পর প্রাপ্ত TrxID এখানে দিন।</small>
                        </div>

                        <div class="form-group mb-0">
                            <label for="adminNote" class="font-weight-bold">অ্যাডমিন নোট (ঐচ্ছিক)</label>
                            <textarea name="admin_note" id="adminNote" class="form-control" rows="2" placeholder="প্রয়োজনীয় কোনো নোট থাকলে লিখুন..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-success font-weight-bold px-4">
                            <i class="fas fa-check mr-1"></i> নিশ্চিত করছি (Mark as Paid)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- REJECT MODAL --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-times-circle mr-1"></i> উইথড্রাল আবেদন বাতিল ও পয়েন্ট ফেরত
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="rejectForm" method="POST" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="alert alert-warning py-2 px-3 small mb-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i> আবেদনটি বাতিল করলে <strong><span id="rejectPoints"></span> পয়েন্ট</strong> স্বয়ংক্রিয়ভাবে গ্রাহকের ব্যালেন্সে রিফান্ড হয়ে যাবে।
                        </div>

                        <div class="form-group mb-0">
                            <label for="rejectReason" class="font-weight-bold">বাতিল করার কারণ <span class="text-danger">*</span></label>
                            <textarea name="reason" id="rejectReason" class="form-control" rows="3" placeholder="যেমন: ভুল বিকাশ নম্বর, বিকাশ একাউন্ট সক্রিয় নয় ইত্যাদি..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-danger font-weight-bold px-4">
                            <i class="fas fa-times mr-1"></i> বাতিল ও পয়েন্ট ফেরত দিন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .metric-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .metric-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        border-color: #cbd5e1 !important;
    }
    .metric-stat-card.active-metric-amber {
        border: 2px solid #f59e0b !important;
        background: #fffbeb;
    }
    .metric-stat-card.active-metric-green {
        border: 2px solid #10b981 !important;
        background: #f0fdf4;
    }
    .metric-stat-card.active-metric-danger {
        border: 2px solid #ef4444 !important;
        background: #fef2f2;
    }
    .metric-stat-card.active-metric-blue {
        border: 2px solid #3b82f6 !important;
        background: #eff6ff;
    }
    .metric-icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .bg-warning-soft { background-color: #fef3c7; }
    .bg-success-soft { background-color: #ecfdf5; }
    .bg-danger-soft  { background-color: #fef2f2; }
    .bg-primary-soft { background-color: #eff6ff; }

    .wp-status-tabs {
        list-style: none;
        padding: 0;
        margin: 8px 0 16px 0;
        font-size: 13.5px;
        color: #64748b;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .wp-status-tabs li { display: inline; }
    .wp-status-tabs li a {
        color: #3b82f6;
        text-decoration: none;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .wp-status-tabs li a:hover { background: #e2e8f0; color: #1e293b; }
    .wp-status-tabs li a.current { font-weight: 700; color: #0f172a; background: #e2e8f0; }
    .wp-status-tabs .count { color: #64748b; font-weight: normal; }
</style>
@stop

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Approve Modal Wiring
        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const customer = this.getAttribute('data-customer');
                const amount = this.getAttribute('data-amount');
                const method = this.getAttribute('data-method');
                const account = this.getAttribute('data-account');

                document.getElementById('approveCustomerName').textContent = customer;
                document.getElementById('approveAmount').textContent = amount;
                document.getElementById('approveAccount').textContent = `${method} (${account})`;
                document.getElementById('adminTrxId').value = '';
                document.getElementById('adminNote').value = '';

                document.getElementById('approveForm').action = `/admin/points/withdrawals/${id}/approve`;
                $('#approveModal').modal('show');
            });
        });

        // Reject Modal Wiring
        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const points = this.getAttribute('data-points');

                document.getElementById('rejectPoints').textContent = points;
                document.getElementById('rejectReason').value = '';

                document.getElementById('rejectForm').action = `/admin/points/withdrawals/${id}/reject`;
                $('#rejectModal').modal('show');
            });
        });
    });
</script>
@endpush
