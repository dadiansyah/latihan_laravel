@extends('layouts.master')

@section('title', 'Edit Data Petugas')

@section('content')

<x-form-card 
    title="Edit Data Petugas"
    icon="fa-solid fa-pen-to-square"
    backUrl="/petugas">

    @foreach($datapetugas as $p)
    <form action="/petugas/update" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" value="{{ $p->idpetugas }}">

        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control" value="{{ $p->nip }}" required>
        </div>

        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="namapetugas" class="form-control" value="{{ $p->namapetugas }}" required>
        </div>

        <div class="form-group">
            <label>Nomor HP Petugas</label>
            <textarea name="hppetugas" class="form-control" required>{{ $p->hppetugas }}</textarea>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk icon"></i> Simpan Perubahan
        </button>
    </form>
    @endforeach

</x-form-card>

@endsection