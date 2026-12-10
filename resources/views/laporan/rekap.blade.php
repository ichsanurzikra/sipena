<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai {{ $mapel->nama_mapel }} - {{ $kelas->nama_kelas }}</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h3 { font-size: 13px; margin: 14px 0 6px; color: #0b1f4d; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background: #0b1f4d; color: #fff; padding: 7px 6px; border: 1px solid #0b1f4d; font-size: 10.5px; }
        table.data td { padding: 5px 6px; border: 1px solid #94a3b8; }
        .c { text-align: center; }
        .id td { padding: 2px 0; }
        table.sum { border-collapse: collapse; margin-top: 8px; }
        table.sum td { border: 1px solid #94a3b8; padding: 6px 14px; text-align: center; }
        table.sum .h { background: #eff6ff; font-size: 9.5px; color: #475569; }
    </style>
</head>
<body>
    @include('laporan._kop', ['judul' => 'REKAP NILAI SISWA', 'sub' => 'Tahun Ajaran ' . $tahunAjaran])

    <table class="id">
        <tr><td width="95">Mata Pelajaran</td><td>: <b>{{ $mapel->nama_mapel }}</b></td></tr>
        <tr><td>Kelas</td><td>: <b>{{ $kelas->nama_kelas }}</b></td></tr>
        <tr><td>Siswa dinilai</td><td>: {{ $ringkas['dinilai'] }} dari {{ $ringkas['total'] }} siswa</td></tr>
    </table>

    <h3>Daftar Nilai</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="28">No</th><th width="58">NIS</th><th>Nama Siswa</th>
                <th width="45">Tugas</th><th width="40">UTS</th><th width="40">UAS</th>
                <th width="52">Akhir</th><th width="50">Predikat</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($siswa as $s)
            @php $n = $s->nilai->first(); @endphp
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td class="c">{{ $n ? rtrim(rtrim(number_format($n->tugas, 2), '0'), '.') : '-' }}</td>
                <td class="c">{{ $n ? rtrim(rtrim(number_format($n->uts, 2), '0'), '.') : '-' }}</td>
                <td class="c">{{ $n ? rtrim(rtrim(number_format($n->uas, 2), '0'), '.') : '-' }}</td>
                <td class="c"><b>{{ $n ? number_format($n->nilai_akhir, 2) : '-' }}</b></td>
                <td class="c">{{ $n->predikat ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h3>Ringkasan Kelas</h3>
    <table class="sum">
        <tr class="h">
            <td>Rata-rata</td><td>Tertinggi</td><td>Terendah</td>
            <td>Predikat A</td><td>Predikat B</td><td>Predikat C</td><td>Predikat D</td>
        </tr>
        <tr>
            <td><b>{{ number_format($ringkas['rata'], 2) }}</b></td>
            <td>{{ number_format($ringkas['tertinggi'], 2) }}</td>
            <td>{{ number_format($ringkas['terendah'], 2) }}</td>
            @foreach (['A', 'B', 'C', 'D'] as $p)
                <td>{{ $ringkas['sebaran'][$p] ?? 0 }}</td>
            @endforeach
        </tr>
    </table>

    <div style="margin-top:26px;font-size:10px;color:#64748b">
        Dicetak oleh {{ $pencetak }} pada {{ $tanggal }}.
    </div>
</body>
</html>