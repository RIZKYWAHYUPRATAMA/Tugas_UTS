@extends('layout')

@section('content')

<h3>Detail Mahasiswa</h3>

<ul class="list-group">

    <li class="list-group-item">
        Nama : {{ $mahasiswa->nama_lengkap }}
    </li>

    <li class="list-group-item">
        NIM : {{ $mahasiswa->nim }}
    </li>

    <li class="list-group-item">
        Program Studi : {{ $mahasiswa->program_studi }}
    </li>

    <li class="list-group-item">
        Angkatan : {{ $mahasiswa->angkatan }}
    </li>

</ul>

@endsection