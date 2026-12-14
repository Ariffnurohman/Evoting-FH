<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Registrasi Ulang E-Voting FH</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:Arial, Helvetica, sans-serif; color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:540px; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#0B1F3A; padding:24px 28px; border-bottom:4px solid #C9A227;">
                            <p style="margin:0; font-size:11px; font-weight:bold; letter-spacing:1.5px; color:#C9A227; text-transform:uppercase;">
                                Komisi Pemilihan Umum Mahasiswa
                            </p>
                            <h1 style="margin:6px 0 0; font-size:18px; color:#ffffff;">
                                E-Voting BEM &amp; BLM Fakultas Hukum
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px; font-size:14px;">
                                Halo, <strong>{{ $studentName }}</strong> (NIM: <strong>{{ $nim }}</strong>),
                            </p>
                            <p style="margin:0 0 20px; font-size:13px; line-height:1.6; color:#475569;">
                                Anda mengajukan <strong>Registrasi Ulang Pemilih</strong> untuk memverifikasi status dari <strong>Daftar Pemilih Sementara (DPS)</strong> menjadi <strong>Daftar Pemilih Tetap (DPT)</strong> dan membuat password akun secara mandiri.
                            </p>

                            <div style="background:#f8fafc; border:2px dashed #0B1F3A; border-radius:12px; padding:18px; text-align:center; margin:20px 0;">
                                <p style="margin:0 0 6px; font-size:11px; font-weight:bold; text-transform:uppercase; letter-spacing:1px; color:#64748b;">
                                    Kode Token Verifikasi (OTP)
                                </p>
                                <p style="margin:0; font-size:32px; font-weight:bold; letter-spacing:8px; color:#0B1F3A; font-family:monospace;">
                                    {{ $otpCode }}
                                </p>
                            </div>

                            <p style="margin:0 0 12px; font-size:12px; line-height:1.6; color:#64748b;">
                                &bull; Kode OTP ini berlaku selama <strong>{{ $validMinutes }} menit</strong> sejak email ini dikirim.<br>
                                &bull; Jangan membagikan kode ini kepada siapa pun termasuk panitia.<br>
                                &bull; Jika Anda tidak merasa melakukan registrasi ulang, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc; padding:16px 28px; border-top:1px solid #e2e8f0; font-size:11px; color:#94a3b8; text-align:center;">
                            Pesan otomatis Sistem E-Voting Fakultas Hukum &bull; Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>