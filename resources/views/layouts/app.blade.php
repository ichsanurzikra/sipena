<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPENA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        :root{--navy:#0b1f4d;--navy2:#12306e;--blue:#2563eb;--bg:#eef3fb;--text:#0f172a;--muted:#64748b;--line:#e2e8f0}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);color:var(--text);font-size:14px}
        a{text-decoration:none;color:inherit}

        /* Sidebar */
        .sidebar{position:fixed;inset:0 auto 0 0;width:240px;background:linear-gradient(180deg,var(--navy),var(--navy2));
            color:#cbd5e1;display:flex;flex-direction:column;padding:18px 14px;z-index:50;transition:transform .25s}
        .brand{display:flex;align-items:center;gap:10px;padding:4px 8px 22px}
        .brand .lg{width:46px;height:46px;border-radius:50%;background:#fff;padding:3px;flex:none;overflow:hidden}
        .brand .lg img{width:100%;height:100%;object-fit:cover;border-radius:50%;display:block}
        .brand b{display:block;color:#fff;font-size:20px;letter-spacing:1px}
        .brand small{font-size:10.5px;opacity:.75;line-height:1.2;display:block}
        .menu{flex:1;display:flex;flex-direction:column;gap:4px}
        .menu a,.logout button{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:10px;
            color:#cbd5e1;font-size:14px;transition:.15s;width:100%;background:none;border:0;cursor:pointer;font-family:inherit}
        .menu a:hover,.logout button:hover{background:rgba(255,255,255,.08);color:#fff}
        .menu a.active{background:var(--blue);color:#fff;font-weight:600;box-shadow:0 6px 16px rgba(37,99,235,.35)}
        .ico{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
        .logout{border-top:1px solid rgba(255,255,255,.12);padding-top:12px}

        /* Konten */
        .main{margin-left:240px;min-height:100vh}
        .topbar{height:64px;background:#fff;display:flex;align-items:center;justify-content:space-between;
            padding:0 24px;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:40}
        .burger{display:none;background:none;border:0;font-size:24px;cursor:pointer;color:var(--navy)}
        .user{display:flex;align-items:center;gap:10px;margin-left:auto}
        .avatar{width:38px;height:38px;border-radius:50%;background:var(--blue);color:#fff;display:grid;place-items:center;font-weight:700}
        .user small{display:block;color:var(--muted);font-size:12px;text-transform:capitalize}
        .content{padding:24px}
        .page-title{font-size:24px;font-weight:700;color:var(--navy)}
        .page-sub{color:var(--muted);margin:2px 0 20px}

        /* Komponen umum */
        .alert{padding:12px 16px;border-radius:12px;margin-bottom:18px;font-size:14px}
        .alert.ok{background:#dcfce7;color:#166534}
        .alert.err{background:#fee2e2;color:#b91c1c}
        .panel{background:#fff;border-radius:16px;padding:20px;box-shadow:0 2px 10px rgba(15,23,42,.05)}
        .panel h3{font-size:16px;color:var(--navy);margin-bottom:14px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:10px;border:0;cursor:pointer;
            background:var(--blue);color:#fff;font-weight:600;font-size:14px;font-family:inherit}
        .btn:hover{background:#1d4ed8}
        .table{width:100%;border-collapse:collapse}
        .table th{background:var(--navy);color:#fff;text-align:left;padding:12px;font-size:13px}
        .table td{padding:12px;border-bottom:1px solid var(--line)}
        .table tr:hover td{background:#f8fafc}

        /* Form, ikon aksi, pagination */
        .page-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:16px}
        .toolbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
        .input,.select{padding:10px 14px;border:1.5px solid #cbd5e1;border-radius:10px;font-size:14px;font-family:inherit;
            background:#fff;outline:none;transition:.2s}
        .input:focus,.select:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
        .toolbar .input{flex:1;min-width:200px}
        .btn-ghost{background:#e2e8f0;color:#334155}
        .btn-ghost:hover{background:#cbd5e1}
        .aksi{display:flex;gap:6px}
        .ib{width:34px;height:34px;border-radius:8px;border:0;display:grid;place-items:center;cursor:pointer;color:#fff}
        .ib svg{width:16px;height:16px}
        .ib.edit{background:#2563eb}.ib.del{background:#ef4444}
        .foto{width:40px;height:40px;border-radius:50%;object-fit:cover;background:#dbeafe}
        .foto-ph{width:40px;height:40px;border-radius:50%;background:#dbeafe;color:#1d4ed8;display:grid;place-items:center;font-weight:700}
        .table-wrap{overflow-x:auto}
        .foot{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
        .pager{display:flex;gap:6px;flex-wrap:wrap}
        .pager a,.pager span{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;
            border:1px solid var(--line);background:#fff;color:#334155;font-size:13px}
        .pager a:hover{background:#eff6ff}
        .pager .current{background:var(--blue);color:#fff;border-color:var(--blue);font-weight:700}
        .pager .disabled,.pager .dots{color:#94a3b8;background:#f8fafc}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
        .form-grid .full{grid-column:1/-1}
        .fg label{display:block;font-weight:600;font-size:13px;color:#334155;margin-bottom:6px}
        .fg .input,.fg .select{width:100%}
        .err{color:#dc2626;font-size:12.5px;margin-top:5px}
        .preview{width:110px;height:110px;border-radius:14px;object-fit:cover;border:2px dashed #cbd5e1;background:#f8fafc;display:block;margin-bottom:10px}
        @media(max-width:700px){.form-grid{grid-template-columns:1fr}}

        @media(max-width:900px){
            .sidebar{transform:translateX(-100%)}
            .sidebar.open{transform:none}
            .main{margin-left:0}
            .burger{display:block;margin-right:12px}
            .content{padding:16px}
        }
        .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:45}
        .overlay.show{display:block}
    </style>
    @stack('styles')
</head>
<body>
@php
    $icons = [
        'home'   => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'users'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'grid'   => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'book'   => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'edit'   => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'file'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    ];

    // [label, nama route, pola route aktif, ikon, hanya untuk role]
    $menu = [
        ['Dashboard',      'dashboard',     'dashboard',   'home',  null],
        ['Data Siswa',     'siswa.index',   'siswa.*',     'users', null],
        ['Data Guru',      'guru.index',    'guru.*',      'user',  'admin'],
        ['Data Kelas',     'kelas.index',   'kelas.*',     'grid',  'admin'],
        ['Mata Pelajaran', 'mapel.index',   'mapel.*',     'book',  'admin'],
        ['Data Nilai',     'nilai.index',   'nilai.*',     'edit',  null],
        ['Laporan',        'laporan.index', 'laporan.*',   'file',  null],
    ];
    $u = auth()->user();
@endphp

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="lg"><img src="{{ asset('images/logo.png') }}" alt="Logo sekolah"></div>
        <div><b>SIPENA</b><small>SMA Syech Ahmad Chatib<br>Al-Minangkabawi</small></div>
    </div>

    <nav class="menu">
        @foreach ($menu as [$label, $route, $pattern, $icon, $only])
            @if (! $only || $u->role === $only)
                <a href="{{ Route::has($route) ? route($route) : '#' }}"
                   class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <svg class="ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>{{ $label }}
                </a>
            @endif
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit">
            <svg class="ico" viewBox="0 0 24 24">{!! $icons['logout'] !!}</svg>Logout
        </button>
    </form>
</aside>

<div class="main">
    <header class="topbar">
        <button class="burger" onclick="toggleSidebar()" aria-label="Menu">&#9776;</button>
        <div class="user">
            <div class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
            <div>{{ $u->name }}<small>{{ $u->role }}</small></div>
        </div>
    </header>

    <main class="content">
        @if (session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert err">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    function toggleSidebar(){
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('show');
    }

    // Notifikasi sukses hilang sendiri setelah 4 detik
    document.querySelectorAll('.alert.ok').forEach(a => {
        setTimeout(() => {
            a.style.transition = 'opacity .5s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 500);
        }, 4000);
    });
</script>
@stack('scripts')
</body>
</html>