<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function petugastampil(){
        $petugas = DB::table('tbl_petugas')->get();
        return view('petugas/petugastampil',['datapetugas'=>$petugas]);
    }

    public function petugastambah(){
    return view('petugas/tambah');
    }

    public function petugasstore(Request $request){
        DB::table('tbl_petugas')->insert([
            'nip' => $request->nip,
            'namapetugas' => $request->namapetugas,
            'hppetugas' => $request->hppetugas
        ]);

        return redirect('/petugas');
    }

    public function petugasedit($idpetugas){
    $petugas = DB::table('tbl_petugas')
                    ->where('idpetugas',$idpetugas)
                    ->get();

    return view('petugas/edit',['datapetugas'=>$petugas]);
    }

    public function update(Request $request){
        DB::table('tbl_petugas')
            ->where('idpetugas',$request->id)
            ->update([
                'nip' => $request->nip,
                'namapetugas' => $request->namapetugas,
                'hppetugas' => $request->hppetugas
            ]);

        return redirect('/petugas');
    }

    public function petugashapus($id){
        DB::table('tbl_petugas')
            ->where('idpetugas',$id)
            ->delete();

        return redirect('/petugas');
    }
}
