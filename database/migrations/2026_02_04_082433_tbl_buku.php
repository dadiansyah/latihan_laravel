<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     Schema::create('tbl_buku', function (Blueprint $table) {
        $table->engine = 'InnoDB';

        $table->increments('idbuku');
        $table->string('kodebuku');
        $table->string('judul');
        $table->integer('stok');

        // Gunakan unsignedBigInteger jika tabel induk pakai $table->id()
        // Atau tetap unsignedInteger jika tabel induk pakai $table->increments()
        $table->unsignedInteger('idpenerbit');
        $table->unsignedInteger('idpenulis');

        // Relasi
        $table->foreign('idpenerbit')->references('idpenerbit')->on('tbl_penerbit')->onDelete('cascade');
        $table->foreign('idpenulis')->references('idpenulis')->on('tbl_penulis')->onDelete('cascade');

        $table->timestamps();
        $table->softDeletes();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_buku');
    }
};
