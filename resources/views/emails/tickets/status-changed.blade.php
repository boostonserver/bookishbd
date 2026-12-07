<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Ticket Status Updated</title>
</head>
<body style="margin:0; padding:0; background-color:#F5EFE6; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F5EFE6; padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #E5D5B8; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background:#181512; padding:24px 30px; text-align:center;">
                            <h2 style="margin:0; color:#E8C96A; font-size:22px; font-weight:700;">Granthobazar</h2>
                            <p style="margin:4px 0 0; color:#FAF5EA; font-size:13px;">টিকেট স্ট্যাটাস আপডেট</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px;">
                        <p style="font-size:15px; color:#333333; margin-top:0;">প্রিয় {{ optional($ticket->publisher)->name ?? "প্রকাশক" }},</p>
                        <p style="font-size:14px; color:#555555; line-height:1.6;">
                            আপনার সাপোর্ট টিকেট <strong>{{ $ticket->ticket_number }}</strong> ({{ $ticket->subject }})-৏র বর্তমান স্ট্যাটাস পরিবর্তন করা হয়েছেৄ
                        </p>

                        <table width="100%" cellpadding="10" cellspacing="0" style="background:#FAF5EA; border-radius:8px; border:1px solid #EBE1CF; margin:20px 0;">
                            <tr>
                                <td width="30%" style="font-size:13px; color:#777; font-weight:600;">টিকেট নম্বর:</td>
                                <td style="font-size:14px; font-weight:700; color:#181512;">{{ $ticket->ticket_number }}</td>
                            </tr>
                            <tr>
                                <td style="font-size:13px; color:#777; font-weight:600;">নতুন স্ট্যাটাস:</td>
                                <td style="font-size:14px; font-weight:700; color:#15803D;">{{ $ticket->status->label() }}</td>
                            </tr>
                    </table>

                        <div style="text-align:center; margin-top:30px;">
                            <a href="{{ route('publisher.tickets.show', $ticket->id) }}" style="display:inline-block; background:#181512; color:#E8C96A; border:1px solid #C9A84C; padding:12px 28px; border-radius:8px; font-weight:700; text-decoration:none; font-size:14px;">
                                ড্যাশবোর্ডে টিকেট দেখুন →
                            </a>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="background:#FAF5EA; padding:16px 30px; text-align:center; border-top:1px solid #EBE1CF; font-size:12px; color:#8C7E6D;">
                    Granthobazar Support Team
                </td>
            </tr>
            </table>
            </td>
        </tr>
    </table>
</body>
</html>