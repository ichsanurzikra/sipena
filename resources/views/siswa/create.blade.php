@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
    <h1 class="page-title">Tambah Siswa</h1>
    <p class="page-sub">Isi data siswa baru dengan lengkap</p>
    <div class="panel">
        @include('siswa._form')
    </div>
@endsection