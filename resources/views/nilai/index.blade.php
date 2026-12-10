@extends('layouts.app')
@section('title', 'Data Nilai')

@push('styles')
<style>
    .filter-box{display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end}
    .filter-box .fg{min-width:200px;flex:1}
    .nilai-in{width:84px;padding:8px 10px;border:1.5px solid #cbd5e1;border-radius:8px;font-size:14px;text-align:center;font-family:inherit}
    .nilai-in:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
    .table th.c,.table td.c{text-align:center}
    .akhir{font-weight:700;color:var(--navy)}
    .pill{display:inline-block;min-width:26px;text-align:center;padding:3px 9px;border-radius:8px;font-weight:700;font-size:12px;background:#f1f5f9;color:#64748b}
    .pill.A{background:#dcfce7;color:#166534}
    .pill.B{background:#dbeafe;color:#1e40af}
    .pill.C{background:#fef3c7;color:#92400e}
    .pill.D{background:#fee2e2;color:#b91c1c}
    .rumus{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-top:18px}
    .rumus .box{background:#eff6ff;color:#1e3a8a;padding:14px 18px;border-radius:12px;font-size:13px;line-height:1.6;flex:1;min-width:260px}
    .sum{display:flex;gap:18px;flex-wrap:wrap;color:var(--muted);font-size:13px;margin:6px 0 14px}
    .sum b{color:var(--navy)}
    .info{background:#fef9c3;color:#854d0e;padding:12px 16px;border-radius:12px;margin-bottom:14px;font-size:13px}
</style>
@endpush

@section('content')
    @php $guru = auth()->user()->isGuru(); @endphp

    <h1 class="page-title">{{ $guru ? 'Input Nilai Siswa' : 'Data Nilai Siswa' }}</h1>
    <p class="page-sub">{{ $guru ? 'Masukkan nilai siswa dengan mudah' : 'Pantau nilai seluruh siswa (hanya lihat)' }}</p>

    <div class="panel">
        @if ($daftarMapel->isEmpty())
            <div class="info">Anda belum ditugaskan pada mata pelajaran apa pun. Hubungi admin untuk mengatur mapel yang Anda ampu.</div>
        @endif

        {{-- Pilih kelas dan mapel --}}
        <form method="GET" action="{{ route('nilai.index') }}" class="filter-box">
            <div class="fg">
                <label for="kelas_id">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="select" style="width:100%" required>
                    <option value="">-- Pilih kelas --</option>
                    @foreach ($daftarKelas as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="fg">
                <label for="mapel_id">Mata Pelajaran</label>
                <select id="mapel_id" name="mapel_id" class="select" style="width:100%" required>
                    <option value="">-- Pilih mata pelajaran --</option>
                    @foreach ($daftarMapel as $m)
                        <option value="{{ $m->id }}" @selected(request('mapel_id') == $m->id)>{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Tampilkan</button>
        </form>
    </div>

    @if ($siswa !== null)
        @php
            $terisi = $siswa->filter(fn ($s) => $s->nilai->isNotEmpty());
            $rata = $terisi->isNotEmpty() ? $terisi->avg(fn ($s) => $s->nilai->first()->nilai_akhir) : null;
        @endphp

        <div class="panel" style="margin-top:16px">
            <h3>{{ $mapel->nama_mapel }} — Kelas {{ $kelas->nama_kelas }}</h3>

            <div class="sum">
                <span>Jumlah siswa: <b>{{ $siswa->count() }}</b></span>
                <span>Sudah dinilai: <b>{{ $terisi->count() }}</b></span>
                <span>Rata-rata kelas: <b>{{ $rata !== null ? number_format($rata, 2) : '-' }}</b></span>
            </div>

            @if ($errors->any())
                <div class="alert err">{{ $errors->first() }}</div>
            @endif

            @if ($siswa->isEmpty())
                <p style="color:var(--muted);padding:20px 0">Belum ada siswa di kelas ini.</p>
            @else
                <form method="POST" action="{{ route('nilai.store') }}" id="formNilai">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
                    <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width:50px">No</th>
                                    <th>Nama Siswa</th>
                                    <th class="c">Tugas (30%)</th>
                                    <th class="c">UTS (30%)</th>
                                    <th class="c">UAS (40%)</th>
                                    <th class="c">Nilai Akhir</th>
                                    <th class="c">Predikat</th>
                                    @if ($guru) <th class="c">Aksi</th> @endif
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($siswa as $s)
                                @php $n = $s->nilai->first(); @endphp
                                <tr @if ($guru) data-row @endif>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><b>{{ $s->nama }}</b><br><small style="color:var(--muted)">NIS {{ $s->nis }}</small></td>

                                    @if ($guru)
                                        @foreach (['tugas', 'uts', 'uas'] as $f)
                                            <td class="c">
                                                <input type="number" class="nilai-in" min="0" max="100" step="0.01"
                                                       name="nilai[{{ $s->id }}][{{ $f }}]"
                                                       value="{{ old("nilai.{$s->id}.{$f}", $n ? (float) $n->$f : '') }}">
                                            </td>
                                        @endforeach
                                        <td class="c akhir">-</td>
                                        <td class="c"><span class="pill pred">-</span></td>
                                        <td class="c">
                                            @if ($n)
                                                <button type="submit" form="del-{{ $n->id }}" class="ib del" title="Hapus nilai"
                                                        onclick="return confirm('Hapus nilai {{ addslashes($s->nama) }}?')">
                                                    <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                </button>
                                            @endif
                                        </td>
                                    @else
                                        <td class="c">{{ $n ? (float) $n->tugas : '-' }}</td>
                                        <td class="c">{{ $n ? (float) $n->uts : '-' }}</td>
                                        <td class="c">{{ $n ? (float) $n->uas : '-' }}</td>
                                        <td class="c akhir">{{ $n ? number_format($n->nilai_akhir, 2) : '-' }}</td>
                                        <td class="c"><span class="pill {{ $n->predikat ?? '' }}">{{ $n->predikat ?? '-' }}</span></td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="rumus">
                        <div class="box">
                            <b>Rumus Nilai Akhir:</b><br>
                            (Tugas × 30%) + (UTS × 30%) + (UAS × 40%)<br>
                            Predikat: A ≥ 80 &nbsp;•&nbsp; B ≥ 70 &nbsp;•&nbsp; C ≥ 60 &nbsp;•&nbsp; D &lt; 60
                        </div>
                        @if ($guru)
                            <button type="submit" class="btn" style="padding:14px 24px">Simpan Nilai</button>
                        @endif
                    </div>
                </form>

                {{-- Form hapus diletakkan di luar form utama (form tidak boleh bersarang) --}}
                @if ($guru)
                    @foreach ($siswa as $s)
                        @if ($n = $s->nilai->first())
                            <form id="del-{{ $n->id }}" method="POST" action="{{ route('nilai.destroy', $n) }}" style="display:none">
                                @csrf @method('DELETE')
                            </form>
                        @endif
                    @endforeach
                @endif
            @endif
        </div>
    @endif
@endsection

@if (auth()->user()->isGuru())
@push('scripts')
<script>
    function predikat(n){ return n >= 80 ? 'A' : n >= 70 ? 'B' : n >= 60 ? 'C' : 'D'; }

    document.querySelectorAll('tr[data-row]').forEach(tr => {
        const inputs = tr.querySelectorAll('input.nilai-in');
        const out = tr.querySelector('.akhir');
        const pill = tr.querySelector('.pred');

        const hitung = () => {
            const v = [...inputs].map(i => i.value === '' ? null : parseFloat(i.value));
            if (v.every(x => x === null)) {
                out.textContent = '-';
                pill.textContent = '-';
                pill.className = 'pill pred';
                return;
            }
            const [t, m, a] = v.map(x => x || 0);
            const n = Math.round((t * 0.3 + m * 0.3 + a * 0.4) * 100) / 100;
            const g = predikat(n);
            out.textContent = n.toFixed(2);
            pill.textContent = g;
            pill.className = 'pill pred ' + g;
        };

        inputs.forEach(i => i.addEventListener('input', hitung));
        hitung();
    });
</script>
@endpush
@endif