<!-- Menghubungkan dengan view template utama -->
@extends('utama')
<!-- isi bagian judul halaman -->
<!-- cara penulisan isi section yang pendek -->
@section('judul_halaman', 'Halaman Kontak')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <p>Ini Adalah Halaman Kontak</p>
    <table border="0">
        <tr>
            <td>Email</td>
            <td>:</td>
            <td>admin@agussuratna.net</td>
        </tr>
        <tr>
            <td>Hp</td>
            <td>:</td>
            <td>08098988888</td>
        </tr>
    </table>
@endsection