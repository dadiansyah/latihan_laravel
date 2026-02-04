@extends('layouts.master')

@section('title', 'Edit Detail Peminjaman')

@section('content')

<x-form-card 
    title="Update Detail Peminjaman"
    icon="fa-solid fa-pen-to-square"
    backUrl="{{ route('pinjamdetail.index') }}">

    @if($errors->any())
    <div class="alert alert-danger" style="margin-bottom: 20px; padding: 15px; background: #fee; border-left: 4px solid #dc2626; border-radius: 8px; color: #991b1b;">
        <strong><i class="fa-solid fa-triangle-exclamation"></i></strong> {{ $errors->first() }}
    </div>
    @endif

    <div class="info-box" style="background: rgba(20, 184, 166, 0.05); padding: 15px; border-radius: 12px; border-left: 4px solid #14b8a6; margin-bottom: 25px; font-size: 13px; color: #475569;">
        <i class="fa-solid fa-circle-info"></i> 
        Mengubah buku akan secara otomatis memperbarui stok pada masing-masing data buku.
    </div>

    <form action="{{ route('pinjamdetail.update', $pinjamdetail->idpinjamdetail) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label><i class="fa-solid fa-receipt"></i> Transaksi Referensi</label>
            <select name="idpinjam" class="form-control" required>
                @foreach($pinjam as $p)
                    <option value="{{ $p->idpinjam }}" {{ $pinjamdetail->idpinjam == $p->idpinjam ? 'selected' : '' }}>
                        ID: {{ $p->idpinjam }} - {{ $p->siswa->nama ?? 'Unknown' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book"></i> Buku Dipinjam</label>
            <select name="idbuku" class="form-control" required>
                @foreach($buku as $b)
                    <option value="{{ $b->idbuku }}" {{ $pinjamdetail->idbuku == $b->idbuku ? 'selected' : '' }}>
                        {{ $b->judul }} (Tersedia: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-rotate icon"></i> Perbarui Data
        </button>
    </form>

</x-form-card>

@endsection