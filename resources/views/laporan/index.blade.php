@extends('layouts.app')
@section('title', 'Laporan')

@push('styles')
<style>
    .btn-sm{padding:7px 12px;font-size:12.5px;border-radius:8px}
    .btn-out{background:#fff;color:var(--blue);border:1.5px solid var(--blue)}
    .btn-out:hover{background:#eff6ff}
    .grid2{display:grid;grid-template-columns:1fr;gap:16px;margin-bottom:16px}
    .rekap-form{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end}
    .rekap-form .fg{flex:1;min-width:180px}
    .muted{color:var(--muted);font-size:12.5px}
</style>
@endpush

@section('content')
    <h1 class="page-title">Laporan</h1>
    <p class="page-sub">Cetak laporan hasil belajar dan rekap nilai dalam format PDF</p>

    @if ($errors->any())
        <div class="alert err">{{ $errors->first() }}</div>
    @endif

    {{-- Rekap per kelas --}}
    <div class="panel grid2">
        <div>
            <h3>Rekap Nilai per Kelas</h3>
            <form method="GET" action="{{ route('laporan.rekap') }}" class="rekap-form">
                <div class="fg">
                    <label>Kelas</label>
                    <select name="kelas_id" class="select" style="width:100%" required>
                        <option value="">-- Pilih kelas --</option>
                        @foreach ($daftarKelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fg">
                    <label>Mata Pelajaran</label>
                    <select name="mapel_id" class="select" style="width:100%" required>
                        <option value="">-- Pilih mapel --</option>
                        @foreach ($daftarMapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-out">Lihat PDF</button>
                <button type="submit" name="unduh" value="1" class="btn">Unduh PDF</button>
            </form>
        </div>
    </div>

    {{-- Laporan per siswa --}}
    <div class="panel">
        <h3>Laporan Hasil Belajar per Siswa</h3>
        @if (auth()->user()->isGuru())
            <p class="muted" style="margin-bottom:12px">Laporan Anda hanya memuat mata pelajaran yang Anda ampu.</p>
        @endif

        <form method="GET" action="{{ route('laporan.index') }}" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama atau NIS...">
            <select name="kelas_id" class="select">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            @if (request()->hasAny(['q', 'kelas_id']))
                <a href="{{ route('laporan.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th style="width:50px">No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Mapel Bernilai</th><th>Laporan</th></tr>
                </thead>
                <tbody>
                @forelse ($siswa as $s)
                    <tr>
                        <td>{{ $siswa->firstItem() + $loop->index }}</td>
                        <td>{{ $s->nis }}</td>
                        <td><b>{{ $s->nama }}</b></td>
                        <td>{{ $s->kelas->nama_kelas }}</td>
                        <td>{{ $s->nilai_count }}</td>
                        <td>
                            @if ($s->nilai_count > 0)
                                <div class="aksi">
                                    <a href="{{ route('laporan.rapor', $s) }}" target="_blank" class="btn btn-sm btn-out">Lihat</a>
                                    <a href="{{ route('laporan.rapor', [$s, 'unduh' => 1]) }}" class="btn btn-sm">Unduh PDF</a>
                                </div>
                            @else
                                <span class="muted">Belum ada nilai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">Data siswa tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="foot">
            <span>Menampilkan {{ $siswa->firstItem() ?? 0 }} - {{ $siswa->lastItem() ?? 0 }} dari {{ $siswa->total() }} data</span>
            {{ $siswa->links() }}
        </div>
    </div>
@endsection