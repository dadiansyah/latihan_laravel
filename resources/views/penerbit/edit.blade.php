@extends('layouts.master')

@section('title', 'Edit Data Penerbit')

@section('content')

<x-form-card 
    title="Edit Data Penerbit"
    icon="fa-solid fa-pen-to-square"
    backUrl="/penerbit">

    @foreach($datapenerbit as $p)
    <form action="/penerbit/update" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" value="{{ $p->idpenerbit }}">

        <div class="form-group">
            <label>Nama Penerbit</label>
            <input type="text" name="namapenerbit" class="form-control" value="{{ $p->namapenerbit }}" required>
        </div>

        <div class="form-group">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control" value="{{ $p->kota }}" required>
        </div>

        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn" class="form-control" value="{{ $p->isbn }}" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk icon"></i> Simpan Perubahan
        </button>
    </form>
    @endforeach

</x-form-card>

@endsection