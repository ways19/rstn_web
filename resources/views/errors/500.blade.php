<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>500 — Gangguan Sementara | RSUD R.A.A. Tjokronegoro</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(180deg, #f8fafc 0%, #fef2f2 100%);
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 20px 45px -20px rgba(15, 23, 42, 0.14);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            color: #007b83;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 24px;
        }
        .brand img { width: 20px; height: 20px; object-fit: contain; }
        .code {
            font-size: 72px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.04em;
            color: #be123c;
            margin-bottom: 12px;
        }
        h1 { font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
        p { font-size: 14px; line-height: 1.65; color: #64748b; margin-bottom: 28px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 11px 22px; border-radius: 14px;
            background: #007b83; color: #ffffff; text-decoration: none;
            font-size: 13px; font-weight: 700; border: 0; cursor: pointer;
            transition: background 0.15s ease;
        }
        .btn-primary:hover { background: #005b64; }
        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 11px 20px; border-radius: 14px;
            background: #f1f5f9; color: #334155; text-decoration: none;
            font-size: 13px; font-weight: 700; border: 1px solid #e2e8f0;
            transition: background 0.15s ease;
        }
        .btn-secondary:hover { background: #e2e8f0; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <img src="{{ asset('logo.png') }}" alt="RSUD R.A.A. Tjokronegoro">
            <span>RSUD R.A.A. Tjokronegoro Purworejo</span>
        </div>
        <div class="code">500</div>
        <h1>Terjadi Gangguan Sementara</h1>
        <p>Sistem sedang mengalami kendala teknis singkat. Silakan muat ulang halaman beberapa saat lagi atau kembali ke beranda.</p>
        <div class="actions">
            <button type="button" onclick="window.location.reload()" class="btn-primary">Muat Ulang</button>
            <a href="{{ url('/') }}" class="btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
