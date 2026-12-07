@extends('customer::layouts.app')

@section('title', 'আমার রিভিউ ও মতামত')

@section('page_header')
    <div class="customer-page-header">
        <div>
            <span class="customer-page-eyebrow">পণ্য মূল্যায়ন</span>
            <h1 class="customer-page-title">রেটিং ও রিভিউসমূহ</h1>
            <p class="customer-page-subtitle">আপনার প্রদান করা বইয়ের রিভিউ এবং অনুমোদনের বর্তমান স্ট্যাটাস দেখুন।</p>
        </div>
        <div class="customer-page-meta"><i class="fas fa-star" aria-hidden="true"></i><span>{{ $reviews->total() }} টি রিভিউ</span></div>
    </div>
@stop

@section('page_content')
    @include('customer::partials.feedback')

    <div class="customer-review-list">
        @forelse ($reviews as $review)
            <article class="customer-review-card">
                <header class="customer-review-card__header">
                    <div>
                        <span class="customer-review-card__icon" aria-hidden="true"><i class="fas fa-book"></i></span>
                        <div>
                            <h3>{{ $review->product?->name ?? 'বইটি বর্তমানে অনুপলব্ধ' }}</h3>
                            <div class="customer-rating" aria-label="{{ $review->rating }} out of 5 stars">
                                @for ($star = 1; $star <= 5; $star++)
                                    <i class="{{ $star <= $review->rating ? 'fas' : 'far' }} fa-star" aria-hidden="true"></i>
                                @endfor
                                <span>{{ $review->rating }}/৫</span>
                            </div>
                        </div>
                    </div>
                    <span class="customer-status customer-status--{{ Str::slug((string) $review->status) }}">
                        @if($review->status === 'approved')
                            অনুমোদিত
                        @elseif($review->status === 'pending')
                            অপেক্ষমান
                        @elseif($review->status === 'rejected')
                            বাতিল
                        @else
                            {{ Str::headline((string) $review->status) }}
                        @endif
                    </span>
                </header>
                <div class="customer-review-card__body">
                    @if ($review->title)<h4>{{ $review->title }}</h4>@endif
                    <p>{{ $review->body }}</p>
                    @if ($review->is_verified_purchase ?? false)
                        <span class="customer-verified-label"><i class="fas fa-check-circle" aria-hidden="true"></i> যাচাইকৃত ক্রেতা (Verified)</span>
                    @endif
                </div>
                <footer class="customer-review-card__footer">
                    <span>{{ optional($review->created_at)->format('d M Y') }}</span>
                    <form method="POST" action="{{ route('customer.reviews.destroy', $review->public_id) }}" data-confirm-form data-confirm-message="আপনি কি এই রিভিউটি স্থায়ীভাবে মুছে ফেলতে চান?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="customer-link-button customer-link-button--danger"><i class="fas fa-trash-alt" aria-hidden="true"></i> রিভিউ মুছুন</button>
                    </form>
                </footer>
            </article>
        @empty
            <div class="customer-empty-state">
                <span class="customer-empty-state__icon"><i class="far fa-star" aria-hidden="true"></i></span>
                <h3>এখনো কোনো রিভিউ দেননি</h3>
                <p>আপনার কেনা বইগুলোর মতামত ও রেটিং এখানে সংরক্ষিত থাকবে।</p>
            </div>
        @endforelse
    </div>

    @if ($reviews->hasPages())<div class="customer-pagination-wrap">{{ $reviews->onEachSide(1)->links() }}</div>@endif
@stop
