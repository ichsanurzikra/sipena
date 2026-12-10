<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Belajar - {{ $siswa->nama }}</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h3 { font-size: 13px; margin: 14px 0 6px; color: #0b1f4d; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background: #0b1f4d; color: #fff; padding: 7px 6px; border: 1px solid #0b1f4d; font-size: 10.5px; }
        table.data td { padding: 6px; border: 1px solid #94a3b8; }
        .c { text-align: center; }
        .total td { font-weight: bold; background: #eff6ff; }
        .id td { padding: 2px 0; }
        .ket { font-size: 9px; color: #64748b; margin-top: 8px; }
    </style>
</head>
<body>
    @include('laporan._kop', ['judul' => 'LAPORAN HASIL BELAJAR', 'sub' => 'Tahun Ajaran ' . $tahunAjaran])

    <h3>Identitas Siswa</h3>
    <table class="id">
        <tr><td width="70">Nama</td><td>: {{ $siswa->nama }}</td></tr>
        <tr><td>NIS</td><td>: {{ $siswa->nis }}</td></tr>
        <tr><td>Kelas</td><td>: {{ $siswa->kelas->nama_kelas }}</td></tr>
    </table>

    <h3>Nilai Mata Pelajaran</h3>
    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Mata Pelajaran</th>
                <th width="60">Nilai Tugas</th>
                <th width="55">Nilai UTS</th>
                <th width="55">Nilai UAS</th>
                <th width="60">Nilai Akhir</th>
                <th width="55">Predikat</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($nilai as $n)
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td>{{ $n->mapel->nama_mapel }}</td>
                <td class="c">{{ rtrim(rtrim(number_format($n->tugas, 2), '0'), '.') }}</td>
                <td class="c">{{ rtrim(rtrim(number_format($n->uts, 2), '0'), '.') }}</td>
                <td class="c">{{ rtrim(rtrim(number_format($n->uas, 2), '0'), '.') }}</td>
                <td class="c"><b>{{ number_format($n->nilai_akhir, 2) }}</b></td>
                <td class="c">{{ $n->predikat }}</td>
            </tr>
        @endforeach
            <tr class="total">
                <td colspan="5" class="c">Rata-rata Nilai</td>
                <td class="c">{{ number_format($rata, 2) }}</td>
                <td class="c">{{ $predikatRata }}</td>
            </tr>
        </tbody>
    </table>

    <div class="ket">
        Rumus nilai akhir: (Tugas × 30%) + (UTS × 30%) + (UAS × 40%).
        Predikat: A ≥ 80, B ≥ 70, C ≥ 60, D &lt; 60.
    </div>

    <table width="100%" style="margin-top:34px">
        <tr>
            <td width="50%" valign="bottom">
                <img src="data:image/svg+xml;base64,{{ $qr }}" width="85" height="85">
                <div style="font-size:8.5px;color:#64748b;margin-top:4px">
                    Pindai untuk memverifikasi<br>keaslian laporan ini.
                </div>
            </td>
            <td width="50%" align="center" valign="top">
                Bukittinggi, {{ $tanggal }}<br>
                Wali Kelas
                <br><br><br><br>
                ______________________
            </td>
        </tr>
    </table>
</body>
</html>