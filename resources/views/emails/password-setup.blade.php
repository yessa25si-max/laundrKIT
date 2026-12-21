<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Password Akun LaundrKIT</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FFF8FB; font-family: 'Segoe UI', Arial, sans-serif; color: #334155;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #FFF8FB; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #FFE4EE; overflow: hidden; box-shadow: 0 8px 24px rgba(217, 95, 145, 0.12);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #D95F91 0%, #B83267 100%); padding: 28px 32px; text-align: center; color: #FFFFFF;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 700;">LaundrKIT</h1>
                            <p style="margin: 6px 0 0; font-size: 14px; opacity: 0.92;">Aktivasi &amp; Pembuatan Password Akun</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 16px; font-size: 16px;">Halo, <strong>{{ $user->name }}</strong>!</p>
                            <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6;">
                                Terima kasih telah mendaftar di <strong>LaundrKIT</strong> dengan email <strong>{{ $user->email }}</strong>.
                                Untuk mulai masuk menggunakan email dan password Anda, silakan buat atau atur password akun melalui tombol di bawah ini:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $setupUrl }}"
                                           style="display: inline-block; background: linear-gradient(135deg, #D95F91 0%, #B83267 100%); color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 15px; padding: 14px 28px; border-radius: 10px;">
                                            Atur Password Sekarang
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #FFF0F6; border-left: 4px solid #D95F91; padding: 14px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; color: #704457;">
                                <strong>Informasi Keamanan:</strong>
                                Link ini hanya dapat digunakan <strong>satu kali</strong> dan berlaku selama <strong>{{ $expiresInMinutes }} menit</strong> sejak email ini dikirimkan.
                            </div>

                            <p style="margin: 0 0 8px; font-size: 13px; color: #64748B;">
                                Jika tombol di atas tidak berfungsi, salin dan tempel tautan berikut ke browser Anda:
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #B83267; word-break: break-all;">
                                <a href="{{ $setupUrl }}" style="color: #B83267;">{{ $setupUrl }}</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 18px 32px; text-align: center; font-size: 12px; color: #64748B; border-top: 1px solid #E2E8F0;">
                            Email ini dikirim otomatis oleh sistem <strong>LaundrKIT</strong>. Jika Anda tidak merasa mendaftar, silakan abaikan email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
