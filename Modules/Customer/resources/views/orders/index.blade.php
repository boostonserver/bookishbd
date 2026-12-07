@extends('customer::layouts.app')

@section('title', 'My Orders')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">ক্রয় ইতিহাস</span>
            <h1 class="customer-page-title">আমার অর্ডারসমূহ</h1>
            <p class="customer-page-subtitle">আপনার সকল অর্ডারের অগ্রগতি, পেমেন্ট স্ট্যাটাস এবং ডেলিভারি বিবরণী দেখুন।</p>
        </div>
        <div class="customer-page-meta">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>{{ $orders->total() }} টি অর্ডার</span>
        </div>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <section class="customer-card">
        <header class="customer-card__header d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <span class="customer-card__eyebrow">অর্ডার হিস্ট্রি</span>
                <h3>
                    @if(($type ?? null) === 'preorder')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        প্রি-অর্ডারসমূহ
                    @elseif(($type ?? null) === 'regular')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        সাধারণ অর্ডারসমূহ
                    @else
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C9A84C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6"/><path d="M16 12h-6"/><path d="M10 16h4"/></svg>
                        সকল অর্ডার
                    @endif
                </h3>
            </div>
            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                <a href="{{ route('customer.orders.index') }}" class="customer-btn customer-btn--sm {{ empty($type) ? 'customer-btn--primary' : 'customer-btn--outline' }}">
                    সকল ({{ $allCount ?? 0 }})
                </a>
                <a href="{{ route('customer.orders.index', ['type' => 'regular']) }}" class="customer-btn customer-btn--sm {{ ($type ?? null) === 'regular' ? 'customer-btn--primary' : 'customer-btn--outline' }}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    রেগুলার ({{ $regularCount ?? 0 }})
                </a>
                <a href="{{ route('customer.orders.index', ['type' => 'preorder']) }}" class="customer-btn customer-btn--sm {{ ($type ?? null) === 'preorder' ? 'customer-btn--primary' : 'customer-btn--outline' }}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    প্রি-অর্ডার ({{ $preorderCount ?? 0 }})
                </a>
            </div>
        </header>
        <div class="customer-card__body customer-card__body--flush">
            <div class="table-responsive">
                <table class="table customer-table mb-0">
                    <thead><tr><th>অর্ডার নম্বর</th><th>বইয়ের সংখ্যা</th><th>স্ট্যাটাস</th><th>পেমেন্ট</th><th>মোট টাকা</th><th>অর্ডারের তারিখ</th><th class="text-right">পদক্ষেপ</th></tr></thead>
                    <tbody>
                    @forelse ($orders as $order)
                        @php
                            $status = $order->status->value ?? (string) $order->status;
                            $paymentStatus = $order->payment_status->value ?? (string) $order->payment_status;
                        @endphp
                        <tr>
                            <td data-label="অর্ডার নম্বর"><strong>{{ $order->order_number }}</strong><br><small class="text-muted">{{ Str::headline($order->order_kind) }}</small></td>
                            <td data-label="বইয়ের সংখ্যা">{{ number_format($order->items_count) }} টি</td>
                            <td data-label="স্ট্যাটাস"><span class="customer-status customer-status--{{ Str::slug($status) }}">{{ Str::headline($status) }}</span></td>
                            <td data-label="পেমেন্ট"><span class="customer-status customer-status--{{ Str::slug($paymentStatus) }}">{{ Str::headline($paymentStatus) }}</span></td>
                            <td data-label="মোট টাকা"><strong>{{ $order->currency }} {{ number_format((float) $order->grand_total, 0) }}</strong></td>
                            <td data-label="অর্ডারের তারিখ">{{ optional($order->placed_at)->format('d M Y') ?? 'উপলব্ধ নয়' }}</td>
                            <td data-label="পদক্ষেপ" class="text-right"><a class="customer-btn customer-btn--sm customer-btn--outline" href="{{ route('customer.orders.show', $order->public_id) }}">বিস্তারিত</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="customer-empty-state"><span class="customer-empty-state__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span><h3>কোনো অর্ডার পাওয়া যায়নি</h3><p>আপনার অর্ডারসমূহ এখানে দেখতে পাবেন।</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($orders->hasPages())<footer class="customer-card__footer">{{ $orders->onEachSide(1)->links() }}</footer>@endif
    </section>
@stop
