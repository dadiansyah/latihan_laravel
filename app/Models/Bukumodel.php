<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bukumodel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_buku';
    protected $primaryKey = 'idbuku';

    protected $fillable = [
        'kodebuku',
        'judul',
        'stok',
        'idpenerbit',
        'idpenulis',
    ];

    // Relasi ke tabel penerbit
    public function penerbit()
    {
        return $this->belongsTo(Penerbitmodel::class, 'idpenerbit', 'idpenerbit');
    }

    // Relasi ke tabel penulis
    public function penulis()
    {
        return $this->belongsTo(Penulismodel::class, 'idpenulis', 'idpenulis');
    }
}