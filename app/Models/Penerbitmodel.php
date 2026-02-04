<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penerbitmodel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_penerbit';
    protected $primaryKey = 'idpenerbit';

    protected $fillable = [
        'namapenerbit',
        'kota',
        'isbn',
    ];

    public function buku()
    {
        return $this->hasMany(Bukumodel::class, 'idpenerbit', 'idpenerbit');
    }
}