@extends('layout')

@section('content')

<a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
    Tambah Mahasiswa
</a>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Prodi</th>
        <th>Angkatan</th>
        <th>Aksi</th>
    </tr>

    @foreach($mahasiswas as $item)

    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama_lengkap }}</td>
        <td>{{ $item->nim }}</td>
        <td>{{ $item->program_studi }}</td>
        <td>{{ $item->angkatan }}</td>

        <td>

            <a href="{{ route('mahasiswa.show', $item->id) }}"
                class="btn btn-info btn-sm">
                Detail
            </a>

            <a href="{{ route('mahasiswa.edit', $item->id) }}"
                class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('mahasiswa.destroy', $item->id) }}"
                method="POST"
                style="display:inline-block;">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection 