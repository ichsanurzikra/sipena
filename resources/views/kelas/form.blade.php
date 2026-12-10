@extends('layouts.app')
@section('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
    @php $isEdit = isset($kelas); @endphp
    <h1 class="page-title">{{ $isEdit ? 'Edit Kelas' : 'Tambah Kelas' }}</h1>
    <p class="page-sub">Isi data kelas dengan lengkap</p>

    <div class="panel">
        <form method="POST" action="{{ $isEdit ? route('kelas.update', $kelas) : route('kelas.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="form-grid">
                <div class="fg full">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" id="nama_kelas" name="nama_kelas" class="input"
                           value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" placeholder="Contoh: XI IPA 2">
                    @error('nama_kelas') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="fg">
                    <label for="tingkat">Tingkat</label>
                    <select id="tingkat" name="tingkat" class="select">
                        <option value="">-- Pilih tingkat --</option>
                        @foreach (['X', 'XI', 'XII'] as $t)
                            <option value="{{ $t }}" @selected(old('tingkat', $kelas->tingkat ?? '') == $t)>Kelas {{ $t }}</option>
                        @endforeach
                    </select>
                    @error('tingkat') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="fg">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan" name="jurusan" class="select">
                        <option value="">-- Pilih jurusan --</option>
                        @foreach (['IPA', 'IPS'] as $j)
                            <option value="{{ $j }}" @selected(old('jurusan', $kelas->jurusan ?? '') == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jurusan') <div class="err">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:10px">
                <button type="submit" class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kelas' }}</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection