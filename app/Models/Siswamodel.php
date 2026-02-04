<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswamodel extends Model
{
    protected $table = 'tbl_siswa';
    protected $primarykey = "id";
    protected $fillable = [
                        'id',
                        'nis',
                        'nama',
                        'kelas',
                        'alamat',
                        'hp'
                        ];
}
