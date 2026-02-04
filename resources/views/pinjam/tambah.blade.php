@extends('layouts.master')

@section('title', 'Tambah Peminjaman Baru')

@section('content')

<x-form-split 
    formTitle="Tambah Data Peminjaman"
    backUrl="{{ route('pinjam.index') }}"
    icon="fa-solid fa-handshake"
    rightTitle="Library Management System"
    rightSubtitle="Input data peminjaman buku dengan sistem yang terintegrasi.">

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

    <form method="POST" action="{{ route('pinjam.store') }}">
        @csrf

        <div class="form-group">
            <label><i class="fa-solid fa-user-graduate"></i> Nama Siswa</label>
            <select name="id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswa as $item)
                    <option value="{{ $item->id }}" {{ old('id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-user-tie"></i> Nama Petugas</label>
            <select name="idpetugas" class="form-control" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($petugas as $item)
                    <option value="{{ $item->idpetugas }}" {{ old('idpetugas') == $item->idpetugas ? 'selected' : '' }}>
                        {{ $item->namapetugas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-calendar-days"></i> Tanggal Pinjam</label>
            <input 
                type="datetime-local" 
                name="waktu_pinjam" 
                class="form-control" 
                value="{{ old('waktu_pinjam', date('Y-m-d\TH:i')) }}"
                required
            >
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Peminjaman
        </button>
    </form>

</x-form-split>

@endsection