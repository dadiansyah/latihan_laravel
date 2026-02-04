@extends('layouts.master')

@section('title', 'Tambah Data Penulis')

@section('content')

<x-form-split 
    formTitle="Tambah Data Penulis"
    backUrl="/penulis"
    icon="fa-solid fa-pen-nib"
    rightTitle="Sistem Informasi Penulis"
    rightSubtitle="Kelola data penulis secara modern, cepat, dan aman.">

    <form action="/penulis/penulisstore" method="post">
        {{ csrf_field() }}

        <div class="form-group">
            <label>Nama Penulis</label>
            <input type="text" name="namapenulis" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nomor HP Penulis</label>
            <input type="text" name="hppenulis" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data
        </button>
    </form>

</x-form-split>

@endsection