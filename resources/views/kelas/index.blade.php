@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Data Kelas</h1>
            <p class="page-sub">Kelola data kelas sekolah</p>
        </div>
        <a href="{{ route('kelas.create') }}" class="btn">+ Tambah Kelas</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama kelas...">
            <select name="tingkat" class="select">
                <option value="">Semua Tingkat</option>
                @foreach (['X', 'XI', 'XII'] as $t)
                    <option value="{{ $t }}" @selected(request('tingkat') == $t)>Kelas {{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            @if (request()->hasAny(['q', 'tingkat']))
                <a href="{{ route('kelas.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th style="width:50px">No</th><th>Nama Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Jumlah Siswa</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($kelas as $k)
                    <tr>
                        <td>{{ $kelas->firstItem() + $loop->index }}</td>
                        <td><b>{{ $k->nama_kelas }}</b></td>
                        <td>{{ $k->tingkat }}</td>
                        <td>{{ $k->jurusan }}</td>
                        <td>{{ $k->siswa_count }} siswa</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('kelas.edit', $k) }}" class="ib edit" title="Edit">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('kelas.destroy', $k) }}"
                                      onsubmit="return confirm('Hapus kelas {{ addslashes($k->nama_kelas) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="ib del" title="Hapus">
                                        <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">Data kelas tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="foot">
            <span>Menampilkan {{ $kelas->firstItem() ?? 0 }} - {{ $kelas->lastItem() ?? 0 }} dari {{ $kelas->total() }} data</span>
            {{ $kelas->links() }}
        </div>
    </div>
@endsection