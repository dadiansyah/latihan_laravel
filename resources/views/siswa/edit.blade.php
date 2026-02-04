@extends('layouts.master')

@section('title', 'Edit Data Siswa')

@section('content')

<x-form-card 
    title="Edit Data Siswa"
    icon="fa-solid fa-pen-to-square"
    backUrl="/siswa">

    @foreach($datasiswa as $s)
    <form action="/siswa/update" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" value="{{ $s->id }}">

        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" value="{{ $s->nis }}" required>
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $s->nama }}" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" value="{{ $s->kelas }}" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required>{{ $s->alamat }}</textarea>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="number" name="hp" value="{{ $s->hp }}" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk icon"></i> Simpan Perubahan
        </button>
    </form>
    @endforeach

</x-form-card>

@endsection