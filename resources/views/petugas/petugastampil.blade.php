@extends('layouts.master')

@section('title', 'Data Petugas')

@section('content')

<x-table-card 
    title="www.agussuratna.net" 
    subtitle="Data Petugas"
    icon="fa-solid fa-user-tie"
    addUrl="/petugas/petugastambah"
    addText="Tambah Petugas">
    
    <thead>
        <tr>
            <th>NIP</th>
            <th>Nama Petugas</th>
            <th>Nomor HP Petugas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($datapetugas as $p)
        <tr>
            <td>{{ $p->nip }}</td>
            <td>{{ $p->namapetugas }}</td>
            <td>{{ $p->hppetugas }}</td>
            <td>
                <div class="action">
                    <a href="/petugas/petugasedit/{{ $p->idpetugas }}" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="/petugas/petugashapus/{{ $p->idpetugas }}" 
                       class="btn-delete"
                       onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus data petugas ini?')">
                       <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data petugas.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@endsection