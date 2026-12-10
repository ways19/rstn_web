<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Hubungi Kami — RSUD R.A.A. Tjokronegoro</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#007b83;padding:20px 24px;color:#ffffff;">
                            <div style="font-size:12px;text-transform:uppercase;letter-spacing:1px;opacity:0.9;">Layanan Informasi Resmi</div>
                            <div style="font-size:18px;font-weight:bold;margin-top:4px;">RSUD R.A.A. Tjokronegoro Purworejo</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;font-size:14px;line-height:1.6;">
                            <p style="margin:0 0 14px;">Halo <strong>{{ $inquiry->nickname }}</strong>,</p>
                            <p style="margin:0 0 18px;">Terima kasih telah menghubungi RSUD R.A.A. Tjokronegoro Kabupaten Purworejo. Berikut adalah balasan atas pertanyaan Anda:</p>

                            <div style="background-color:#f0fdfa;border-left:4px solid #007b83;border-radius:8px;padding:14px 16px;margin-bottom:18px;">
                                <div style="font-size:11px;font-weight:bold;text-transform:uppercase;color:#007b83;margin-bottom:6px;">Balasan Admin</div>
                                <div style="white-space:pre-line;color:#0f172a;">{{ $inquiry->admin_reply }}</div>
                            </div>

                            <div style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 16px;margin-bottom:18px;">
                                <div style="font-size:11px;font-weight:bold;text-transform:uppercase;color:#64748b;margin-bottom:4px;">Pesan Anda Sebelumnya ({{ $inquiry->created_at->format('d M Y, H:i') }} WIB)</div>
                                <div style="white-space:pre-line;color:#475569;font-size:13px;">{{ $inquiry->message }}</div>
                            </div>

                            <p style="margin:0;font-size:13px;color:#475569;">Jika masih ada pertanyaan lebih lanjut, silakan hubungi kami kembali melalui website resmi atau layanan informasi RSUD R.A.A. Tjokronegoro.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f8fafc;padding:14px 24px;border-top:1px solid #e2e8f0;font-size:11px;color:#64748b;text-align:center;">
                            RSUD R.A.A. Tjokronegoro Kabupaten Purworejo &bull; Jl. Soekarno Hatta No. 12, Borokulon, Banyuurip, Purworejo
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
