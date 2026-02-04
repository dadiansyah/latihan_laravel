<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penulismodel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_penulis';
    protected $primaryKey = 'idpenulis';

    protected $fillable = [
        'namapenulis',
        'hppenulis',
    ];

    public function buku()
    {
        return $this->hasMany(Bukumodel::class, 'idpenulis', 'idpenulis');
    }
}