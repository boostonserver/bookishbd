<div class="table-responsive">
    <table class="table table-hover table-striped mb-0" id="ordersTable">
        <thead>
            <tr>
                <th style="width: 40px;" class="text-center">
                    <input type="checkbox" id="orderSelectAll" class="order-select-all" title="Select All (সবগুলো নির্বাচন করুন)">
                </th>
                <th>Order (অর্ডার নং)</th>
                <th>Customer (গ্রাহকের তথ্য)</th>
                <th class="text-center">Status (অবস্থা)</th>
                <th class="text-center">Payment (পেমেন্ট)</th>
                <th class="text-center">Items (আইটেম)</th>
                <th class="text-right">Total (মোট মূল্য)</th>
                <th>Placed (অর্ডারের সময়)</th>
                <th class="text-right" style="width: 90px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr id="order-row-{{ $order->id }}">
                    <td class="text-center align-middle">
                        <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-row-cb">
                    </td>
                    <td class="align-middle">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-weight-bold text-primary" style="font-size: 14.5px;">
                            #{{ $order->order_number }}
                        </a>
                        <div class="mt-1 d-flex align-items-center flex-wrap" style="gap: 4px;">
                            @if($order->contains_preorder)
                                <span class="badge badge-warning text-dark font-weight-bold"><i class="fas fa-bolt mr-1"></i>PRE-ORDER</span>
                            @elseif($order->contains_combo)
                                <span class="badge badge-info"><i class="fas fa-layer-group mr-1"></i>COMBO</span>
                            @else
                                <span class="badge badge-light border text-muted" style="font-size: 11px;">{{ strtoupper($order->order_kind) }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="align-middle">
                        <div class="d-flex align-items-center mb-1 flex-wrap" style="gap: 6px;">
                            <span class="font-weight-bold" style="font-size: 14px; color: #1e293b;">
                                {{ $order->customer_name }}
                            </span>
                            @if($order->customer_id)
                                <span class="badge badge-success px-2 py-0.5 text-white" style="font-size: 11px; font-weight: 600; border-radius: 4px;" title="নিবন্ধিত অ্যাকাউন্ট (#{{ $order->customer_id }})">
                                    <i class="fas fa-user-check mr-1"></i>অ্যাকাউন্ট
                                </span>
                            @else
                                <span class="badge badge-secondary px-2 py-0.5" style="font-size: 11px; font-weight: 500; border-radius: 4px; background-color: #64748b;" title="গেস্ট অর্ডার (কোনো অ্যাকাউন্ট নেই)">
                                    <i class="fas fa-user-clock mr-1"></i>গেস্ট
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center flex-wrap text-muted small" style="gap: 8px;">
                            <a href="tel:{{ $order->customer_phone }}" class="text-secondary" style="text-decoration: none;">
                                <i class="fas fa-phone-alt mr-1 text-primary small"></i>{{ $order->customer_phone }}
                            </a>
                            @if($order->customer_email)
                                <span class="d-none d-lg-inline text-muted text-truncate" style="max-width: 160px;" title="{{ $order->customer_email }}">
                                    <i class="fas fa-envelope mr-1 text-muted small"></i>{{ $order->customer_email }}
                                </span>
                            @endif
                        </div>
                        @if($order->customer_id)
                            <div class="mt-1 d-flex align-items-center flex-wrap" style="gap: 6px;">
                                <a href="{{ route('admin.customers.show', $order->customer_id) }}" target="_blank" class="text-primary font-weight-bold" style="font-size: 11px;" title="কাস্টমার প্রোফাইল ও পূর্ববর্তী অর্ডার দেখুন">
                                    <i class="fas fa-external-link-alt mr-1"></i>প্রোফাইল দেখুন
                                </a>
                                @if($order->points_awarded && $order->points_amount > 0)
                                    <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10.5px; background: #fef3c7; border: 1px solid #fde68a;" title="অর্ডারের অর্জিত রিওয়ার্ড পয়েন্ট">
                                        🪙 +{{ number_format($order->points_amount) }} Pts
                                    </span>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td class="text-center align-middle">
                        @include('admin::orders.partials.status-badge', ['status' => $order->status])
                    </td>
                    <td class="text-center align-middle">
                        @php
                            $pBadgeClass = match ($order->payment_status->value) {
                                'paid' => 'success',
                                'partially_paid' => 'info',
                                'pending' => 'warning text-dark',
                                'failed', 'cancelled' => 'danger',
                                default => 'secondary',
                            };
                            $tablePayment = $order->payments
                                ->where('method', '!=', 'wallet')
                                ->sortByDesc('id')
                                ->first();
                        @endphp
                        <span class="badge badge-{{ $pBadgeClass }}">
                            {{ ucfirst(str_replace('_', ' ', $order->payment_status->value)) }}
                        </span>
                        <small class="d-block text-muted mt-1">{{ $order->payment_method->label() }}</small>
                        @if($tablePayment?->provider_transaction_id)
                            <code class="d-block small text-dark">{{ $tablePayment->provider_transaction_id }}</code>
                        @endif
                        @if($order->payment_status->value === 'pending' && $order->payment_method->isManual())
                            <span class="badge badge-danger mt-1" style="font-size: 10px;">Verify Needed</span>
                        @endif
                    </td>
                    <td class="text-center align-middle">
                        <span class="badge badge-light border px-2 py-1 font-weight-bold">{{ $order->item_count }} টি বই</span>
                    </td>
                    <td class="text-right align-middle font-weight-bold">
                        <div style="font-size: 14.5px;">{{ $order->currency }} {{ number_format((float) $order->grand_total, 0) }}</div>
                        @if($order->balance_due > 0)
                            <div class="text-danger small font-weight-bold">বাকি: {{ number_format((float) $order->balance_due, 0) }}</div>
                        @endif
                    </td>
                    <td class="align-middle">
                        <small class="text-muted"><i class="fas fa-clock mr-1"></i>{{ optional($order->placed_at)->format('d M Y, h:i A') }}</small>
                    </td>
                    <td class="text-right align-middle">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary font-weight-bold shadow-sm" title="View Order Details">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-3x mb-3 text-muted d-block"></i>
                        কোনো অর্ডার পাওয়া যায়নি।
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="card-footer clearfix bg-white">
    {{ $orders->links() }}
</div>
