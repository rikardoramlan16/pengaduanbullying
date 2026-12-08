<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} &middot; {{ $title }}</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px; background: #f1f5f9; color: #0f172a;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }
        .card {
            width: 100%; max-width: 520px; background: #fff; border: 1px solid #e2e8f0;
            border-radius: 20px; padding: 40px 32px; text-align: center;
            box-shadow: 0 24px 60px -30px rgba(15, 23, 42, .35);
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 28px; font-weight: 700; color: #1d4ed8; }
        .brand-badge {
            width: 36px; height: 36px; border-radius: 10px; background: #2563eb; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .code { font-size: 64px; font-weight: 800; line-height: 1; color: {{ $accent }}; letter-spacing: -.04em; }
        .icon { margin: 18px auto 14px; width: 56px; height: 56px; border-radius: 50%;
            background: {{ $soft }}; color: {{ $accent }}; display: flex; align-items: center; justify-content: center; }
        h1 { font-size: 22px; margin: 0 0 8px; }
        p { color: #475569; line-height: 1.6; margin: 0 0 26px; font-size: 15px; }
        .actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        a.btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 10px;
            font-weight: 600; font-size: 14px; text-decoration: none; transition: .15s ease;
        }
        a.primary { background: #2563eb; color: #fff; }
        a.primary:hover { background: #1d4ed8; }
        a.ghost { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
        a.ghost:hover { background: #e2e8f0; }
        .foot { margin-top: 26px; font-size: 12px; color: #94a3b8; }
        svg { width: 28px; height: 28px; }
        @media (max-width: 480px) { .code { font-size: 52px; } .card { padding: 32px 20px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <span class="brand-badge" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </span>
            SI Pengaduan Bullying
        </div>

        <div class="code">{{ $code }}</div>

        <div class="icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
        </div>

        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>

        <div class="actions">
            <a class="btn primary" href="{{ url('/') }}">Ke Beranda</a>
            <a class="btn ghost" href="javascript:history.back()">Kembali</a>
        </div>

        <div class="foot">Jika masalah berlanjut, hubungi Guru BK atau Administrator sekolah.</div>
    </main>
</body>
</html>
