@extends('layouts.master')

@section('title', 'Tambah Data Petugas')

@section('content')

<x-form-split 
    formTitle="Tambah Data Petugas"
    backUrl="/petugas"
    icon="fa-solid fa-user-tie"
    rightTitle="Sistem Informasi Petugas"
    rightSubtitle="Kelola data petugas secara modern, cepat, dan aman.">

    <form action="/petugas/petugasstore" method="post">
        {{ csrf_field() }}

        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="namapetugas" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nomor HP Petugas</label>
            <input type="text" name="hppetugas" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data
        </button>
    </form>

</x-form-split>

@endsection