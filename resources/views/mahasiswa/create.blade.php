@extends('layout')

@section('content')

<h3>Tambah Mahasiswa</h3>

<form action="{{ route('mahasiswa.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control">
    </div>

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control">
    </div>

    <div class="mb-3">
        <label>Program Studi</label>
        <input type="text" name="program_studi" class="form-control">
    </div>

    <div class="mb-3">
        <label>Angkatan</label>
        <input type="number" name="angkatan" class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection