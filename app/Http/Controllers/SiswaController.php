<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SiswaController extends Controller
{
    public function index(){
        // mengambil data dari table tbl_siswa dan simpan ke variable $siswa
        $siswa=DB::table('tbl_siswa')->get();
        // mengirim data siswa ke view index
        return view('siswa/index',['datasiswa'=>$siswa]);
    }

    // method untuk menampilkan view form tambah siswa
    public function tambah()
    {
        // memanggil view tambah
        return view('siswa/tambah');
    }

    // method untuk insert data ke table tbl_siswa
    public function store(Request $request)
    {
        // insert data ke table tbl_siswa
        DB::table('tbl_siswa')->insert([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp]
        );
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk edit data siswa
    public function edit($id)
    { 
        // mengambil data siswa berdasarkan id yang dipilih
        $siswa = DB::table('tbl_siswa')->where('id',$id)->get(); 
        
        // passing data siswa yang didapat ke view edit.blade.php 
        return view('siswa/edit',['datasiswa' => $siswa]);
    }

    // update data siswa
    public function update(Request $request)
    {
        // update data siswa
        DB::table('tbl_siswa')->where('id',$request->id)->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk hapus data siswa
    public function hapus($id)
    {
        // menghapus data siswa berdasarkan id yang dipilih
        DB::table('tbl_siswa')->where('id',$id)->delete();
        
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

}