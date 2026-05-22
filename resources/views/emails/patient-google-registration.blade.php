<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Portal Pasien Halo Bidan</title>
</head>
<body style="margin:0;padding:0;background:#fff8fb;font-family:"Plus Jakarta Sans",Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border:1px solid #fbcfe8;border-radius:16px;padding:24px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 8px 0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#e11d48;font-weight:700;">Halo Bidan</p>
                            <h1 style="margin:0 0 12px 0;font-size:24px;line-height:1.3;color:#0f172a;">Selamat Datang di Portal Pasien Halo Bidan</h1>
                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#475569;">
                                Halo {{ $patient->nama_lengkap }}, akun pasien Anda berhasil dibuat otomatis melalui login Google.
                            </p>
                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#475569;">
                                Email yang terdaftar:
                                <strong>{{ $patient->google_email }}</strong>
                            </p>
                            <p style="margin:0 0 12px 0;font-size:14px;line-height:1.6;color:#475569;">
                                Silakan lanjut melengkapi data profil pasien di dashboard setelah login.
                            </p>

                            <div style="margin:0 0 16px 0;padding:14px 14px 12px;border:1px solid #fbcfe8;border-radius:12px;background:#fff5fa;">
                                <p style="margin:0 0 8px 0;font-size:14px;line-height:1.6;color:#0f172a;font-weight:700;">
                                    Cara mulai menggunakan aplikasi:
                                </p>
                                <ol style="margin:0 0 0 20px;padding:0;font-size:14px;line-height:1.7;color:#475569;">
                                    <li>Login menggunakan akun Google yang sama dengan email terdaftar.</li>
                                    <li>Lengkapi profil pasien (NIK, nomor WhatsApp aktif, dan data kehamilan).</li>
                                    <li>Cek menu <strong>Jadwal</strong> untuk melihat jadwal kontrol terdekat.</li>
                                    <li>Buka menu <strong>ANC/Pemeriksaan</strong> untuk melihat riwayat hasil pemeriksaan.</li>
                                    <li>Aktifkan notifikasi agar pengingat jadwal tidak terlewat.</li>
                                </ol>
                            </div>

                            <p style="margin:0 0 8px 0;font-size:14px;line-height:1.6;color:#0f172a;font-weight:700;">
                                Syarat dan ketentuan penggunaan akun pasien:
                            </p>
                            <ol style="margin:0 0 16px 20px;padding:0;font-size:14px;line-height:1.7;color:#475569;">
                                <li>Akun pasien terikat pada email Google yang didaftarkan pertama kali.</li>
                                <li>Login wajib menggunakan email Google yang sama (akun tidak bisa dipindah ke email lain tanpa bantuan admin).</li>
                                <li>Nomor WhatsApp pasien wajib diisi dan dijaga tetap aktif untuk kebutuhan verifikasi serta komunikasi layanan.</li>
                                <li>Pasien bertanggung jawab menjaga kerahasiaan akses akun dan tidak membagikan akses kepada pihak lain.</li>
                            </ol>

                            <p style="margin:0;font-size:14px;line-height:1.6;color:#475569;">
                                Dengan melanjutkan penggunaan layanan, Anda dianggap telah menyetujui ketentuan di atas.
                            </p>
                            <p style="margin:10px 0 0 0;font-size:13px;line-height:1.6;color:#64748b;">
                                Jika mengalami kendala login atau data tidak sesuai, silakan hubungi bidan/admin fasilitas kesehatan Anda.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
