@extends('layout')

@section('content')

<h3>Edit Mahasiswa</h3>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
    method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text"
            name="nama_lengkap"
            value="{{ $mahasiswa->nama_lengkap }}"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>NIM</label>
        <input type="text"
            name="nim"
            value="{{ $mahasiswa->nim }}"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Program Studi</label>
        <input type="text"
            name="program_studi"
            value="{{ $mahasiswa->program_studi }}"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Angkatan</label>
        <input type="number"
            name="angkatan"
            value="{{ $mahasiswa->angkatan }}"
            class="form-control">
    </div>

    <button class="btn btn-warning">
        Update
    </button>

</form>

@endsection