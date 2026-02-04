<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tbl_pinjam', function (Blueprint $table) {
    $table->increments('idpinjam');
    
    // KOLOM INI HARUS ADA DULU SEBELUM FOREIGN KEY
    $table->unsignedInteger('id'); 
    $table->unsignedInteger('idpetugas');
    
    $table->dateTime('waktu_pinjam');
    $table->timestamps();

    // BARU BUAT RELASINYA
    $table->foreign('id')->references('id')->on('tbl_siswa')->onDelete('cascade');
    $table->foreign('idpetugas')->references('idpetugas')->on('tbl_petugas')->onDelete('cascade');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjam');
    }
};
