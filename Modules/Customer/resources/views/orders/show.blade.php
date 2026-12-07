@extends('customer::layouts.app')

@section('title', 'অর্ডার #'.$order->order_number)

@section('page_header')
    @php
        $status = $order->status->value ?? (string) $order->status;
        $paymentStatus = $order->payment_status->value ?? (string) $order->payment_status;
    @endphp
    <div class="customer-page-header">
        <div>
            <a href="{{ route('customer.orders.index') }}" class="customer-back-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                অর্ডার তালিকায় ফিরুন
            </a>
            <span class="customer-page-eyebrow">অর্ডার বিবরণী</span>
            <h1 class="customer-page-title">#{{ $order->order_number }}</h1>
            <p class="customer-page-subtitle">অর্ডারের তারিখ: {{ optional($order->placed_at)->format('d M Y, h:i A') ?? 'উপলব্ধ নয়' }}</p>
        </div>
        <span class="customer-status customer-status--large customer-status--{{ Str::slug($status) }}">{{ Str::headline($status) }}</span>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <div class="row">
        <div class="col-xl-8">
            <section class="customer-card">
                <header class="customer-card__header">
                    <div>
                        <span class="customer-card__eyebrow">অর্ডারের বইসমূহ</span>
                        <h3>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                            ক্রয়কৃত বইসমূহ
                        </h3>
                    </div>
                </header>
                <div class="customer-card__body customer-card__body--flush">
                    <div class="table-responsive">
                        <table class="table customer-table mb-0">
                            <thead><tr><th>বইয়ের বিবরণ</th><th>পরিমাণ</th><th>একক মূল্য</th><th class="text-right">মোট টাকা</th></tr></thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td data-label="বইয়ের বিবরণ"><strong>{{ $item->name }}</strong><br><span class="customer-status customer-status--{{ Str::slug($item->line_type) }}">{{ Str::headline($item->line_type) }}</span>@if($item->preOrderConfiguration)<span class="customer-status customer-status--{{ Str::slug($item->preOrderConfiguration->status->value) }}">{{ $item->preOrderConfiguration->status->label() }}</span>@endif @if($item->fulfillment_not_before)<br><small class="text-muted">প্রত্যাশিত ডেলিভারি: {{ $item->fulfillment_not_before->format('d M Y') }}</small>@endif</td>
                                        <td data-label="পরিমাণ">{{ number_format($item->quantity) }} টি</td>
                                        <td data-label="একক মূল্য">{{ $order->currency }} {{ number_format((float) $item->unit_price, 0) }}</td>
                                        <td data-label="মোট টাকা" class="text-right"><strong>{{ $order->currency }} {{ number_format((float) $item->line_total, 0) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            @if ($order->statusHistories->isNotEmpty())
                <section class="customer-card">
                    <header class="customer-card__header">
                        <div>
                            <span class="customer-card__eyebrow">অগ্রগতি ট্র্যাকিং</span>
                            <h3>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                অর্ডার টাইমলাইন
                            </h3>
                        </div>
                    </header>
                    <div class="customer-card__body">
                        <ol class="customer-timeline">
                            @foreach ($order->statusHistories as $history)
                                @php($historyStatus = $history->to_status->value ?? $history->to_status ?? 'অর্ডার আপডেট')
                                <li>
                                    <span class="customer-timeline__marker" aria-hidden="true">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                    </span>
                                    <div><strong>{{ Str::headline((string) $historyStatus) }}</strong><span>{{ optional($history->created_at)->format('d M Y, h:i A') }}</span>@if ($history->note ?? false)<p>{{ $history->note }}</p>@endif</div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            @endif
        </div>

        <div class="col-xl-4">
            <aside class="customer-card customer-card--sticky">
                <header class="customer-card__header">
                    <div>
                        <span class="customer-card__eyebrow">পেমেন্ট ও ডেলিভারি</span>
                        <h3>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6"/><path d="M16 12h-6"/><path d="M10 16h4"/></svg>
                            অর্ডার সামারি
                        </h3>
                    </div>
                </header>
                <div class="customer-card__body">
                    <dl class="customer-summary-list">
                        <div><dt>অর্ডার স্ট্যাটাস</dt><dd><span class="customer-status customer-status--{{ Str::slug($status) }}">{{ Str::headline($status) }}</span></dd></div>
                        <div><dt>পেমেন্ট মাধ্যম</dt><dd>{{ $order->payment_method->bengaliLabel() }}</dd></div>
                        <div><dt>পেমেন্ট স্ট্যাটাস</dt><dd><span class="customer-status customer-status--{{ Str::slug($paymentStatus) }}">{{ Str::headline($paymentStatus) }}</span></dd></div>
                        @php
                            $customerLatestPayment = $order->payments
                                ->where('method', '!=', \App\Enums\PaymentMethod::Wallet->value)
                                ->sortByDesc('id')
                                ->first();
                        @endphp
                        @if($customerLatestPayment?->provider_transaction_id)
                            <div><dt>TrxID / রেফারেন্স</dt><dd><code style="font-size: 12px;">{{ $customerLatestPayment->provider_transaction_id }}</code></dd></div>
                        @endif
                        <div><dt>ট্র্যাকিং কোড</dt><dd>{{ $order->tracking_code ?: 'নির্ধারিত হয়নি' }}</dd></div>
                        <div><dt>অর্ডারের ধরন</dt><dd>{{ Str::headline($order->order_kind) }}</dd></div>
                        @if($order->contains_preorder)<div><dt>প্রি-অর্ডার স্ট্যাটাস</dt><dd>{{ Str::headline($order->preorder_fulfillment_status ?? 'pending') }}</dd></div>@endif
                        <div><dt>পরিশোধিত / প্রদেয়</dt><dd>{{ $order->currency }} {{ number_format((float) $order->amount_due_now, 0) }}</dd></div>
                        <div><dt>বকেয়া টাকা</dt><dd>{{ $order->currency }} {{ number_format((float) $order->balance_due, 0) }}</dd></div>
                        <div class="customer-summary-list__total"><dt>সর্বমোট টাকা</dt><dd>{{ $order->currency }} {{ number_format((float) $order->grand_total, 0) }}</dd></div>
                    </dl>

                    {{-- COMPLETE OR CHANGE PAYMENT CTA --}}
                    @if (! in_array($status, ['cancelled', 'refunded'], true) && ($paymentStatus === 'failed' || ($paymentStatus === 'pending' && $order->payment_method === \App\Enums\PaymentMethod::BkashMerchant)))
                        <div class="mt-3 pt-3 border-top">
                            <a href="{{ route('payments.status', ['order' => $order->public_id, 'token' => $order->access_token]) }}" class="customer-btn customer-btn--primary w-100" style="gap: 6px; background: #E2136E; border-color: #E2136E; color: #FFFFFF;">
                                {{ $paymentStatus === 'failed' ? 'পুনরায় পেমেন্ট সম্পন্ন করুন' : 'বিকাশ পেমেন্ট সম্পন্ন করুন / মাধ্যম বদলান' }}
                            </a>
                        </div>
                    @endif

                    {{-- INVOICE PRINT / PDF CTA --}}
                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('orders.invoice', $order->public_id) }}" target="_blank" class="customer-btn customer-btn--primary w-100" style="gap: 6px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                            চালান / PDF প্রিন্ট করুন
                        </a>
                    </div>

                    @if ($canCancelPreOrder ?? false)
                        <div class="mt-4 pt-3 border-top">
                            <div class="customer-alert customer-alert--warning mb-3" role="note">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                                <div>বাতিলকরণ প্রি-অর্ডার পলিসি অনুযায়ী কার্যকর হবে। ইতিমধ্যে অগ্রিম পরিশোধিত থাকলে প্রযোজ্য ফি কর্তন করে অবশিষ্ট অর্থ রিফান্ড করা হবে।</div>
                            </div>
                            <form method="POST" action="{{ route('customer.orders.cancel', $order->public_id) }}" onsubmit="return confirm('আপনি কি এই প্রি-অর্ডারটি বাতিল করতে চান? এটি আর পরিবর্তন করা যাবে না।');">
                                @csrf
                                <button type="submit" class="customer-btn customer-btn--outline w-100">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    প্রি-অর্ডার বাতিল করুন
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@stop
