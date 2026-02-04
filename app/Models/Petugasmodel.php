<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class petugasmodel extends Model
{
    protected $table = 'tbl_petugas';
    protected $primarykey = "idpetugas";
    protected $fillable = [
                        'idpetugas',
                        'nip',
                        'namapetugas',
                        'hppetugas'
                        ];

}
