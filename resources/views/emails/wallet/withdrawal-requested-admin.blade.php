<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Wallet Withdrawal Request</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f4f7f6; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #065f46, #10b981); padding: 30px 25px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: bold; letter-spacing: 0.5px;">Granthobazar</h1>
                            <p style="color: #d1fae5; margin: 5px 0 0 0; font-size: 14px;">ওয়ালেট ক্যাশ উত্তোলন সংক্রান্ত নোটিফিকেশন</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 30px 25px;">
                            <div style="background-color: #ecfdf5; border-left: 4px solid #10b981; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
                                <strong style="color: #065f46; font-size: 15px;">⚠️ নতুন ওয়ালেট উত্তোলনের আবেদন জমা পড়েছে</strong>
                                <p style="margin: 4px 0 0 0; color: #047857; font-size: 13px;">একজন গ্রাহক তার ওয়ালেট ব্যালেন্স থেকে ক্যাশ টাকা উত্তোলনের আবেদন পাঠিয়েছেন।</p>
                            </div>

                            <table width="100%" cellspacing="0" cellpadding="8" style="font-size: 14px; border-collapse: collapse; margin-bottom: 25px;">
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td width="35%" style="color: #64748b; font-weight: 600;">আবেদন আইডি:</td>
                                    <td style="color: #1e293b; font-weight: bold;">#{{ $withdrawal->public_id }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">গ্রাহকের নাম:</td>
                                    <td style="color: #1e293b; font-weight: bold;">{{ $withdrawal->customer->name }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">গ্রাহকের ফোন:</td>
                                    <td style="color: #1e293b;">{{ $withdrawal->customer->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">গ্রাহকের ইমেইল:</td>
                                    <td style="color: #1e293b;">{{ $withdrawal->customer->email }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">প্রদেয় টাকা (Amount):</td>
                                    <td style="color: #16a34a; font-weight: bold; font-size: 18px;">৳ {{ number_format((float) $withdrawal->amount, 0) }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">পেমেন্ট মেথড:</td>
                                    <td style="color: #1e293b; text-transform: uppercase; font-weight: bold;">{{ $withdrawal->payment_method }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">টাকা পাঠানোর নম্বর:</td>
                                    <td style="color: #2563eb; font-weight: bold; font-size: 16px;">{{ $withdrawal->account_number }}</td>
                                </tr>
                                @if(!empty($withdrawal->account_details))
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="color: #64748b; font-weight: 600;">অতিরিক্ত বিবরণ:</td>
                                    <td style="color: #475569;">{{ $withdrawal->account_details }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="color: #64748b; font-weight: 600;">আবেদনের সময়:</td>
                                    <td style="color: #1e293b;">{{ $withdrawal->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            </table>

                            <div style="text-align: center; margin-top: 25px;">
                                <a href="{{ route('admin.wallet.withdrawals.index') }}" style="display: inline-block; background-color: #065f46; color: #ffffff; text-decoration: none; padding: 12px 28px; font-size: 14px; font-weight: bold; border-radius: 8px; box-shadow: 0 2px 5px rgba(6, 95, 70, 0.3);">
                                    অ্যাডমিন প্যানেলে দেখুন ও অনুমোদন করুন &rarr;
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8;">
                            &copy; {{ date('Y') }} Granthobazar. All rights reserved.<br>
                            This is an automated administrative notification.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
