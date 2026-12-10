@extends('layouts.app')
@section('title', isset($mapel) ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')

@section('content')
    @php $isEdit = isset($mapel); @endphp
    <h1 class="page-title">{{ $isEdit ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h1>
    <p class="page-sub">Isi nama mata pelajaran</p>

    <div class="panel">
        <form method="POST" action="{{ $isEdit ? route('mapel.update', $mapel) : route('mapel.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="form-grid">
                <div class="fg full">
                    <label for="nama_mapel">Nama Mata Pelajaran</label>
                    <input type="text" id="nama_mapel" name="nama_mapel" class="input"
                           value="{{ old('nama_mapel', $mapel->nama_mapel ?? '') }}" placeholder="Contoh: Matematika">
                    @error('nama_mapel') <div class="err">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:10px">
                <button type="submit" class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mapel' }}</button>
                <a href="{{ route('mapel.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection