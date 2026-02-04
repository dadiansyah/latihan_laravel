<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
     public function penulistampil(){
        $penulis = DB::table('tbl_penulis')->get();
        return view('penulis/penulistampil',['datapenulis'=>$penulis]);
    }

    public function penulistambah(){
    return view('penulis/tambah');
    }

    public function penulisstore(Request $request){
        DB::table('tbl_penulis')->insert([
            'namapenulis' => $request->namapenulis,
            'hppenulis' => $request->hppenulis
        ]);

        return redirect('/penulis');
    }

    public function penulisedit($idpenulis){
    $penulis = DB::table('tbl_penulis')
                    ->where('idpenulis',$idpenulis)
                    ->get();

    return view('penulis/edit',['datapenulis'=>$penulis]);
    }

    public function penulisupdate(Request $request){
        DB::table('tbl_penulis')
            ->where('idpenulis',$request->id)
            ->update([
                'namapenulis' => $request->namapenulis,
                'hppenulis' => $request->hppenulis
            ]);

        return redirect('/penulis');
    }

    public function penulishapus($id){
        DB::table('tbl_penulis')
            ->where('idpenulis',$id)
            ->delete();

        return redirect('/penulis');
    }
}
