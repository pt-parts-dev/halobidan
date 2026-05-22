<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Akun Bidan</title>
</head>
<body style="margin:0;padding:0;background:#fff8fb;font-family:"Plus Jakarta Sans",Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border:1px solid #fbcfe8;border-radius:22px;padding:28px;box-shadow:0 20px 45px rgba(225,29,72,0.1);">
                    <tr>
                        <td>
                            <p style="margin:0 0 10px 0;font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#e11d48;font-weight:700;">Halo Bidan</p>
                            <h1 style="margin:0 0 14px 0;font-size:28px;line-height:1.25;color:#0f172a;">Aktifkan akun bidan Anda</h1>
                            <p style="margin:0 0 16px 0;font-size:15px;line-height:1.7;color:#475569;">
                                Halo <strong>{{ $user->name }}</strong>, registrasi akun bidan Anda berhasil.
                            </p>
                            <p style="margin:0 0 16px 0;font-size:15px;line-height:1.7;color:#475569;">
                                Demi keamanan, akun baru hanya bisa dipakai setelah verifikasi email. Klik tombol di bawah ini untuk mengaktifkan akun:
                            </p>
                            <p style="margin:0 0 22px 0;">
                                <a href="{{ $verificationUrl }}" style="display:inline-block;padding:12px 22px;border-radius:999px;background:linear-gradient(90deg,#e11d48,#ec4899);color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;">
                                    Verifikasi Email Sekarang
                                </a>
                            </p>
                            <p style="margin:0 0 14px 0;font-size:13px;line-height:1.7;color:#64748b;">
                                Jika tombol tidak berfungsi, salin link berikut ke browser Anda:
                            </p>
                            <p style="margin:0 0 18px 0;font-size:12px;line-height:1.7;word-break:break-all;color:#0f172a;">
                                <a href="{{ $verificationUrl }}" style="color:#be123c;text-decoration:underline;">{{ $verificationUrl }}</a>
                            </p>
                            <p style="margin:0;font-size:14px;line-height:1.7;color:#475569;">
                                Jika Anda tidak merasa melakukan pendaftaran ini, silakan abaikan email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
