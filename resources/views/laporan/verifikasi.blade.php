<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Laporan - SIPENA</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;display:grid;place-items:center;
            background:linear-gradient(135deg,#0b1f4d,#1d4ed8);padding:20px}
        .card{background:#fff;border-radius:20px;padding:34px 28px;max-width:420px;width:100%;text-align:center;
            box-shadow:0 25px 60px rgba(0,0,0,.35)}
        .ok{width:70px;height:70px;border-radius:50%;background:#dcfce7;color:#16a34a;display:grid;place-items:center;
            font-size:38px;margin:0 auto 14px}
        h1{font-size:20px;color:#166534}
        .brand{color:#64748b;font-size:12px;margin:4px 0 22px}
        table{width:100%;text-align:left;font-size:14px;border-top:1px solid #e2e8f0}
        td{padding:10px 4px;border-bottom:1px solid #e2e8f0}
        td:first-child{color:#64748b;width:42%}
        .note{margin-top:18px;font-size:12px;color:#64748b;line-height:1.6}
    </style>
</head>
<body>
    <div class="card">
        <div class="ok">✓</div>
        <h1>Laporan Terverifikasi</h1>
        <div class="brand">SIPENA – Sistem Informasi Penilaian</div>
        <table>
            <tr><td>Nama</td><td><b>{{ $siswa->nama }}</b></td></tr>
            <tr><td>NIS</td><td>{{ $siswa->nis }}</td></tr>
            <tr><td>Kelas</td><td>{{ $siswa->kelas->nama_kelas }}</td></tr>
            <tr><td>Mapel dinilai</td><td>{{ $jumlah }} mata pelajaran</td></tr>
            <tr><td>Rata-rata</td><td><b>{{ $rata !== null ? number_format($rata, 2) : '-' }}</b></td></tr>
        </table>
        <p class="note">Data di atas tercatat resmi di sistem SIPENA. Cocokkan dengan laporan yang Anda pegang.</p>
    </div>
</body>
</html>