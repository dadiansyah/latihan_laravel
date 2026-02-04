<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Bukumodel;
use App\Models\Penerbitmodel;
use App\Models\Penulismodel;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // ─── TAMPIL SEMUA BUKU ────────────────────────────────────
    public function tampilbuku()
    {
        $buku = Bukumodel::with(['penerbit', 'penulis'])->get();
        return view('buku/tampilbuku', compact('buku'));
    }

    // ─── FORM TAMBAH BUKU ─────────────────────────────────────
    public function bukutambah()
    {
        $penerbit = Penerbitmodel::all();
        $penulis  = Penulismodel::all();
        return view('buku/tambah', compact('penerbit', 'penulis'));
    }

    // ─── SIMPAN BUKU BARU ─────────────────────────────────────
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'kodebuku'   => 'required|string|max:255|unique:tbl_buku,kodebuku',
            'judul'      => 'required|string|max:255',
            'stok'       => 'required|integer|min:0',
            'idpenerbit' => 'required',
            'idpenulis'  => 'required',
        ], [
            // Pesan error kustom (opsional)
            'kodebuku.unique' => 'Kode buku sudah terdaftar di sistem.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        // 2. Simpan ke Database menggunakan Model
        try {
            Bukumodel::create([
                'kodebuku'   => $request->kodebuku,
                'judul'      => $request->judul,
                'stok'       => $request->stok,
                'idpenerbit' => $request->idpenerbit,
                'idpenulis'  => $request->idpenulis,
            ]);

            // 3. Redirect ke halaman tampil buku dengan pesan sukses
            return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    // ─── FORM EDIT BUKU ───────────────────────────────────────
    public function edit($idbuku)
    {
        $buku     = Bukumodel::findOrFail($idbuku);
        $penerbit = Penerbitmodel::all();
        $penulis  = Penulismodel::all();
        return view('buku/edit', compact('buku', 'penerbit', 'penulis'));
    }

    // ─── UPDATE BUKU ──────────────────────────────────────────
    public function update(Request $request, $idbuku)
    {
        $buku = Bukumodel::findOrFail($idbuku);

        $request->validate([
            'kodebuku'   => 'required|string|max:255|unique:tbl_buku,kodebuku,' . $idbuku . ',idbuku',
            'judul'      => 'required|string|max:255',
            'stok'       => 'required|integer|min:0',
            'idpenerbit' => 'required|exists:tbl_penerbit,idpenerbit',
            'idpenulis'  => 'required|exists:tbl_penulis,idpenulis',
        ]);

        $buku->update([
            'kodebuku'   => $request->kodebuku,
            'judul'      => $request->judul,
            'stok'       => $request->stok,
            'idpenerbit' => $request->idpenerbit,
            'idpenulis'  => $request->idpenulis,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    // ─── HAPUS BUKU (Soft Delete) ─────────────────────────────
    public function destroy($idbuku)
    {
        $buku = Bukumodel::findOrFail($idbuku);
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}