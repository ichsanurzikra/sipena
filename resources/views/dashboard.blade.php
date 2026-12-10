@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
    .stat{border-radius:16px;padding:18px;color:#fff;display:flex;align-items:center;gap:14px;
        box-shadow:0 8px 20px rgba(15,23,42,.12)}
    .stat .badge{width:50px;height:50px;border-radius:14px;background:rgba(255,255,255,.22);display:grid;place-items:center}
    .stat .badge svg{width:26px;height:26px}
    .stat small{display:block;opacity:.9;font-size:12.5px}
    .stat strong{font-size:28px;line-height:1.1}
    .c-blue{background:linear-gradient(135deg,#2563eb,#3b82f6)}
    .c-green{background:linear-gradient(135deg,#059669,#34d399)}
    .c-purple{background:linear-gradient(135deg,#7c3aed,#a78bfa)}
    .c-teal{background:linear-gradient(135deg,#0891b2,#22d3ee)}
    .charts{display:grid;grid-template-columns:1.1fr 1fr;gap:16px;margin-bottom:20px}
    .chart-box{position:relative;height:270px}
    .empty{display:grid;place-items:center;height:100%;color:var(--muted)}
    .act{list-style:none}
    .act li{display:flex;justify-content:space-between;gap:10px;padding:11px 0;border-bottom:1px solid var(--line)}
    .act li:last-child{border:0}
    .act small{color:var(--muted);white-space:nowrap}
    .pill{display:inline-block;min-width:24px;text-align:center;padding:2px 8px;border-radius:8px;font-weight:700;font-size:12px;
        background:#dcfce7;color:#166534}
    .pill.B{background:#dbeafe;color:#1e40af}
    .pill.C{background:#fef3c7;color:#92400e}
    .pill.D{background:#fee2e2;color:#b91c1c}
    @media(max-width:1100px){.cards{grid-template-columns:repeat(2,1fr)}.charts{grid-template-columns:1fr}}
    @media(max-width:500px){.cards{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
           <h1 class="page-title">
        Selamat Datang, {{ auth()->user()->isAdmin() ? 'Administrator' : auth()->user()->name }} 👋
    </h1>
    <p class="page-sub" style="margin-bottom:12px">SMA Syech Ahmad Chatib Al-Minangkabawi</p>

    <div class="panel" style="margin-bottom:20px;border-left:5px solid #2563eb">
        <h3 style="margin-bottom:6px">Tentang SIPENA</h3>
        <p style="color:#475569;line-height:1.7">
            SIPENA adalah Sistem Informasi Penilaian Hasil Belajar yang membantu sekolah mengelola nilai siswa
            secara digital. Nilai tugas, UTS, dan UAS diinput per kelas dan mata pelajaran, lalu nilai akhir
            dan predikat dihitung otomatis, sehingga penilaian lebih cepat, akurat, dan transparan.
            @if (auth()->user()->isAdmin())
                Sebagai admin, Anda mengelola data siswa, guru, kelas, dan mata pelajaran, memantau seluruh nilai,
                serta mencetak laporan hasil belajar dalam format PDF.
            @else
                Sebagai guru, Anda menginput dan memperbarui nilai pada mata pelajaran yang Anda ampu,
                memantau perkembangan nilai siswa, dan mencetak laporan hasil belajar dalam format PDF.
            @endif
        </p>
    </div>

    {{-- Kartu statistik --}}
    <div class="cards">
        @foreach ($stats as $s)
            <div class="stat {{ $s['class'] }}">
                <div class="badge">
                    <svg class="ico" viewBox="0 0 24 24" style="width:26px;height:26px">
                        @switch($s['icon'])
                            @case('users') <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/> @break
                            @case('user') <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/> @break
                            @case('grid') <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/> @break
                            @case('book') <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/> @break
                            @default <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        @endswitch
                    </svg>
                </div>
                <div><small>{{ $s['label'] }}</small><strong>{{ $s['value'] }}</strong></div>
            </div>
        @endforeach
    </div>

    {{-- Grafik --}}
    <div class="charts">
        <div class="panel">
            <h3>Rata-rata Nilai Akhir per Mata Pelajaran</h3>
            <div class="chart-box">
                @if ($rataMapel->isEmpty())
                    <div class="empty">Belum ada data nilai.</div>
                @else
                    <canvas id="chartMapel"></canvas>
                @endif
            </div>
        </div>
        <div class="panel">
            <h3>Perbandingan Nilai per Tingkat Kelas</h3>
            <div class="chart-box">
                @if ($perTingkat->isEmpty())
                    <div class="empty">Belum ada data nilai.</div>
                @else
                    <canvas id="chartTingkat"></canvas>
                @endif
            </div>
        </div>
    </div>

    {{-- Aktivitas terbaru --}}
    <div class="panel">
        <h3>Aktivitas Nilai Terbaru</h3>
        @forelse ($aktivitas as $n)
            @if ($loop->first) <ul class="act"> @endif
            <li>
                <span>
                    Nilai <b>{{ $n->mapel->nama_mapel }}</b> untuk <b>{{ $n->siswa->nama }}</b>
                    — {{ number_format($n->nilai_akhir, 2) }}
                    <span class="pill {{ $n->predikat }}">{{ $n->predikat }}</span>
                </span>
                <small>{{ $n->updated_at->diffForHumans() }}</small>
            </li>
            @if ($loop->last) </ul> @endif
        @empty
            <p style="color:var(--muted)">Belum ada aktivitas.</p>
        @endforelse
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const rataMapel  = @json($rataMapel);
    const perTingkat = @json($perTingkat);

    if (document.getElementById('chartMapel')) {
        new Chart(document.getElementById('chartMapel'), {
            type: 'line',
            data: {
                labels: rataMapel.map(r => r.nama),
                datasets: [{
                    label: 'Rata-rata nilai akhir',
                    data: rataMapel.map(r => r.rata),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,.12)',
                    fill: true, tension: .35, pointRadius: 5, pointBackgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { min: 0, max: 100 } },
                plugins: { legend: { display: false } }
            }
        });
    }

    if (document.getElementById('chartTingkat')) {
        new Chart(document.getElementById('chartTingkat'), {
            type: 'bar',
            data: {
                labels: perTingkat.map(r => 'Kelas ' + r.tingkat),
                datasets: [
                    { label: 'Tugas', data: perTingkat.map(r => r.tugas), backgroundColor: '#2563eb', borderRadius: 6 },
                    { label: 'UTS',   data: perTingkat.map(r => r.uts),   backgroundColor: '#34d399', borderRadius: 6 },
                    { label: 'UAS',   data: perTingkat.map(r => r.uas),   backgroundColor: '#8b5cf6', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { min: 0, max: 100 } }
            }
        });
    }
</script>
@endpush