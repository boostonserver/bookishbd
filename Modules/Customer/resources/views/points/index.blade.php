@extends('customer::layouts.app')

@section('title', 'আমার রিওয়ার্ড পয়েন্ট ও ক্যাশব্যাক')

@section('page_header')
    <div class="customer-page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="customer-page-eyebrow">রিওয়ার্ড ও ক্যাশব্যাক</span>
            <h1 class="customer-page-title">আমার রিওয়ার্ড পয়েন্ট (My Points)</h1>
            <p class="customer-page-subtitle">বই অর্ডার করে পয়েন্ট অর্জন করুন এবং তা ক্যাশ টাকায় রূপান্তর করে বিকাশ বা নগদে উত্তোলন করুন।</p>
        </div>
        <div>
            <button type="button" class="customer-btn customer-btn--primary px-4 py-2" data-toggle="modal" data-target="#withdrawModal" @if($pointBalance < $minPoints) disabled title="উত্তোলনের জন্য কমপক্ষে {{ $minPoints }} পয়েন্ট প্রয়োজন" @endif>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> পয়েন্ট উত্তোলনের আবেদন
            </button>
        </div>
    </div>
@stop

@section('page_content')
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <strong>অনুগ্রহ করে ফর্মের ত্রুটিগুলো সংশোধন করুন:</strong>
            <ul class="mb-0 mt-1 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- STATS CARDS --}}
    <div class="row customer-stat-grid mb-4">
        {{-- Card 1: Available Points & Cash Value --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 6v12"/><path d="M15 9.5a2.5 2.5 0 0 0-5 0c0 1.5 1.5 2 2.5 2.5s2.5 1 2.5 2.5a2.5 2.5 0 0 1-5 0"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">বর্তমান ব্যালেন্স</span>
                    <strong>{{ number_format($pointBalance) }} পয়েন্ট</strong>
                    <span class="small text-muted" style="font-size: 11px;">সমমূল্য: ৳ {{ number_format($takaEquivalent, 0) }}</span>
                </div>
            </article>
        </div>

        {{-- Card 2: Total Withdrawn --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">উত্তোলনকৃত ক্যাশ</span>
                    <strong>৳ {{ number_format($totalWithdrawnBdt, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">পরিশোধিত ক্যাশব্যাক</span>
                </div>
            </article>
        </div>

        {{-- Card 3: Lifetime Points Earned --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">সর্বমোট অর্জিত পয়েন্ট</span>
                    <strong>{{ number_format($totalEarned) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">অর্ডার ও রিওয়ার্ড থেকে</span>
                </div>
            </article>
        </div>

        {{-- Card 4: Rules & Rates --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">পয়েন্ট রেট চার্ট</span>
                    <strong style="font-size: 1.05rem; line-height: 1.3;">১০০ পয়েন্ট = ৳{{ number_format($takaPer100Points, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">উত্তোলন সীমা: {{ $minPoints }} পয়েন্ট</span>
                </div>
            </article>
        </div>
    </div>

    {{-- NAV TABS FOR HISTORY --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white p-0 border-bottom">
            <ul class="nav nav-tabs border-0" id="pointTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold text-dark px-4 py-3" id="ledger-tab" data-toggle="tab" href="#ledger-pane" role="tab">
                        <i class="fas fa-list-alt text-primary mr-1"></i> পয়েন্টের বিস্তারিত বিবরণী (Ledger)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold text-dark px-4 py-3" id="withdrawals-tab" data-toggle="tab" href="#withdrawals-pane" role="tab">
                        <i class="fas fa-receipt text-success mr-1"></i> উত্তোলনের আবেদনসমূহ (Withdrawals)
                        @if($pendingWithdrawalPoints > 0)
                            <span class="badge badge-warning text-dark ml-1">পেন্ডিং</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="tab-content" id="pointTabsContent">
                {{-- TAB 1: LEDGER --}}
                <div class="tab-pane fade show active" id="ledger-pane" role="tabpanel">
                    @if($transactions->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-coins fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                            <p class="mb-0">এখনো কোনো পয়েন্ট লেনদেনের তথ্য নেই।</p>
                            <small>বই অর্ডার করলেই স্বয়ংক্রিয়ভাবে পয়েন্ট জমা হবে।</small>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-top-0">তারিখ ও সময়</th>
                                        <th class="border-top-0">বিবরণ</th>
                                        <th class="border-top-0">সম্পর্কিত অর্ডার</th>
                                        <th class="border-top-0 text-right">পয়েন্ট</th>
                                        <th class="border-top-0 text-right">ব্যালেন্স</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $trx)
                                        <tr>
                                            <td class="text-muted small">
                                                {{ $trx->created_at->format('d M Y, h:i A') }}
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-dark">{{ $trx->description }}</span>
                                                <div class="small text-muted">
                                                    @if($trx->type === 'earned_order')
                                                        <span class="badge badge-success px-2 py-0">অর্ডার পয়েন্ট</span>
                                                    @elseif($trx->type === 'withdrawn')
                                                        <span class="badge badge-warning text-dark px-2 py-0">উত্তোলন ডেবিট</span>
                                                    @elseif($trx->type === 'refunded')
                                                        <span class="badge badge-info px-2 py-0">ফেরত / রিফান্ড</span>
                                                    @else
                                                        <span class="badge badge-secondary px-2 py-0">{{ $trx->type }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($trx->order)
                                                    <a href="{{ route('customer.orders.show', $trx->order->public_id) }}" class="font-weight-bold text-primary">
                                                        #{{ $trx->order->order_number }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                @if($trx->points > 0)
                                                    <span class="font-weight-bold text-success" style="font-size: 15px;">+{{ number_format($trx->points) }}</span>
                                                @else
                                                    <span class="font-weight-bold text-danger" style="font-size: 15px;">{{ number_format($trx->points) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-right font-weight-bold text-dark">
                                                {{ number_format($trx->balance_after) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                </div>

                {{-- TAB 2: WITHDRAWALS --}}
                <div class="tab-pane fade" id="withdrawals-pane" role="tabpanel">
                    @if($withdrawals->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-hand-holding-usd fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                            <p class="mb-0">এখনো কোনো উত্তোলনের আবেদন করেননি।</p>
                            @if($pointBalance >= $minPoints)
                                <button type="button" class="customer-btn customer-btn--primary px-3 py-1 mt-2" data-toggle="modal" data-target="#withdrawModal">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> এখনই উত্তোলনের আবেদন করুন
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-top-0">আবেদনের তারিখ</th>
                                        <th class="border-top-0">পয়েন্ট</th>
                                        <th class="border-top-0">টাকার পরিমাণ</th>
                                        <th class="border-top-0">পেমেন্ট মেথড ও নম্বর</th>
                                        <th class="border-top-0">স্ট্যাটাস</th>
                                        <th class="border-top-0">ট্রানজেকশন / নোট</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($withdrawals as $w)
                                        <tr>
                                            <td class="text-muted small">
                                                {{ $w->created_at->format('d M Y, h:i A') }}
                                            </td>
                                            <td class="font-weight-bold" style="color: var(--customer-accent-500, #B89635);">
                                                {{ number_format($w->points_requested) }} পয়েন্ট
                                            </td>
                                            <td class="font-weight-bold text-success" style="font-size: 15px;">
                                                ৳ {{ number_format((float) $w->amount_bdt, 0) }}
                                            </td>
                                            <td>
                                                <span class="badge badge-light border text-uppercase font-weight-bold">{{ $w->payment_method }}</span>
                                                <div class="font-weight-bold text-dark mt-1">{{ $w->account_number }}</div>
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
                                            <td class="small">
                                                @if(!empty($w->admin_trx_id))
                                                    <div>TrxID: <strong class="text-primary">{{ $w->admin_trx_id }}</strong></div>
                                                @endif
                                                @if(!empty($w->admin_note))
                                                    <div class="text-muted">{{ $w->admin_note }}</div>
                                                @endif
                                                @if(empty($w->admin_trx_id) && empty($w->admin_note))
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $withdrawals->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- WITHDRAWAL MODAL --}}
    <div class="modal fade" id="withdrawModal" tabindex="-1" role="dialog" aria-labelledby="withdrawModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <div class="modal-header border-bottom py-3 px-4" style="background: var(--customer-card-bg, #FFFFFF); border-radius: 14px 14px 0 0;">
                    <h5 class="modal-title font-weight-bold" id="withdrawModalLabel" style="color: var(--customer-slate-900, #181512); font-size: 16px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 text-warning" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 6v12"/><path d="M15 9.5a2.5 2.5 0 0 0-5 0c0 1.5 1.5 2 2.5 2.5s2.5 1 2.5 2.5a2.5 2.5 0 0 1-5 0"/></svg>পয়েন্ট উত্তোলনের আবেদন
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('customer.points.withdraw') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <i class="fas fa-info-circle mr-1"></i> বর্তমান ব্যালেন্স: <strong>{{ number_format($pointBalance) }} পয়েন্ট (৳ {{ number_format($takaEquivalent, 0) }})</strong>। সর্বনিম্ন উত্তোলন: <strong>{{ $minPoints }} পয়েন্ট</strong>।
                        </div>

                        {{-- Points to withdraw --}}
                        <div class="form-group">
                            <label for="pointsInput" class="font-weight-bold text-dark">উত্তোলনকৃত পয়েন্টের সংখ্যা <span class="text-danger">*</span></label>
                            <input type="number" name="points" id="pointsInput" class="form-control form-control-lg" min="{{ $minPoints }}" max="{{ $pointBalance }}" value="{{ old('points', $pointBalance >= $minPoints ? $pointBalance : '') }}" required placeholder="e.g. {{ $minPoints }}">
                            <div class="mt-2 text-success font-weight-bold" id="convertedAmountPreview" style="font-size: 15px;">
                                ৳ <span id="convertedTaka">0</span> টাকা পাবেন
                            </div>
                        </div>

                        {{-- Payment Method --}}
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">পেমেন্ট মেথড সিলেক্ট করুন <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-4">
                                    <label class="btn btn-outline-primary btn-block text-center p-2" style="border-radius: 8px;">
                                        <input type="radio" name="payment_method" value="bkash" {{ old('payment_method', 'bkash') === 'bkash' ? 'checked' : '' }}>
                                        <div class="font-weight-bold mt-1">bKash</div>
                                        <small class="text-muted">পার্সোনাল</small>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="btn btn-outline-danger btn-block text-center p-2" style="border-radius: 8px;">
                                        <input type="radio" name="payment_method" value="nagad" {{ old('payment_method') === 'nagad' ? 'checked' : '' }}>
                                        <div class="font-weight-bold mt-1">Nagad</div>
                                        <small class="text-muted">পার্সোনাল</small>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="btn btn-outline-purple btn-block text-center p-2" style="border-radius: 8px; border-color: #8b5cf6; color: #8b5cf6;">
                                        <input type="radio" name="payment_method" value="rocket" {{ old('payment_method') === 'rocket' ? 'checked' : '' }}>
                                        <div class="font-weight-bold mt-1">Rocket</div>
                                        <small class="text-muted">পার্সোনাল</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Account Number --}}
                        <div class="form-group">
                            <label for="accountNumber" class="font-weight-bold text-dark">টাকা পাওয়ার একাউন্ট নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="account_number" id="accountNumber" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('account_number', $customer->phone) }}" required>
                        </div>

                        {{-- Notes --}}
                        <div class="form-group mb-0">
                            <label for="accountDetails" class="font-weight-bold text-dark">অতিরিক্ত নোট বা বিবরণ (ঐচ্ছিক)</label>
                            <textarea name="account_details" id="accountDetails" class="form-control" rows="2" placeholder="যেমন: ব্যাংক একাউন্ট হলে ব্যাংকের নাম, শাখা ও রাউটিং নম্বর">{{ old('account_details') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="customer-btn customer-btn--primary px-4 py-2" id="withdrawSubmitBtn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> আবেদন সাবমিট করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pointsInput = document.getElementById('pointsInput');
        const convertedTaka = document.getElementById('convertedTaka');
        const ratePer100 = {{ $takaPer100Points }};

        function updateConversion() {
            if (!pointsInput) return;
            const pts = parseInt(pointsInput.value, 10) || 0;
            const taka = (pts / 100) * ratePer100;
            convertedTaka.textContent = Math.round(taka).toLocaleString('en-US');
        }

        if (pointsInput) {
            pointsInput.addEventListener('input', updateConversion);
            updateConversion();
        }
    });
</script>
@endpush
