<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjammodel extends Model
{
    use HasFactory;

    protected $table = 'tbl_pinjam';
    protected $primaryKey = 'idpinjam';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id',           // Foreign key ke tbl_siswa
        'idpetugas',    // Foreign key ke tbl_petugas
        'waktu_pinjam',    // Tanggal pinjam (datetime)
    ];

    protected $casts = [
        'waktu_pinjam' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── RELASI KE SISWA ───────────────────────────────────────
    public function siswa()
    {
        return $this->belongsTo(Siswamodel::class, 'id', 'id');
    }

    // ─── RELASI KE PETUGAS ─────────────────────────────────────
    public function petugas()
    {
        return $this->belongsTo(Petugasmodel::class, 'idpetugas', 'idpetugas');
    }
}