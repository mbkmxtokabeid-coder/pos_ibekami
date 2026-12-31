<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $emailSubject }} — Ibekami POS</title>
</head>
<body style="margin:0;padding:0;background-color:#F3F4F6;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F3F4F6;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;background-color:#FFFFFF;border-radius:14px;overflow:hidden;box-shadow:0 8px 24px rgba(15,23,42,0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#EA580C 0%,#F59E0B 100%);padding:26px 32px;text-align:center;">
                            <h1 style="margin:0;color:#FFFFFF;font-size:22px;font-weight:800;letter-spacing:-0.02em;">IBEKAMI POS</h1>
                            <p style="margin:6px 0 0 0;color:rgba(255,255,255,0.92);font-size:13px;">Ikhtiar Berkah &bull; Ekonomi Kreatif Asli Medan</p>
                        </td>
                    </tr>

                    <!-- Subject Banner -->
                    <tr>
                        <td style="padding:26px 32px 0 32px;">
                            <h2 style="margin:0;font-size:19px;font-weight:700;color:#111827;line-height:1.35;">{{ $emailSubject }}</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:18px 32px 28px 32px;font-size:14.5px;line-height:1.7;color:#374151;">
                            <div class="broadcast-content" style="word-break:break-word;">
                                {!! $htmlBody !!}
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F9FAFB;padding:18px 32px;border-top:1px solid #F3F4F6;text-align:center;">
                            <p style="margin:0 0 4px 0;font-size:12px;color:#6B7280;">
                                Dikirim oleh <strong>{{ $senderName }}</strong> melalui <strong>Ibekami POS</strong>
                            </p>
                            <p style="margin:0;font-size:11.5px;color:#9CA3AF;">
                                &copy; {{ date('Y') }} Ibekami &mdash; Ikhtiar Berkah. Semua hak dilindungi.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
