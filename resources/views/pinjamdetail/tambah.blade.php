@extends('layouts.master')

@section('title', 'Tambah Detail Peminjaman')

@section('content')

<x-form-split 
    formTitle="Tambah Detail Pinjam"
    backUrl="{{ route('pinjamdetail.index') }}"
    icon="fa-solid fa-list-check"
    rightTitle="Library Detail Management"
    rightSubtitle="Tambahkan buku ke transaksi peminjaman dengan mudah.">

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

    <form method="POST" action="{{ route('pinjamdetail.store') }}">
        @csrf

        <div class="form-group">
            <label><i class="fa-solid fa-receipt"></i> Transaksi Peminjaman</label>
            <select name="idpinjam" class="form-control" required>
                <option value="">-- Pilih Transaksi --</option>
                @foreach($pinjam as $item)
                    <option value="{{ $item->idpinjam }}" {{ old('idpinjam') == $item->idpinjam ? 'selected' : '' }}>
                        ID: {{ $item->idpinjam }} - {{ $item->siswa->nama ?? 'Unknown' }} ({{ \Carbon\Carbon::parse($item->tglpinjam)->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book"></i> Pilih Buku</label>
            <select name="idbuku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $item)
                    <option value="{{ $item->idbuku }}" {{ old('idbuku') == $item->idbuku ? 'selected' : '' }}>
                        {{ $item->kodebuku }} - {{ $item->judul }} (Stok: {{ $item->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Detail
        </button>
    </form>

</x-form-split>

@endsection