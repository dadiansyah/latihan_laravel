@extends('layouts.master')

@section('title', 'Edit Data Buku')

@section('content')

<x-form-card 
    title="Edit Data Buku"
    icon="fa-solid fa-pen-to-square"
    backUrl="{{ route('buku.index') }}">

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

    <form method="POST" action="{{ route('buku.update', $buku->idbuku) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label><i class="fa-solid fa-barcode"></i> Kode Buku</label>
            <input 
                type="text" 
                name="kodebuku" 
                class="form-control" 
                value="{{ old('kodebuku', $buku->kodebuku) }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book-open"></i> Judul Buku</label>
            <input 
                type="text" 
                name="judul" 
                class="form-control" 
                value="{{ old('judul', $buku->judul) }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-boxes-stacked"></i> Stok</label>
            <input 
                type="number" 
                name="stok" 
                class="form-control" 
                min="0"
                value="{{ old('stok', $buku->stok) }}"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-building"></i> Penerbit</label>
            <select name="idpenerbit" class="form-control" required>
                <option value="">-- Pilih Penerbit --</option>
                @foreach($penerbit as $item)
                    <option value="{{ $item->idpenerbit }}" {{ old('idpenerbit', $buku->idpenerbit) == $item->idpenerbit ? 'selected' : '' }}>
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
                    <option value="{{ $item->idpenulis }}" {{ old('idpenulis', $buku->idpenulis) == $item->idpenulis ? 'selected' : '' }}>
                        {{ $item->namapenulis }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk icon"></i> Simpan Perubahan
        </button>
    </form>

</x-form-card>

@endsection