<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kode }} - SIPENA</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;display:grid;place-items:center;
            background:linear-gradient(135deg,#0b1f4d,#1d4ed8);padding:20px}
        .card{background:#fff;border-radius:20px;padding:40px 30px;max-width:440px;width:100%;text-align:center;
            box-shadow:0 25px 60px rgba(0,0,0,.35)}
        .kode{font-size:72px;font-weight:800;color:#2563eb;line-height:1}
        h1{font-size:22px;color:#0b1f4d;margin:10px 0 8px}
        p{color:#64748b;line-height:1.6;margin-bottom:24px}
        a{display:inline-block;background:#2563eb;color:#fff;text-decoration:none;padding:12px 24px;border-radius:10px;font-weight:600}
        a:hover{background:#1d4ed8}
    </style>
</head>
<body>
    <div class="card">
        <div class="kode">{{ $kode }}</div>
        <h1>{{ $judul }}</h1>
        <p>{{ $pesan }}</p>
        <a href="{{ url('/dashboard') }}">Kembali ke Dashboard</a>
    </div>
</body>
</html>