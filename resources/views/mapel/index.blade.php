@extends('layouts.app')
@section('title', 'Mata Pelajaran')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mata Pelajaran</h1>
            <p class="page-sub">Kelola daftar mata pelajaran</p>
        </div>
        <a href="{{ route('mapel.create') }}" class="btn">+ Tambah Mapel</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" class="input" placeholder="Cari mata pelajaran...">
            <button type="submit" class="btn">Cari</button>
            @if (request()->filled('q'))
                <a href="{{ route('mapel.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th style="width:50px">No</th><th>Mata Pelajaran</th><th>Guru Pengampu</th><th>Data Nilai</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($mapel as $m)
                    <tr>
                        <td>{{ $mapel->firstItem() + $loop->index }}</td>
                        <td><b>{{ $m->nama_mapel }}</b></td>
                        <td>{{ $m->guru_count }} guru</td>
                        <td>{{ $m->nilai_count }} nilai</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('mapel.edit', $m) }}" class="ib edit" title="Edit">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('mapel.destroy', $m) }}"
                                      onsubmit="return confirm('Hapus mata pelajaran {{ addslashes($m->nama_mapel) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="ib del" title="Hapus">
                                        <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:30px">Mata pelajaran tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="foot">
            <span>Menampilkan {{ $mapel->firstItem() ?? 0 }} - {{ $mapel->lastItem() ?? 0 }} dari {{ $mapel->total() }} data</span>
            {{ $mapel->links() }}
        </div>
    </div>
@endsection