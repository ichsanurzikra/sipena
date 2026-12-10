<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIPENA | SMA Syech Ahmad Chatib Al-Minangkabawi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;display:flex;
            background:linear-gradient(135deg,#0b1f4d 0%,#1d4ed8 100%);align-items:center;justify-content:center;padding:20px}
        .card{display:flex;width:100%;max-width:880px;background:#fff;border-radius:20px;overflow:hidden;
            box-shadow:0 25px 60px rgba(0,0,0,.35)}
        .side{flex:1;background:#0f2a66;color:#fff;padding:48px 36px;display:flex;flex-direction:column;justify-content:center}
        .logo-badge{width:110px;height:110px;border-radius:50%;background:#fff;padding:6px;margin-bottom:18px;
            box-shadow:0 8px 24px rgba(0,0,0,.3);overflow:hidden}
        .logo-badge img{width:100%;height:100%;object-fit:cover;border-radius:50%;display:block}
        .side h1{font-size:34px;letter-spacing:1px}
        .side h2{font-size:14px;font-weight:400;opacity:.8;margin-top:4px}
        .school{font-size:13px;font-weight:600;letter-spacing:.5px;margin-top:14px;padding-top:14px;
            border-top:1px solid rgba(255,255,255,.2);line-height:1.5}
        .side p{margin-top:20px;font-size:14px;line-height:1.7;opacity:.85}
        .form{flex:1;padding:48px 40px}
        .form h3{font-size:24px;color:#0f2a66}
        .form .sub{color:#64748b;font-size:14px;margin:6px 0 26px}
        label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px}
        .field{margin-bottom:18px;position:relative}
        input[type=email],input[type=password],input[type=text]{width:100%;padding:12px 14px;border:1.5px solid #cbd5e1;
            border-radius:10px;font-size:14px;outline:none;transition:.2s}
        input:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.15)}
        .toggle{position:absolute;right:12px;top:34px;cursor:pointer;font-size:12px;color:#2563eb;user-select:none}
        .row{display:flex;align-items:center;gap:8px;font-size:13px;color:#475569;margin-bottom:22px}
        button{width:100%;padding:13px;border:0;border-radius:10px;background:#2563eb;color:#fff;
            font-size:15px;font-weight:600;cursor:pointer;transition:.2s}
        button:hover{background:#1d4ed8}
        .alert{padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:18px}
        .alert.err{background:#fee2e2;color:#b91c1c}
        .alert.ok{background:#dcfce7;color:#166534}
        @media(max-width:700px){.side{display:none}.form{padding:36px 26px}}
    </style>
</head>
<body>
<div class="card">
    <div class="side">
        <div class="logo-badge"><img src="{{ asset('images/logo.png') }}" alt="Logo SMA Syech Ahmad Chatib Al-Minangkabawi"></div>
        <h1>SIPENA</h1>
        <h2>Sistem Informasi Penilaian</h2>
        <div class="school">SMA Syech Ahmad Chatib<br>Al-Minangkabawi</div>
        <p>Platform penilaian hasil belajar siswa: guru menginput nilai, sistem menghitung nilai akhir dan predikat secara otomatis, lalu laporan siap dicetak dalam bentuk PDF.</p>
    </div>

    <div class="form">
        <h3>Selamat Datang</h3>
        <div class="sub">Silakan masuk untuk mengelola penilaian siswa</div>

        @if (session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.test" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <span class="toggle" onclick="togglePw()">Lihat</span>
            </div>
            <div class="row">
                <input type="checkbox" id="remember" name="remember"> <label for="remember" style="margin:0;font-weight:400">Ingat saya</label>
            </div>
            <button type="submit">Masuk</button>
        </form>
    </div>
</div>
<script>
    function togglePw(){
        const i = document.getElementById('password');
        const t = document.querySelector('.toggle');
        i.type = i.type === 'password' ? 'text' : 'password';
        t.textContent = i.type === 'password' ? 'Lihat' : 'Sembunyi';
    }
</script>
</body>
</html>