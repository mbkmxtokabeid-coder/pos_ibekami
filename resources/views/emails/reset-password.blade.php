<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi — Ibekami POS</title>
</head>
<body style="margin:0;padding:0;background-color:#F3F4F6;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F3F4F6;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;background-color:#FFFFFF;border-radius:14px;overflow:hidden;box-shadow:0 8px 24px rgba(15,23,42,0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#F5821F 0%,#F59E0B 100%);padding:26px 32px;text-align:center;">
                            <h1 style="margin:0;color:#FFFFFF;font-size:22px;font-weight:800;letter-spacing:-0.02em;">IBEKAMI POS</h1>
                            <p style="margin:6px 0 0 0;color:rgba(255,255,255,0.92);font-size:13px;">Ikhtiar Berkah &bull; Ekonomi Kreatif Asli Medan</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px 32px 24px 32px;">
                            <h2 style="margin:0 0 14px 0;font-size:19px;font-weight:700;color:#111827;">Halo, {{ $userName }}!</h2>
                            <p style="margin:0 0 16px 0;font-size:14.5px;line-height:1.65;color:#374151;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun <strong>Ibekami POS</strong> Anda. Silakan klik tombol di bawah ini untuk membuat kata sandi baru:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:26px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $url }}" target="_blank" style="display:inline-block;background-color:#F5821F;color:#FFFFFF;font-size:15px;font-weight:700;text-decoration:none;padding:13px 28px;border-radius:10px;box-shadow:0 4px 12px rgba(245,130,31,0.3);">
                                            Atur Ulang Kata Sandi
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px 0;font-size:13.5px;line-height:1.6;color:#4B5563;">
                                Tautan atur ulang kata sandi ini hanya berlaku selama <strong>{{ $expireMinutes }} menit</strong>.
                            </p>
                            <p style="margin:0 0 20px 0;font-size:13.5px;line-height:1.6;color:#4B5563;">
                                Jika Anda tidak merasa meminta pengaturan ulang kata sandi, silakan abaikan email ini. Akun Anda tetap aman.
                            </p>

                            <hr style="border:none;border-top:1px solid #E5E7EB;margin:20px 0;">

                            <p style="margin:0 0 6px 0;font-size:12px;color:#6B7280;line-height:1.5;">
                                Jika tombol di atas tidak bisa diklik, salin dan tempel tautan berikut ke browser Anda:
                            </p>
                            <p style="margin:0;font-size:12px;word-break:break-all;">
                                <a href="{{ $url }}" style="color:#EA580C;text-decoration:underline;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F9FAFB;padding:18px 32px;border-top:1px solid #F3F4F6;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#6B7280;">
                                &copy; {{ date('Y') }} <strong>Ibekami — Ikhtiar Berkah</strong>. Email ini dikirim otomatis dari sistem Ibekami POS.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
