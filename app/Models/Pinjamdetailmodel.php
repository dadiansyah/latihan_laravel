<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjamdetailmodel extends Model
{
    use HasFactory;

    protected $table = 'tbl_pinjamdetail';
    protected $primaryKey = 'idpinjamdetail';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'idpinjam',    // Foreign key ke tbl_pinjam
        'idbuku',      // Foreign key ke tbl_buku
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── RELASI KE PINJAM ───────────────────────────────────────
    public function pinjam()
    {
        return $this->belongsTo(Pinjammodel::class, 'idpinjam', 'idpinjam');
    }

    // ─── RELASI KE BUKU ─────────────────────────────────────────
    public function buku()
    {
        return $this->belongsTo(Bukumodel::class, 'idbuku', 'idbuku');
    }
}