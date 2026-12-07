@extends('customer::layouts.app')

@section('title', 'আমার ওয়ালেট ব্যালেন্স ও লেনদেন')

@section('page_header')
    <div class="customer-page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="customer-page-eyebrow">আমার অ্যাকাউন্ট ও ব্যালেন্স</span>
            <h1 class="customer-page-title">আমার ওয়ালেট (My Wallet)</h1>
            <p class="customer-page-subtitle">ওয়ালেট ব্যালেন্স দিয়ে চেকআউটে বই অর্ডার করতে পারবেন অথবা ক্যাশ টাকা বিকাশ ও নগদে উত্তোলন করতে পারবেন।</p>
        </div>
        <div>
            <button type="button" class="customer-btn customer-btn--primary px-4 py-2" data-toggle="modal" data-target="#walletWithdrawModal" @if($walletBalance < $minWithdrawal) disabled title="উত্তোলনের জন্য কমপক্ষে ৳ {{ number_format($minWithdrawal, 0) }} প্রয়োজন" @endif>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> ক্যাশ উত্তোলনের আবেদন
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
        {{-- Card 1: Available Wallet Balance --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">বর্তমান ব্যালেন্স</span>
                    <strong>৳ {{ number_format($walletBalance, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">অর্ডারে ব্যবহারযোগ্য</span>
                </div>
            </article>
        </div>

        {{-- Card 2: Total Credited --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">সর্বমোট জমা</span>
                    <strong>৳ {{ number_format($totalCredited, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">বোনাস ও রিফান্ড</span>
                </div>
            </article>
        </div>

        {{-- Card 3: Total Spent / Withdrawn --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">মোট ব্যয় ও উত্তোলন</span>
                    <strong>৳ {{ number_format($totalSpent, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">অর্ডার বিল ও ক্যাশ আউট</span>
                </div>
            </article>
        </div>

        {{-- Card 4: Wallet Usage Rules --}}
        <div class="col-6 col-md-4 col-xl-3 mb-3">
            <article class="customer-stat-card">
                <span class="customer-stat-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </span>
                <div>
                    <span class="customer-stat-card__label">ওয়ালেট ব্যবহারের নিয়ম</span>
                    <strong style="font-size: 1.05rem; line-height: 1.3;">বোনাস: ৳{{ number_format($bonusAmount, 0) }}</strong>
                    <span class="small text-muted" style="font-size: 11px;">সর্বনিম্ন উত্তোলন: ৳{{ number_format($minWithdrawal, 0) }}</span>
                </div>
            </article>
        </div>
    </div>

    {{-- NAV TABS FOR HISTORY --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white p-0 border-bottom">
            <ul class="nav nav-tabs border-0" id="walletTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold text-dark px-4 py-3" id="ledger-tab" data-toggle="tab" href="#ledger-pane" role="tab">
                        <i class="fas fa-list-alt text-primary mr-1"></i> ওয়ালেটের লেনদেন বিবরণী (Ledger)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold text-dark px-4 py-3" id="withdrawals-tab" data-toggle="tab" href="#withdrawals-pane" role="tab">
                        <i class="fas fa-receipt text-success mr-1"></i> ক্যাশ উত্তোলনের আবেদনসমূহ (Withdrawals)
                        @if($pendingWithdrawalAmount > 0)
                            <span class="badge badge-warning text-dark ml-1">পেন্ডিং</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="tab-content" id="walletTabsContent">
                {{-- TAB 1: LEDGER --}}
                <div class="tab-pane fade show active" id="ledger-pane" role="tabpanel">
                    @if($transactions->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-wallet fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                            <p class="mb-0">এখনো কোনো ওয়ালেট লেনদেনের তথ্য নেই।</p>
                            <small>নতুন অ্যাকাউন্ট খুললে বা বোনাস পেলে স্বয়ংক্রিয়ভাবে ওয়ালেটে টাকা জমা হবে।</small>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-top-0">তারিখ ও সময়</th>
                                        <th class="border-top-0">বিবরণ</th>
                                        <th class="border-top-0">রেফারেন্স</th>
                                        <th class="border-top-0 text-right">টাকা (অ্যামাউন্ট)</th>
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
                                                <div class="small text-muted mt-0.5">
                                                    @if($trx->type === 'registration_bonus')
                                                        <span class="badge badge-success px-2 py-0">রেজিস্ট্রেশন বোনাস</span>
                                                    @elseif($trx->type === 'order_payment')
                                                        <span class="badge badge-info px-2 py-0">বই অর্ডার পেমেন্ট</span>
                                                    @elseif($trx->type === 'withdrawal')
                                                        <span class="badge badge-warning text-dark px-2 py-0">ক্যাশ উত্তোলন</span>
                                                    @elseif($trx->type === 'order_refund')
                                                        <span class="badge badge-secondary px-2 py-0">রিফান্ড</span>
                                                    @else
                                                        <span class="badge badge-light px-2 py-0">{{ $trx->type }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($trx->reference_id)
                                                    <span class="font-monospace text-muted small">#{{ $trx->reference_id }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                @if($trx->amount > 0)
                                                    <span class="font-weight-bold text-success" style="font-size: 15px;">+৳ {{ number_format($trx->amount, 0) }}</span>
                                                @else
                                                    <span class="font-weight-bold text-danger" style="font-size: 15px;">-৳ {{ number_format(abs($trx->amount), 0) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-right font-weight-bold text-dark">
                                                ৳ {{ number_format($trx->balance_after, 0) }}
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
                            <p class="mb-0">এখনো কোনো ক্যাশ উত্তোলনের আবেদন করেননি।</p>
                            @if($walletBalance >= $minWithdrawal)
                                <button type="button" class="btn btn-sm btn-success font-weight-bold mt-2" data-toggle="modal" data-target="#walletWithdrawModal">
                                    এখনই উত্তোলনের আবেদন করুন
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-top-0">আবেদনের তারিখ</th>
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
                                                <div class="small text-muted font-monospace">#{{ $w->public_id }}</div>
                                            </td>
                                            <td>
                                                <strong class="text-dark" style="font-size: 15px;">৳ {{ number_format((float) $w->amount, 0) }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border text-uppercase font-weight-bold">{{ $w->payment_method }}</span>
                                                <span class="font-weight-bold ml-1">{{ $w->account_number }}</span>
                                                @if($w->account_details)
                                                    <div class="small text-muted">{{ $w->account_details }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($w->status === 'pending')
                                                    <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i>পেন্ডিং (অপেক্ষমান)</span>
                                                @elseif($w->status === 'approved')
                                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>পরিশোধিত (Approved)</span>
                                                @elseif($w->status === 'rejected')
                                                    <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i>বাতিল (Rejected)</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($w->admin_trx_id)
                                                    <div class="small"><strong>TrxID:</strong> <span class="font-monospace text-primary">{{ $w->admin_trx_id }}</span></div>
                                                @endif
                                                @if($w->admin_note)
                                                    <div class="small text-muted">{{ $w->admin_note }}</div>
                                                @endif
                                                @if(!$w->admin_trx_id && !$w->admin_note)
                                                    <span class="text-muted small">—</span>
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

    {{-- WITHDRAW MODAL --}}
    <div class="modal fade" id="walletWithdrawModal" tabindex="-1" role="dialog" aria-labelledby="walletWithdrawModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <form action="{{ route('customer.wallet.withdraw') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom py-3 px-4" style="background: var(--customer-card-bg, #FFFFFF); border-radius: 14px 14px 0 0;">
                        <h5 class="modal-title font-weight-bold" id="walletWithdrawModalLabel" style="color: var(--customer-slate-900, #181512); font-size: 16px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 text-warning" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>ওয়ালেট ব্যালেন্স উত্তোলন করুন
                        </h5>
                        <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="alert alert-light border mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">আপনার বর্তমান ওয়ালেট ব্যালেন্স:</span>
                                <strong class="text-success font-weight-bold">৳ {{ number_format($walletBalance, 0) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between small text-muted mt-1">
                                <span>সর্বনিম্ন উত্তোলনের সীমা:</span>
                                <span>৳ {{ number_format($minWithdrawal, 0) }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="withdraw_amount" class="font-weight-bold">উত্তোলনের পরিমাণ (টাকায়) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">৳</span>
                                </div>
                                <input type="number" step="1" min="{{ $minWithdrawal }}" max="{{ $walletBalance }}" class="form-control form-control-lg font-weight-bold" id="withdraw_amount" name="amount" value="{{ old('amount', $walletBalance >= $minWithdrawal ? $minWithdrawal : '') }}" required placeholder="টাকার পরিমাণ লিখুন">
                            </div>
                            <small class="form-text text-muted">সর্বনিম্ন ৳ {{ number_format($minWithdrawal, 0) }} থেকে সর্বোচ্চ ৳ {{ number_format($walletBalance, 0) }} পর্যন্ত।</small>
                        </div>

                        <div class="form-group">
                            <label for="withdraw_payment_method" class="font-weight-bold">পেমেন্ট মাধ্যম নির্বাচন করুন <span class="text-danger">*</span></label>
                            <select name="payment_method" id="withdraw_payment_method" class="form-control" required>
                                <option value="bkash" {{ old('payment_method') === 'bkash' ? 'selected' : '' }}>বিকাশ (bKash Personal)</option>
                                <option value="nagad" {{ old('payment_method') === 'nagad' ? 'selected' : '' }}>নগদ (Nagad Personal)</option>
                                <option value="rocket" {{ old('payment_method') === 'rocket' ? 'selected' : '' }}>রকেট (Rocket)</option>
                                <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>ব্যাংক ট্রান্সফার (Bank Transfer)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="withdraw_account_number" class="font-weight-bold">টাকা পাওয়ার একাউন্ট / মোবাইল নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="account_number" id="withdraw_account_number" class="form-control font-weight-bold" value="{{ old('account_number', $customer->phone) }}" placeholder="যেমন: 01712345678" required>
                        </div>

                        <div class="form-group mb-0">
                            <label for="withdraw_account_details" class="font-weight-bold">অতিরিক্ত তথ্য (ঐচ্ছিক)</label>
                            <textarea name="account_details" id="withdraw_account_details" rows="2" class="form-control" placeholder="ব্যাংক নাম, ব্রাঞ্চ, রাউটিং ইত্যাদি (ব্যাংক ট্রান্সফার হলে আবশ্যক)">{{ old('account_details') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top-0" style="border-radius: 0 0 14px 14px;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল</button>
                        <button type="submit" class="customer-btn customer-btn--primary px-4 py-2" @if($walletBalance < $minWithdrawal) disabled @endif>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> আবেদন দাখিল করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
