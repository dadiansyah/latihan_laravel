@extends('layouts.master')

@section('title', 'Tambah Buku Baru')

@section('content')

<x-form-split 
    formTitle="Tambah Data Buku"
    backUrl="{{ route('buku.index') }}"
    icon="fa-solid fa-book"
    rightTitle="Sistem Manajemen Perpustakaan Digital"
    rightSubtitle="Kelola inventaris buku dengan mudah, cepat, dan efisien.">

    @if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 20px; padding: 15px; background: #fee; border-left: 4px solid #dc2626; border-radius: 8px; color: #991b1b;">
        <strong><i class="fa-solid fa-triangle-exclamation"></i> Oops!</strong> Ada kesalahan:
        <ul style="margin: 10px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('buku.store') }}">
        @csrf

        <div class="form-group">
            <label><i class="fa-solid fa-barcode"></i> Kode Buku</label>
            <input 
                type="text" 
                name="kodebuku" 
                class="form-control" 
                placeholder="Contoh: BK-001"
                value="{{ old('kodebuku') }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book-open"></i> Judul Buku</label>
            <input 
                type="text" 
                name="judul" 
                class="form-control" 
                placeholder="Masukkan judul buku"
                value="{{ old('judul') }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-boxes-stacked"></i> Stok</label>
            <input 
                type="number" 
                name="stok" 
                class="form-control" 
                placeholder="Jumlah stok"
                min="0"
                value="{{ old('stok') }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-building"></i> Penerbit</label>
            <select name="idpenerbit" class="form-control" required>
                <option value="">-- Pilih Penerbit --</option>
                @foreach($penerbit as $item)
                    <option value="{{ $item->idpenerbit }}" {{ old('idpenerbit') == $item->idpenerbit ? 'selected' : '' }}>
                        {{ $item->namapenerbit }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-pen-nib"></i> Penulis</label>
            <select name="idpenulis" class="form-control" required>
                <option value="">-- Pilih Penulis --</option>
                @foreach($penulis as $item)
                    <option value="{{ $item->idpenulis }}" {{ old('idpenulis') == $item->idpenulis ? 'selected' : '' }}>
                        {{ $item->namapenulis }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Buku
        </button>
    </form>

</x-form-split>

@endsection

@push('extra-styles')
<style>
.form-control {
    font-family: 'Poppins', sans-serif;
}

.form-control[readonly] {
    background: #f3f4f6;
    cursor: not-allowed;
}

select.form-control {
    cursor: pointer;
}
</style>
@endpush