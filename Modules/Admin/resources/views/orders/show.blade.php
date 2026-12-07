@extends('adminlte::page')

@section('title', $order->order_number)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
        <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <h1 class="m-0 font-weight-bold">
                    <a href="{{ route('admin.orders.index') }}" class="text-muted mr-2" style="font-size: 18px;" title="অর্ডার তালিকায় ফিরে যান"><i class="fas fa-arrow-left"></i></a>
                    #{{ $order->order_number }}
                </h1>
                <small class="text-muted"><i class="fas fa-clock mr-1"></i>Placed {{ optional($order->placed_at)->format('d M Y, h:i A') }}</small>
            </div>
            @if($order->customer_id)
                <span class="badge badge-success px-3 py-1 font-weight-bold" style="font-size: 13px; border-radius: 6px;" title="নিবন্ধিত কাস্টমার অ্যাকাউন্ট (#{{ $order->customer_id }})">
                    <i class="fas fa-user-check mr-1"></i>নিবন্ধিত গ্রাহক (#{{ $order->customer_id }})
                </span>
            @else
                <span class="badge badge-secondary px-3 py-1 font-weight-bold" style="font-size: 13px; border-radius: 6px; background: #64748b;" title="গেস্ট অর্ডার (কোনো অ্যাকাউন্ট নেই)">
                    <i class="fas fa-user-clock mr-1"></i>গেস্ট অর্ডার (অ্যাকাউন্ট ছাড়া)
                </span>
            @endif
        </div>
        <div>
            @include('admin::orders.partials.status-badge', ['status' => $order->status])
        </div>
    </div>
@stop

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span>&times;</span></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Payment/order update failed.</strong>
        <ul class="mb-0 mt-2 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Items</h3></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Product</th><th>SKU</th><th class="text-right">Qty</th><th class="text-right">Unit</th><th class="text-right">Line total</th></tr></thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><strong>{{ $item->name }}</strong><br><span class="badge badge-{{ $item->line_type === 'preorder' ? 'info' : ($item->line_type === 'combo' ? 'warning' : 'success') }}">{{ strtoupper($item->line_type) }}</span>@if($item->preOrderConfiguration)<span class="badge badge-secondary ml-1">{{ strtoupper($item->preOrderConfiguration->status->value) }}</span>@endif @if($item->fulfillment_not_before)<br><small class="text-info">Release {{ $item->fulfillment_not_before->format('d M Y') }}</small>@endif</td>
                            <td><code>{{ $item->sku }}</code></td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ $order->currency }} {{ number_format((float) $item->unit_price, 0) }}</td>
                            <td class="text-right">{{ $order->currency }} {{ number_format((float) $item->line_total, 0) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="row justify-content-end"><div class="col-md-5">
                    <div class="d-flex justify-content-between"><span>Subtotal</span><strong>{{ $order->currency }} {{ number_format((float) $order->subtotal, 0) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Discount</span><strong>- {{ $order->currency }} {{ number_format((float) $order->discount_total, 0) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Shipping</span><strong>{{ $order->currency }} {{ number_format((float) $order->shipping_total, 0) }}</strong></div>
                    <hr>
                    <div class="d-flex justify-content-between h5"><span>Total</span><strong>{{ $order->currency }} {{ number_format((float) $order->grand_total, 0) }}</strong></div>
                    <div class="d-flex justify-content-between text-success"><span>Due now</span><strong>{{ $order->currency }} {{ number_format((float) $order->amount_due_now, 0) }}</strong></div>
                    <div class="d-flex justify-content-between text-muted"><span>Balance due</span><strong>{{ $order->currency }} {{ number_format((float) $order->balance_due, 0) }}</strong></div>
                    <div class="mt-2"><span class="badge badge-dark">{{ strtoupper($order->order_kind) }}</span>@if($order->contains_preorder)<span class="badge badge-info ml-1">PRE-ORDER: {{ strtoupper($order->preorder_fulfillment_status ?? 'pending') }}</span>@endif</div>
                </div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Status timeline</h3></div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($order->statusHistories->sortByDesc('created_at') as $history)
                        <div>
                            <i class="fas fa-history bg-blue"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="far fa-clock"></i> {{ optional($history->created_at)->format('d M Y, h:i A') }}</span>
                                <h3 class="timeline-header">{{ $history->to_status->label() }}</h3>
                                @if($history->note)<div class="timeline-body">{{ $history->note }}</div>@endif
                            </div>
                        </div>
                    @endforeach
                    <div><i class="far fa-clock bg-gray"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Update status</h3></div>
            <form id="order-status-form" action="{{ route('admin.orders.status.update', $order) }}" method="POST">
                @csrf @method('PATCH')
                <div class="card-body">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Courier</label>
                        <input name="courier_name" value="{{ $order->courier_name }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Tracking code</label>
                        <input name="tracking_code" value="{{ $order->tracking_code }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Timeline note</label>
                        <textarea name="note" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_customer_visible" value="1" id="is-customer-visible" class="form-check-input" checked>
                        <label for="is-customer-visible" class="form-check-label">Show timeline note to customer</label>
                    </div>
                    @if ($order->contains_preorder)
                        <div class="form-check mb-3">
                            <input type="checkbox" name="force_preorder_cancellation" value="1" id="force-preorder-cancellation" class="form-check-input">
                            <label for="force-preorder-cancellation" class="form-check-label text-danger">
                                Force pre-order cancellation override
                            </label>
                            <small class="form-text text-muted">Use only when an administrator must override the configured customer cancellation window. The status history remains auditable.</small>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Internal note</label>
                        <textarea name="admin_note" rows="3" class="form-control">{{ $order->admin_note }}</textarea>
                    </div>
                </div>
                <div class="card-footer"><button class="btn btn-primary btn-block">Save status</button></div>
            </form>
        </div>

        <div class="card card-outline card-success">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-credit-card mr-1"></i> Payments</h3>
                <span class="badge badge-{{ $order->payment_status->value === 'paid' ? 'success' : ($order->payment_status->value === 'partially_paid' ? 'warning' : 'secondary') }} ml-auto">
                    {{ strtoupper(str_replace('_', ' ', $order->payment_status->value)) }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr><th>Method</th><th>Status</th><th class="text-right">Amount</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($order->payments as $payment)
                            @php
                                $paymentStatus = $payment->status->value;
                                $paymentTheme = match ($paymentStatus) {
                                    'paid' => 'success',
                                    'partially_paid' => 'info',
                                    'pending' => 'warning text-dark',
                                    'failed', 'cancelled' => 'danger',
                                    'refund_pending' => 'warning',
                                    'refunded', 'partially_refunded' => 'dark',
                                    default => 'secondary',
                                };
                                $payload = is_array($payment->provider_payload) ? $payment->provider_payload : [];
                                $proofMeta = is_array($payload['proof'] ?? null) ? $payload['proof'] : null;
                                $proofUrl = $proofMeta && !empty($proofMeta['path'])
                                    ? route('admin.orders.payments.proof', [$order, $payment])
                                    : null;
                                $proofIsPdf = $proofMeta && str_contains(strtolower((string) ($proofMeta['mime_type'] ?? '')), 'pdf');
                                $methodEnum = \App\Enums\PaymentMethod::tryFrom((string) $payment->method);
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $methodEnum?->label() ?? strtoupper($payment->method) }}</strong>
                                    @if($payment->provider_transaction_id)
                                        <div class="mt-1"><span class="text-muted small">TrxID:</span> <code class="small font-weight-bold text-dark">{{ $payment->provider_transaction_id }}</code></div>
                                    @endif

                                    @if($payment->method === 'bkash_personal')
                                        @if(!empty($payload['sender_number']))
                                            <div class="small text-muted">Sender bKash: <strong class="text-dark font-mono">{{ $payload['sender_number'] }}</strong></div>
                                        @endif
                                        @if(!empty($payload['store_bkash_number']))
                                            <div class="small text-muted">Sent To: <span>{{ $payload['store_bkash_number'] }}</span></div>
                                        @endif
                                    @elseif($payment->method === 'bank_transfer')
                                        @if(!empty($payload['bank_name']))
                                            <div class="small text-muted">Bank: <strong class="text-dark">{{ $payload['bank_name'] }}</strong> @if(!empty($payload['account_number']))({{ $payload['account_number'] }})@endif</div>
                                        @endif
                                        @if(!empty($payload['sender_name']))
                                            <div class="small text-muted">Sender: <strong class="text-dark">{{ $payload['sender_name'] }}</strong></div>
                                        @endif
                                        @if(!empty($payload['transfer_type']))
                                            <div class="small text-muted">Channel: {{ $payload['transfer_type'] === 'branch_deposit' ? 'Branch Deposit Slip' : 'iBanking / App' }}</div>
                                        @endif
                                    @elseif($payment->method === 'bkash_merchant')
                                        @if($payment->provider_reference)
                                            <div class="small text-muted">Payment ID: <code class="small">{{ $payment->provider_reference }}</code></div>
                                        @endif
                                        @if(!empty($payload['customer_msisdn']))
                                            <div class="small text-muted">Customer Wallet: <span class="font-mono">{{ $payload['customer_msisdn'] }}</span></div>
                                        @endif
                                    @endif

                                    @if(!empty($payload['rejection']['reason']))
                                        <div class="alert alert-danger py-1 px-2 mt-1 mb-0 small">
                                            <strong>Rejected:</strong> {{ $payload['rejection']['reason'] }}
                                        </div>
                                    @endif

                                    @if($proofUrl)
                                        <div class="mt-2">
                                            @if($proofIsPdf)
                                                <a href="{{ $proofUrl }}" target="_blank" class="btn btn-xs btn-outline-info font-weight-bold">
                                                    <i class="fas fa-file-pdf mr-1"></i> View Payment Slip (PDF)
                                                </a>
                                            @else
                                                <button type="button"
                                                        class="btn btn-xs btn-outline-primary font-weight-bold js-view-proof"
                                                        data-proof-url="{{ $proofUrl }}">
                                                    <i class="fas fa-image mr-1"></i> View Screenshot Proof
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="align-top"><span class="badge badge-{{ $paymentTheme }}">{{ strtoupper(str_replace('_', ' ', $paymentStatus)) }}</span></td>
                                <td class="text-right align-top font-weight-bold">{{ $order->currency }} {{ number_format((float) $payment->amount, 0) }}</td>
                            </tr>
                            @if (in_array($paymentStatus, ['pending', 'unpaid', 'failed'], true) && auth('admin')->user()?->can('orders.update'))
                                <tr class="bg-light">
                                    <td colspan="3" class="p-3">
                                        <form method="POST" action="{{ route('admin.orders.payments.verify', [$order, $payment]) }}" class="mb-2">
                                            @csrf
                                            @method('PATCH')
                                            <div class="form-row align-items-end">
                                                <div class="col-md-5 mb-2">
                                                    <label class="small mb-1">Provider Transaction ID</label>
                                                    <input name="provider_transaction_id"
                                                           value="{{ $payment->provider_transaction_id ?? ($payload['submitted_trx_id'] ?? '') }}"
                                                           class="form-control form-control-sm"
                                                           maxlength="120"
                                                           autocomplete="off">
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label class="small mb-1">Reference</label>
                                                    <input name="provider_reference"
                                                           value="{{ $payment->provider_reference ?? ($payload['sender_number'] ?? $payload['sender_name'] ?? '') }}"
                                                           class="form-control form-control-sm"
                                                           maxlength="120"
                                                           autocomplete="off">
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <button class="btn btn-success btn-sm btn-block font-weight-bold" onclick="return confirm('আপনি কি নিশ্চিত যে এই পেমেন্টটি সঠিকভাবে রিসিভ হয়েছে?')">
                                                        <i class="fas fa-check mr-1"></i> Approve Paid
                                                    </button>
                                                </div>
                                            </div>
                                            @if ($order->status->value === 'pending')
                                                <div class="custom-control custom-checkbox mt-1">
                                                    <input type="hidden" name="auto_confirm_order" value="0">
                                                    <input type="checkbox" class="custom-control-input" id="autoConfirmOrder{{ $payment->id }}" name="auto_confirm_order" value="1" checked>
                                                    <label class="custom-control-label small text-muted" for="autoConfirmOrder{{ $payment->id }}">
                                                        অনুমোদনের সাথে সাথে অর্ডারটি <strong>Confirmed</strong> করুন
                                                    </label>
                                                </div>
                                            @endif
                                        </form>

                                        @if ($paymentStatus !== 'failed')
                                            <div class="border-top pt-2 mt-2">
                                                <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" data-toggle="collapse" data-target="#rejectForm{{ $payment->id }}">
                                                    <i class="fas fa-times-circle mr-1"></i> Reject Payment
                                                </button>
                                                <div id="rejectForm{{ $payment->id }}" class="collapse mt-2">
                                                    <form method="POST" action="{{ route('admin.orders.payments.reject', [$order, $payment]) }}" class="mb-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" name="reason" class="form-control" required maxlength="500"
                                                                   placeholder="বাতিলের কারণ লিখুন (যেমন: TrxID মেলেনি / টাকা আসেনি / ভুয়া রসিদ)">
                                                            <div class="input-group-append">
                                                                <button type="submit" class="btn btn-danger font-weight-bold" onclick="return confirm('এই পেমেন্টটি Reject করবেন?')">
                                                                    Confirm Reject
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr><td colspan="3" class="text-muted text-center py-3">No payment records.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($order->payment_status->value === 'partially_paid' && (float) $order->balance_due > 0 && auth('admin')->user()?->can('orders.update'))
                <div class="card-footer">
                    <h6 class="font-weight-bold">Record remaining/partial payment</h6>
                    <p class="small text-muted">Use this only after verifying the amount with the selected provider. It records accounting state; it does not call an external payment gateway.</p>
                    <form method="POST" action="{{ route('admin.orders.payments.store', $order) }}">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-4 mb-2">
                                <label class="small mb-1">Method</label>
                                <select name="method" class="form-control form-control-sm" required>
                                    @foreach (\App\Enums\PaymentMethod::cases() as $method)
                                        <option value="{{ $method->value }}" @selected($method === $order->payment_method)>{{ $method->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="small mb-1">Amount</label>
                                <input name="amount" type="number" min="0.01" step="0.01" max="{{ $order->balance_due }}" value="{{ $order->balance_due }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="small mb-1">Transaction ID</label>
                                <input name="provider_transaction_id" class="form-control form-control-sm" maxlength="120" autocomplete="off">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-7 mb-2">
                                <label class="small mb-1">Reference</label>
                                <input name="provider_reference" class="form-control form-control-sm" maxlength="120">
                            </div>
                            <div class="col-md-5 mb-2 d-flex align-items-end">
                                <button class="btn btn-success btn-sm btn-block" onclick="return confirm('Record this verified payment against the order?')">
                                    <i class="fas fa-plus-circle mr-1"></i> Record payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold"><i class="fas fa-user mr-1 text-primary"></i> Customer & shipping</h3>
                @if($order->customer_id)
                    <span class="badge badge-success px-2 py-1"><i class="fas fa-user-check mr-1"></i>গ্রাহক অ্যাকাউন্ট</span>
                @else
                    <span class="badge badge-secondary px-2 py-1"><i class="fas fa-user-clock mr-1"></i>গেস্ট অর্ডার</span>
                @endif
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong style="font-size: 15px;">{{ $order->customer_name }}</strong><br>
                            <a href="tel:{{ $order->customer_phone }}"><i class="fas fa-phone-alt text-muted mr-1"></i>{{ $order->customer_phone }}</a><br>
                            @if($order->customer_email)<a href="mailto:{{ $order->customer_email }}"><i class="fas fa-envelope text-muted mr-1"></i>{{ $order->customer_email }}</a><br>@endif
                        </div>
                        @if($order->customer_id)
                            <a href="{{ route('admin.customers.show', $order->customer_id) }}" target="_blank" class="btn btn-xs btn-outline-primary shadow-sm font-weight-bold" title="গ্রাহক প্রোফাইল ও বিস্তারিত অর্ডার দেখুন">
                                <i class="fas fa-external-link-alt mr-1"></i>গ্রাহক প্রোফাইল
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Point Reward Info --}}
                <div class="p-2 rounded bg-light border mb-3 small">
                    <div class="font-weight-bold text-dark mb-1"><i class="fas fa-coins text-warning mr-1"></i> রিওয়ার্ড পয়েন্ট স্ট্যাটাস:</div>
                    @if($order->customer_id)
                        @if($order->points_awarded)
                            <span class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i>{{ number_format($order->points_amount) }} পয়েন্ট গ্রাহকের অ্যাকাউন্টে জমা হয়েছে</span>
                        @else
                            <span class="text-muted"><i class="fas fa-hourglass-half mr-1"></i>অর্ডার Delivered হলে পয়েন্ট (আনুমানিক {{ round(($order->subtotal / 100) * max(1, (int) setting('points_per_100_taka', 100))) }} Pts) জমা হবে</span>
                        @endif
                    @else
                        <span class="text-danger"><i class="fas fa-exclamation-circle mr-1"></i>গেস্ট অর্ডার হওয়ায় এখনো কোনো গ্রাহক অ্যাকাউন্টে পয়েন্ট যুক্ত হয়নি।</span>
                    @endif
                </div>

                {{-- Guest Order Transfer Section --}}
                @if(!$order->customer_id)
                    @php
                        $rawPhone = preg_replace('/[^0-9]/', '', (string) $order->customer_phone);
                        $normPhone = strlen($rawPhone) >= 10 ? substr($rawPhone, -11) : $rawPhone;
                        $matchedCustomer = !empty($normPhone) ? \App\Models\Customer::where('phone', 'like', "%{$normPhone}")->first() : null;
                    @endphp

                    @if($matchedCustomer)
                        <div class="alert alert-success p-2 small mb-3">
                            <i class="fas fa-check-circle mr-1"></i> <strong>এই ফোন নম্বরে গ্রাহক অ্যাকাউন্ট পাওয়া গেছে:</strong>
                            <div class="font-weight-bold text-dark mt-1">{{ $matchedCustomer->name }} ({{ $matchedCustomer->phone }})</div>
                            <form method="POST" action="{{ route('admin.points.transfer-order') }}" class="mt-2">
                                @csrf
                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                <input type="hidden" name="customer_id" value="{{ $matchedCustomer->id }}">
                                <button type="submit" class="btn btn-sm btn-success font-weight-bold btn-block shadow-sm">
                                    <i class="fas fa-link mr-1"></i> ১-ক্লিকে অ্যাকাউন্টে লিঙ্ক ও পয়েন্ট দিন
                                </button>
                            </form>
                        </div>
                    @endif

                    <button type="button" class="btn btn-sm btn-outline-primary btn-block font-weight-bold mb-3" data-toggle="modal" data-target="#transferOrderModal">
                        <i class="fas fa-exchange-alt mr-1"></i> গ্রাহক অ্যাকাউন্টে ট্রান্সফার করুন
                    </button>
                @endif

                <hr>
                <div class="text-muted small font-weight-bold text-uppercase mb-1">ডেলিভারি ঠিকানা:</div>
                {{ $order->shipping_address_line_1 }}<br>
                @if($order->shipping_address_line_2){{ $order->shipping_address_line_2 }}<br>@endif
                {{ $order->shipping_area }}, {{ $order->shipping_district }}
                @if($order->shipping_postcode) - {{ $order->shipping_postcode }}@endif
            </div>
        </div>
    </div>
</div>

{{-- Transfer Order Modal --}}
<div class="modal fade" id="transferOrderModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-exchange-alt mr-1"></i> অর্ডার গ্রাহক অ্যাকাউন্টে ট্রান্সফার করুন
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.points.transfer-order') }}">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        অর্ডার #{{ $order->order_number }} ট্রান্সফার করলে এটি গ্রাহকের অ্যাকাউন্টে যুক্ত হবে এবং অর্ডারের রিওয়ার্ড পয়েন্ট গ্রাহকের ব্যালেন্সে জমা হবে।
                    </p>

                    <div class="form-group">
                        <label for="customerSearchInput" class="font-weight-bold">গ্রাহক সার্চ করুন (নাম/ফোন/ইমেইল)</label>
                        <input type="text" id="customerSearchInput" class="form-control" placeholder="গ্রাহকের নাম বা ফোন নম্বর লিখুন..." autocomplete="off">
                    </div>

                    <div id="customerSearchResults" class="list-group mb-3" style="max-height: 180px; overflow-y: auto; display: none;"></div>

                    <div class="form-group mb-0" id="selectedCustomerBox" style="display: none;">
                        <label class="font-weight-bold text-success">নির্বাচিত গ্রাহক:</label>
                        <div class="p-2 bg-light rounded border d-flex justify-content-between align-items-center">
                            <div>
                                <strong id="selectedCustomerName"></strong>
                                <div class="small text-muted" id="selectedCustomerPhone"></div>
                            </div>
                            <input type="hidden" name="customer_id" id="selectedCustomerId" required>
                            <span class="badge badge-success font-weight-bold">Selected</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                    <button type="submit" class="btn btn-primary font-weight-bold" id="confirmTransferBtn" disabled>
                        <i class="fas fa-check mr-1"></i> ট্রান্সফার নিশ্চিত করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Payment Proof Lightbox Modal --}}
<div class="modal fade" id="paymentProofModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-receipt mr-1 text-primary"></i> Payment Proof Screenshot</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center bg-light">
                <img id="paymentProofModalImg" src="" alt="Payment Proof" class="img-fluid rounded border" style="max-height: 75vh;">
            </div>
            <div class="modal-footer justify-content-between">
                <a id="paymentProofModalLink" href="#" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Open in New Tab
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    window.OrderAdminShow = { reloadAfterUpdate: true };

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.js-view-proof').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const url = this.getAttribute('data-proof-url');
                const img = document.getElementById('paymentProofModalImg');
                const link = document.getElementById('paymentProofModalLink');
                if (url && img && link) {
                    img.src = url;
                    link.href = url;
                    if (window.jQuery && typeof window.jQuery('#paymentProofModal').modal === 'function') {
                        window.jQuery('#paymentProofModal').modal('show');
                    } else {
                        window.open(url, '_blank');
                    }
                }
            });
        });
        const searchInput = document.getElementById('customerSearchInput');
        const resultsBox = document.getElementById('customerSearchResults');
        const selectedBox = document.getElementById('selectedCustomerBox');
        const selectedId = document.getElementById('selectedCustomerId');
        const selectedName = document.getElementById('selectedCustomerName');
        const selectedPhone = document.getElementById('selectedCustomerPhone');
        const confirmBtn = document.getElementById('confirmTransferBtn');

        let timeout = null;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value.trim();
                if (query.length < 2) {
                    resultsBox.style.display = 'none';
                    return;
                }

                timeout = setTimeout(() => {
                    fetch(`/admin/points/search-customers?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            resultsBox.innerHTML = '';
                            if (data.length === 0) {
                                resultsBox.innerHTML = '<div class="list-group-item text-muted small">কোনো গ্রাহক পাওয়া যায়নি।</div>';
                            } else {
                                data.forEach(c => {
                                    const a = document.createElement('a');
                                    a.className = 'list-group-item list-group-item-action py-2';
                                    a.href = '#';
                                    a.innerHTML = `<strong>${c.name}</strong> <span class="text-muted small">(${c.phone || c.email})</span> <span class="badge badge-warning float-right">${c.point_balance} Pts</span>`;
                                    a.onclick = function(e) {
                                        e.preventDefault();
                                        selectedId.value = c.id;
                                        selectedName.textContent = c.name;
                                        selectedPhone.textContent = c.phone || c.email;
                                        selectedBox.style.display = 'block';
                                        confirmBtn.removeAttribute('disabled');
                                        resultsBox.style.display = 'none';
                                    };
                                    resultsBox.appendChild(a);
                                });
                            }
                            resultsBox.style.display = 'block';
                        });
                }, 300);
            });
        }
    });
</script>
@vite('resources/js/admin/orders.js')
@stop
