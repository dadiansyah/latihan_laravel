@extends('layouts.master')

@section('title', 'Data Penulis')

@section('content')

<x-table-card 
    title="www.agussuratna.net" 
    subtitle="Data Penulis"
    icon="fa-solid fa-pen-nib"
    addUrl="/penulis/penulistambah"
    addText="Tambah Penulis">
    
    <thead>
        <tr>
            <th>Nama Penulis</th>
            <th>HP Penulis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($datapenulis as $p)
        <tr>
            <td>{{ $p->namapenulis }}</td>
            <td>{{ $p->hppenulis }}</td>
            <td>
                <div class="action">
                    <a href="/penulis/penulisedit/{{ $p->idpenulis }}" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="/penulis/penulishapus/{{ $p->idpenulis }}" 
                       class="btn-delete"
                       onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus data penulis ini?')">
                       <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data penulis.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@endsection