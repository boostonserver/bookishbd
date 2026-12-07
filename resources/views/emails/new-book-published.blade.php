<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নতুন বই প্রকাশিত হয়েছে - Granthobazar</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #F8F5EE; margin: 0; padding: 20px 0; color: #181512; }
        .container { max-width: 600px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #EBE1CF; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .header { background: #181512; padding: 28px 30px; text-align: center; border-bottom: 3px solid #C9A84C; }
        .header h1 { color: #FAF5EA; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { color: #C9A84C; margin: 6px 0 0; font-size: 13px; }
        .content { padding: 32px 30px; }
        .greeting { font-size: 16px; font-weight: 600; color: #181512; margin-bottom: 12px; }
        .message-intro { font-size: 14px; line-height: 1.6; color: #5C5243; margin-bottom: 24px; }
        .book-card { display: flex; background: #FAF5EA; border: 1px solid #E5D5B8; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .book-cover { width: 100px; height: 140px; object-fit: cover; border-radius: 8px; border: 1.5px solid #C9A84C; margin-right: 18px; flex-shrink: 0; }
        .book-details { flex: 1; }
        .book-tag { display: inline-block; background: #C9A84C; color: #181512; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 999px; text-transform: uppercase; margin-bottom: 6px; }
        .book-title { font-size: 17px; font-weight: 700; color: #181512; margin: 0 0 6px 0; line-height: 1.3; }
        .book-meta { font-size: 13px; color: #736551; margin-bottom: 8px; }
        .book-price { font-size: 18px; font-weight: 800; color: #9A7318; margin-top: 6px; }
        .btn-view { display: inline-block; background: linear-gradient(135deg, #C9A84C, #A37C2C); color: #181512 !important; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 8px; text-align: center; box-shadow: 0 4px 12px rgba(201, 168, 76, 0.3); }
        .footer { background: #FAF5EA; padding: 20px 30px; text-align: center; border-top: 1px solid #EBE1CF; font-size: 12px; color: #8C7E6D; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Grantho<span style="color: #C9A84C;">bazar</span></h1>
            <p>আপনার প্রিয় লেখক ও প্রকাশনীর নতুন বই নোটিফিকেশন</p>
        </div>
        <div class="content">
            <div class="greeting">প্রিয় {{ $customer->name }},</div>
            <div class="message-intro">
                আপনার পছন্দের <strong>{{ $sourceName ?: ($sourceType === 'publisher' ? optional($product->publisher)->name : optional($product->authors->first())->name) }}</strong> এর একটি নতুন বই গ্রন্থবাজারে যুক্ত হয়েছে!
            </div>

            <table width="100%" cellpadding="0" cellspacing="0" style="background: #FAF5EA; border: 1px solid #E5D5B8; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
                <tr>
                    <td width="110" valign="top" style="padding-right: 15px;">
                        <img src="{{ $product->primary_image_url ?? asset('images/book-placeholder.png') }}" alt="{{ $product->name }}" style="width: 100px; height: 140px; object-fit: cover; border-radius: 8px; border: 1.5px solid #C9A84C; display: block;">
                    </td>
                    <td valign="top">
                        <span style="display: inline-block; background: #C9A84C; color: #181512; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; margin-bottom: 6px;">নতুন বই</span>
                        <h2 style="font-size: 18px; font-weight: 700; color: #181512; margin: 4px 0 6px 0;">{{ $product->name }}</h2>
                        @if($product->authors->isNotEmpty())
                            <div style="font-size: 13px; color: #736551; margin-bottom: 4px;"><strong>লেখক:</strong> {{ $product->authors->pluck('name')->join(', ') }}</div>
                        @endif
                        @if($product->publisher)
                            <div style="font-size: 13px; color: #736551; margin-bottom: 6px;"><strong>প্রকাশনী:</strong> {{ $product->publisher->name }}</div>
                        @endif
                        <div style="font-size: 18px; font-weight: 800; color: #9A7318;">৳{{ number_format($product->price ?? $product->regular_price ?? 0) }}</div>
                    </td>
                </tr>
            </table>

            <div style="text-align: center; margin: 28px 0 10px;">
                <a href="{{ route('products.show', $product->slug) }}" class="btn-view" style="color: #181512;">
                    📖 বইটি বিস্তারিত দেখুন ও অর্ডার করুন
                </a>
            </div>
        </div>
        <div class="footer">
            <p style="margin: 0 0 6px 0;">আপনি গ্রন্থবাজারে এই লেখক/প্রকাশনীকে ফলো করায় এই নোটিফিকেশনটি পেয়েছেন।</p>
            <p style="margin: 0;">&copy; {{ date('Y') }} Granthobazar. সর্বস্বত্ব সংরক্ষিত।</p>
        </div>
    </div>
</body>
</html>

