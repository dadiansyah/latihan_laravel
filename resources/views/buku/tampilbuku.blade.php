@extends('layouts.master')

@section('title', 'Data Buku - Perpustakaan')

@section('content')

<x-table-card 
    title="Sistem Perpustakaan" 
    subtitle="Manajemen Inventaris Data Buku"
    icon="fa-solid fa-book-bookmark"
    addUrl="{{ route('buku.tambah') }}"
    addText="Tambah Buku">
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>Kode</th>
            <th>Judul Buku</th>
            <th style="text-align: center;">Stok</th>
            <th>Penerbit</th>
            <th>Penulis</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($buku as $key => $item)
        <tr>
            <td style="text-align: center;">{{ $key + 1 }}</td>
            <td style="font-weight: 600; color: #1e40af;">{{ $item->kodebuku }}</td>
            <td>{{ $item->judul }}</td>
            <td style="text-align: center;">
                <span class="badge-stok">{{ $item->stok }}</span>
            </td>
            <td>{{ $item->penerbit->namapenerbit ?? '-' }}</td>
            <td>{{ $item->penulis->namapenulis ?? '-' }}</td>
            <td>
                <div class="action-group">
                    <a href="{{ route('buku.edit', $item->idbuku) }}" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="{{ route('buku.destroy', $item->idbuku) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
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
            <td colspan="7" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data buku.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@if(session()->has('success'))
@push('scripts')
<script>
    // Auto hide success message after 5 seconds
    setTimeout(function() {
        const alert = document.querySelector('.alert-success');
        if(alert) {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }
    }, 5000);
</script>
@endpush
@endif

@endsection

@push('extra-styles')
<style>
.badge-stok {
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    font-weight: 500;
}

.action-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>
@endpush