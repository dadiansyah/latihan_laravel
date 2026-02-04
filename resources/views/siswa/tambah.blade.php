@extends('layouts.master')

@section('title', 'Tambah Data Siswa')

@section('content')

<x-form-split 
    formTitle="Tambah Data Siswa"
    backUrl="/siswa"
    icon="fa-solid fa-school"
    rightTitle="Sistem Informasi Sekolah"
    rightSubtitle="Kelola data siswa secara modern, cepat, dan aman.">

    <form action="/siswa/store" method="post">
        {{ csrf_field() }}

        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" required>
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="number" name="hp" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data
        </button>
    </form>

</x-form-split>

@endsection