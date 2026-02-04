@extends('layouts.master')

@section('title', 'Detail Peminjaman - Perpustakaan')

@section('content')

<x-table-card 
    title="Detail Peminjaman Buku" 
    subtitle="Daftar Buku yang Dipinjam"
    icon="fa-solid fa-list-check"
    addUrl="{{ route('pinjamdetail.tambah') }}"
    addText="Tambah Detail">
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>ID Detail</th>
            <th>ID Pinjam</th>
            <th>Nama Siswa</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th style="text-align: center;">Stok Tersisa</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pinjamdetail as $key => $item)
        <tr>
            <td style="text-align: center;">{{ $key + 1 }}</td>
            <td style="font-weight: 600; color: #134e4a;">{{ $item->idpinjamdetail }}</td>
            <td>{{ $item->idpinjam }}</td>
            <td>{{ $item->pinjam->siswa->nama ?? '-' }}</td>
            <td style="font-weight: 600; color: #0d9488;">{{ $item->buku->kodebuku ?? '-' }}</td>
            <td>{{ $item->buku->judul ?? '-' }}</td>
            <td style="text-align: center;">
                <span class="badge-info">{{ $item->buku->stok ?? 0 }}</span>
            </td>
            <td>
                <div class="action-group">
                    <a href="{{ route('pinjamdetail.edit', $item->idpinjamdetail) }}" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="{{ route('pinjamdetail.destroy', $item->idpinjamdetail) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus detail peminjaman ini? Stok buku akan dikembalikan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada detail peminjaman.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@endsection

@push('extra-styles')
<style>
.badge-info {
    background: #dbeafe;
    color: #1e40af;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #bfdbfe;
    font-weight: 500;
    font-size: 13px;
}

.action-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>
@endpush