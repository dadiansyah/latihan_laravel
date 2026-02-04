<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerbitController extends Controller
{
    public function penerbittampil(){
        $penerbit = DB::table('tbl_penerbit')->get();
        return view('penerbit/penerbittampil',['datapenerbit'=>$penerbit]);
    }

    public function penerbittambah(){
    return view('penerbit/tambah');
    }

    public function penerbitstore(Request $request){
        DB::table('tbl_penerbit')->insert([
            'namapenerbit' => $request->namapenerbit,
            'kota' => $request->kota,
            'isbn' => $request->isbn
        ]);

        return redirect('/penerbit');
    }

    public function penerbitedit($idpenerbit){
    $penerbit = DB::table('tbl_penerbit')
                    ->where('idpenerbit',$idpenerbit)
                    ->get();

    return view('penerbit/edit',['datapenerbit'=>$penerbit]);
    }

    public function penerbitupdate(Request $request){
        DB::table('tbl_penerbit')
            ->where('idpenerbit',$request->id)
            ->update([
                'namapenerbit' => $request->namapenerbit,
                'kota' => $request->kota,
                'isbn' => $request->isbn
            ]);

        return redirect('/penerbit');
    }

    public function penerbithapus($id){
        DB::table('tbl_penerbit')
            ->where('idpenerbit',$id)
            ->delete();

        return redirect('/penerbit');
    }
}
