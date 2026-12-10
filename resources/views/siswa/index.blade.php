@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Data Siswa</h1>
            <p class="page-sub">Kelola data siswa sekolah</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('siswa.create') }}" class="btn">+ Tambah Siswa</a>
        @endif
    </div>

    <div class="panel">
        {{-- Pencarian dan filter --}}
        <form method="GET" action="{{ route('siswa.index') }}" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama atau NIS...">
            <select name="kelas_id" class="select">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            @if (request()->hasAny(['q', 'kelas_id']))
                <a href="{{ route('siswa.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Foto</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        @if (auth()->user()->isAdmin()) <th>Aksi</th> @endif
                    </tr>
                </thead>
                <tbody>
                @forelse ($siswa as $s)
                    <tr>
                        <td>{{ $siswa->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($s->foto)
                                <img src="{{ asset('storage/' . $s->foto) }}" class="foto" alt="{{ $s->nama }}">
                            @else
                                <div class="foto-ph">{{ strtoupper(substr($s->nama, 0, 1)) }}</div>
                            @endif
                        </td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas->nama_kelas }}</td>
                        @if (auth()->user()->isAdmin())
                        <td>
                            <div class="aksi">
                                <a href="{{ route('siswa.edit', $s) }}" class="ib edit" title="Edit">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('siswa.destroy', $s) }}"
                                      onsubmit="return confirm('Hapus siswa {{ addslashes($s->nama) }}? Nilainya juga akan ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="ib del" title="Hapus">
                                        <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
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