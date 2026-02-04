@extends('layouts.master')

@section('title', 'Data Siswa - Sistem Akademik')

@section('content')

<x-table-card 
    title="Sistem Akademik" 
    subtitle="Manajemen Data Siswa"
    icon="fa-solid fa-school"
    addUrl="/siswa/tambah"
    addText="Tambah Siswa">
    
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>HP</th>
        <th>Aksi</th>
    </tr>

    @foreach($datasiswa as $s)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>
        <td title="{{ $s->alamat }}">{{ $s->alamat }}</td>
        <td>{{ $s->hp }}</td>

        <td>
            <div class="action">
                <a href="/siswa/edit/{{ $s->id }}" class="btn-edit">
                    <i class="fa-solid fa-pen"></i> Edit
                </a>

                <a href="/siswa/hapus/{{ $s->id }}"
                   class="btn-delete"
                   onclick="return confirmDelete()">
                    <i class="fa-solid fa-trash"></i> Hapus
                </a>
            </div>
        </td>
    </tr>
    @endforeach

</x-table-card>

@endsection