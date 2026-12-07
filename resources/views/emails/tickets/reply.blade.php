<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>New Ticket Reply</title>
</head>
<body style="margin:0; padding:0; background-color:#F5EFE6; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F5EFE6; padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #E5D5B8; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background:#181512; padding:24px 30px; text-align:center;">
                            <h2 style="margin:0; color:#E8C96A; font-size:22px; font-weight:700;">Granthobazar Support</h2>
                            <p style="margin:4px 0 0; color:#FAF5EA; font-size:13px;">টিকেটে নতুন বার্তা এসেছে</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px;">
                        <p style="font-size:14px; color:#555555; line-height:1.6;">
                            টিকেট <strong>{{ $ticket->ticket_number }}</strong> ({{ $ticket->subject }})-৏ একটি নতুন বার্তা যুক্ত হয়েছেৄ
                        </p>

                        <div style="background:#FAF5EA; border-left:4px solid #C9A84C; padding:16px 20px; border-radius:4px; margin:20px 0;">
                            <p style="margin:0 0 6px 0; font-size:13px; font-weight:700; color:#181512;">
                                {{ $ticketMessage->sender_display_name }} ({{ $ticketMessage->created_at->format('d M Y, h:i A') }}):
                            </p>
                            <p style="margin:0; font-size:14px; color:#333; line-height:1.7; white-space:pre-line;">{{ $ticketMessage->message }}</p>
                        </div>

                        <div style="text-align:center; margin-top:30px;">
                            @if($recipientRole === 'admin')
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" style="display:inline-block; background:#181512; color:#E8C96A; border:1px solid #C9A84C; padding:12px 28px; border-radius:8px; font-weight:700; text-decoration:none; font-size:14px;">
                                    অ্যাডমিন প্যানেলে দেখুন ও উত্তর দিন →
                                </a>
                        @else
                                <a href="{{ route('publisher.tickets.show', $ticket->id) }}" style="display:inline-block; background:#181512; color:#E8C96A; border:1px solid #C9A84C; padding:12px 28px; border-radius:8px; font-weight:700; text-decoration:none; font-size:14px;">
                                    ড্যাশবোর্ডে দেখুন ও উত্তর দিন →
                                </a>
                        @endif
                    </div>
                </td>
            </tr>
            <tr>
                <td style="background:#FAF5EA; padding:16px 30px; text-align:center; border-top:1px solid #EBE1CF; font-size:12px; color:#8C7E6D;">
                    Granthobazar • Support Helpdesk
                </td>
            </tr>
            </table>
            </td>
        </tr>
    </table>
</body>
</html>