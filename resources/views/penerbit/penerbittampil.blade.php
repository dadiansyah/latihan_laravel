@extends('layouts.master')

@section('title', 'Data Penerbit')

@section('content')

<x-table-card 
    title="www.agussuratna.net" 
    subtitle="Data Penerbit"
    icon="fa-solid fa-building"
    addUrl="/penerbit/penerbittambah"
    addText="Tambah Penerbit">
    
    <thead>
        <tr>
            <th>Nama Penerbit</th>
            <th>Kota</th>
            <th>ISBN</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($datapenerbit as $p)
        <tr>
            <td>{{ $p->namapenerbit }}</td>
            <td>{{ $p->kota }}</td>
            <td>{{ $p->isbn }}</td>
            <td>
                <div class="action">
                    <a href="/penerbit/penerbitedit/{{ $p->idpenerbit }}" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="/penerbit/penerbithapus/{{ $p->idpenerbit }}" 
                       class="btn-delete"
                       onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus data penerbit ini?')">
                       <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data penerbit.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@endsection