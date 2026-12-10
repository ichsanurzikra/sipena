@extends('layouts.app')
@section('title', 'Data Guru')

@push('styles')
<style>
    .chip{display:inline-block;background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:20px;font-size:12px;margin:2px 4px 2px 0}
    .checks{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:8px}
    .checks label{display:flex;align-items:center;gap:8px;font-weight:400;padding:9px 12px;border:1.5px solid var(--line);
        border-radius:10px;cursor:pointer;margin:0}
    .checks label:hover{background:#f8fafc}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Data Guru</h1>
            <p class="page-sub">Kelola akun guru dan mata pelajaran yang diampu</p>
        </div>
        <a href="{{ route('guru.create') }}" class="btn">+ Tambah Guru</a>
    </div>

    <div class="panel">
        <form method="GET" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama atau email...">
            <select name="mapel_id" class="select">
                <option value="">Semua Mapel</option>
                @foreach ($daftarMapel as $m)
                    <option value="{{ $m->id }}" @selected(request('mapel_id') == $m->id)>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            @if (request()->hasAny(['q', 'mapel_id']))
                <a href="{{ route('guru.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th style="width:50px">No</th><th>Nama Guru</th><th>Email</th><th>Mata Pelajaran</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($guru as $g)
                    <tr>
                        <td>{{ $guru->firstItem() + $loop->index }}</td>
                        <td><b>{{ $g->name }}</b></td>
                        <td>{{ $g->email }}</td>
                        <td>
                            @forelse ($g->mapel as $m)
                                <span class="chip">{{ $m->nama_mapel }}</span>
                            @empty
                                <span style="color:var(--muted)">Belum ada</span>
                            @endforelse
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('guru.edit', $g) }}" class="ib edit" title="Edit">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('guru.destroy', $g) }}"
                                      onsubmit="return confirm('Hapus akun guru {{ addslashes($g->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="ib del" title="Hapus">
                                        <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:30px">Data guru tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="foot">
            <span>Menampilkan {{ $guru->firstItem() ?? 0 }} - {{ $guru->lastItem() ?? 0 }} dari {{ $guru->total() }} data</span>
            {{ $guru->links() }}
        </div>
    </div>
@endsection