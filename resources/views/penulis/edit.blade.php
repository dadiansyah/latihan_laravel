@extends('layouts.master')

@section('title', 'Edit Data Penulis')

@section('content')

<x-form-card 
    title="Edit Data Penulis"
    icon="fa-solid fa-pen-to-square"
    backUrl="/penulis">

    @foreach($datapenulis as $p)
    <form action="/penulis/update" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" value="{{ $p->idpenulis }}">

        <div class="form-group">
            <label>Nama Penulis</label>
            <input type="text" name="namapenulis" class="form-control" value="{{ $p->namapenulis }}" required>
        </div>

        <div class="form-group">
            <label>Nomor HP Penulis</label>
            <textarea name="hppenulis" class="form-control" required>{{ $p->hppenulis }}</textarea>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk icon"></i> Simpan Perubahan
        </button>
    </form>
    @endforeach

</x-form-card>

@endsection