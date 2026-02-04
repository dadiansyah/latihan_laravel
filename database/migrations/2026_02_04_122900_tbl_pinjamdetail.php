<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_pinjamdetail', function (Blueprint $table) {
            $table->increments('idpinjamdetail');
            
            // Menggunakan foreignId atau unsignedInteger agar sinkron dengan tabel induk
            $table->unsignedInteger('idpinjam'); 
            $table->unsignedInteger('idbuku');
            
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('idpinjam')->references('idpinjam')->on('tbl_pinjam')->onDelete('cascade');
            $table->foreign('idbuku')->references('idbuku')->on('tbl_buku')->onDelete('cascade');
        }); // <-- Tadi kurang penutup kurung dan titik koma di sini
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjamdetail');
    }
};