@extends('layouts.app')
@section('title', isset($guru) ? 'Edit Guru' : 'Tambah Guru')

@push('styles')
<style>
    .checks{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:8px}
    .checks label{display:flex;align-items:center;gap:8px;font-weight:400;padding:9px 12px;border:1.5px solid var(--line);
        border-radius:10px;cursor:pointer;margin:0}
    .checks label:hover{background:#f8fafc}
</style>
@endpush

@section('content')
    @php
        $isEdit = isset($guru);
        $dipilih = old('mapel', $isEdit ? $guru->mapel->pluck('id')->all() : []);
    @endphp
    <h1 class="page-title">{{ $isEdit ? 'Edit Guru' : 'Tambah Guru' }}</h1>
    <p class="page-sub">Akun ini dipakai guru untuk login ke SIPENA</p>

    <div class="panel">
        <form method="POST" action="{{ $isEdit ? route('guru.update', $guru) : route('guru.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="form-grid">
                <div class="fg">
                    <label for="name">Nama Guru</label>
                    <input type="text" id="name" name="name" class="input" value="{{ old('name', $guru->name ?? '') }}" placeholder="Nama lengkap">
                    @error('name') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="fg">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="input" value="{{ old('email', $guru->email ?? '') }}" placeholder="guru@sekolah.test">
                    @error('email') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="fg full">
                    <label for="password">Password {{ $isEdit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                    <input type="password" id="password" name="password" class="input" placeholder="Minimal 6 karakter" autocomplete="new-password">
                    @error('password') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="fg full">
                    <label>Mata Pelajaran yang Diampu</label>
                    <div class="checks">
                        @foreach ($daftarMapel as $m)
                            <label>
                                <input type="checkbox" name="mapel[]" value="{{ $m->id }}" @checked(in_array($m->id, $dipilih))>
                                {{ $m->nama_mapel }}
                            </label>
                        @endforeach
                    </div>
                    @error('mapel') <div class="err">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:10px">
                <button type="submit" class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Guru' }}</button>
                <a href="{{ route('guru.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection