@extends('layouts.master')

@section('title', 'Data Peminjaman - Perpustakaan')

@section('content')

<x-table-card 
    title="Data Peminjaman Buku" 
    subtitle="Manajemen Transaksi Peminjaman"
    icon="fa-solid fa-handshake"
    addUrl="{{ route('pinjam.tambah') }}"
    addText="Tambah Peminjaman">
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>ID Pinjam</th>
            <th>Nama Siswa</th>
            <th>Nama Petugas</th>
            <th style="text-align: center;">Tanggal Pinjam</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pinjam as $key => $item)
        <tr>
            <td style="text-align: center;">{{ $key + 1 }}</td>
            <td style="font-weight: 600; color: #0f172a;">{{ $item->idpinjam }}</td>
            <td>{{ $item->siswa->nama ?? '-' }}</td>
            <td>{{ $item->petugas->namapetugas ?? '-' }}</td>
            <td style="text-align: center;">
                <span class="badge-date">
                    <i class="fa-solid fa-calendar-days"></i>
                    {{ \Carbon\Carbon::parse($item->waktu_pinjam)->format('d/m/Y H:i') }}
                </span>
            </td>
            <td>
                <div class="action-group">
                    <a href="{{ route('pinjam.edit', $item->idpinjam) }}" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="{{ route('pinjam.destroy', $item->idpinjam) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?')">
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
            <td colspan="6" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data peminjaman.
            </td>
        </tr>
        @endforelse
    </tbody>

</x-table-card>

@if(session()->has('success'))
<script>
    setTimeout(function() {
        const alert = document.querySelector('.alert-success');
        if(alert) alert.style.display = 'none';
    }, 5000);
</script>
@endif

@endsection

@push('extra-styles')
<style>
.badge-date {
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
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