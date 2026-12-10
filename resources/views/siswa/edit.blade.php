@extends('layouts.app')
@section('title', 'Edit Siswa')

@section('content')
    <h1 class="page-title">Edit Siswa</h1>
    <p class="page-sub">Perbarui data {{ $siswa->nama }}</p>
    <div class="panel">
        @include('siswa._form')
    </div>
@endsection