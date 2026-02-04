@extends('layouts.master')

@section('title', 'Tambah Data Penerbit')

@section('content')

<x-form-split 
    formTitle="Tambah Data Penerbit"
    backUrl="/penerbit"
    icon="fa-solid fa-building"
    rightTitle="Sistem Informasi Penerbit"
    rightSubtitle="Kelola data penerbit secara modern, cepat, dan aman.">

    <form action="/penerbit/penerbitstore" method="post">
        {{ csrf_field() }}

        <div class="form-group">
            <label>Nama Penerbit</label>
            <input type="text" name="namapenerbit" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control" required>
        </div>

        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data
        </button>
    </form>

</x-form-split>

@endsection