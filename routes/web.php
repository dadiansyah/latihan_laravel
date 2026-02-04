<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PinjamdetailController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello wo';
});

Route::get('/siswa/rpl/dadi', function () {
    return '<h2 style="text-align: center"><u>Welcome Dadi Goodman</u></h2>';
});


Route::get('/guru/{nama}', [GuruController::class, 'gurutampil']);
Route::get('/formulir',[GuruController::class,'formulir']);
Route::post('/formulir/proses',[GuruController::class,'proses']);
Route::get('/blog', [BlogController::class,'home']);
Route::get('/blog/tentang', [BlogController::class,'tentang']); 
Route::get('/blog/kontak', [BlogController::class,'kontak']);

//Awal Siswa
Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/tambah',[SiswaController::class,'tambah']);
Route::post('/siswa/store',[SiswaController::class,'store']);
Route::get('/siswa/edit/{id}',[SiswaController::class,'edit']);
Route::post('/siswa/update',[SiswaController::class,'update']);
Route::get('/siswa/hapus/{id}',[SiswaController::class,'hapus']);
//Akhir Siswa

//Awal Penerbit
Route::get('/penerbit',[PenerbitController::class,'penerbittampil']);
Route::get('/penerbit/penerbittambah',[PenerbitController::class,'penerbittambah']);
Route::post('/penerbit/penerbitstore',[PenerbitController::class,'penerbitstore']);
Route::get('/penerbit/penerbitedit/{id}',[PenerbitController::class,'penerbitedit']);
Route::post('/penerbit/update',[PenerbitController::class,'penerbitupdate']);
Route::get('/penerbit/penerbithapus/{id}',[PenerbitController::class,'penerbithapus']);
//Akhir Penerbit

//Awal Petugas
Route::get('/petugas',[PetugasController::class,'petugastampil']);
Route::get('/petugas/petugastambah',[PetugasController::class,'petugastambah']);
Route::post('/petugas/petugasstore',[PetugasController::class,'petugasstore']);
Route::get('/petugas/petugasedit/{id}',[PetugasController::class,'petugasedit']);
Route::post('/petugas/update',[PetugasController::class,'update']);
Route::get('/petugas/petugashapus/{id}',[PetugasController::class,'petugashapus']);
//Akhir Petugas

//Awal Penulis
Route::get('/penulis',[PenulisController::class,'penulistampil']);
Route::get('/penulis/penulistambah',[PenulisController::class,'penulistambah']);
Route::post('/penulis/penulisstore',[PenulisController::class,'penulisstore']);
Route::get('/penulis/penulisedit/{id}',[PenulisController::class,'penulisedit']);
Route::post('/penulis/update',[PenulisController::class,'penulisupdate']);
Route::get('/penulis/penulishapus/{id}',[PenulisController::class,'penulishapus']);
//Akhir Penulis

//Awal Buku
Route::get('/buku', [BukuController::class, 'tampilbuku'])->name('buku.index');
Route::get('/buku/tambah', [BukuController::class, 'bukutambah'])->name('buku.tambah');
Route::post('/buku/bukustore', [BukuController::class, 'store'])->name('buku.store');
Route::get('/buku/bukuedit/{id}', [BukuController::class, 'edit'])->name('buku.edit');
Route::post('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/bukuhapus/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
//Akhir Buku

//Awal Pinjam
Route::get('/pinjam', [PinjamController::class, 'tampilpinjam'])->name('pinjam.index');
Route::get('/pinjam/tambah', [PinjamController::class, 'pinjamtambah'])->name('pinjam.tambah');
Route::post('/pinjam/pinjamstore', [PinjamController::class, 'store'])->name('pinjam.store');
Route::get('/pinjam/pinjamedit/{id}', [PinjamController::class, 'edit'])->name('pinjam.edit');
Route::post('/pinjam/update/{id}', [PinjamController::class, 'update'])->name('pinjam.update');
Route::delete('/pinjam/pinjamhapus/{id}', [PinjamController::class, 'destroy'])->name('pinjam.destroy');
//Akhir Pinjam

//Awal Pinjam Detail
Route::get('/pinjamdetail', [PinjamdetailController::class, 'tampilpinjamdetail'])->name('pinjamdetail.index');
Route::get('/pinjamdetail/tambah', [PinjamdetailController::class, 'pinjamdetailtambah'])->name('pinjamdetail.tambah');
Route::post('/pinjamdetail/pinjamdetailstore', [PinjamdetailController::class, 'store'])->name('pinjamdetail.store');
Route::get('/pinjamdetail/pinjamdetailedit/{id}', [PinjamdetailController::class, 'edit'])->name('pinjamdetail.edit');
Route::post('/pinjamdetail/update/{id}', [PinjamdetailController::class, 'update'])->name('pinjamdetail.update');
Route::delete('/pinjamdetail/pinjamdetailhapus/{id}', [PinjamdetailController::class, 'destroy'])->name('pinjamdetail.destroy');
//Akhir Pinjam Detail