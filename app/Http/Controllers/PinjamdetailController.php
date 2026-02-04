<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pinjamdetailmodel;
use App\Models\Pinjammodel;
use App\Models\Bukumodel;
use Illuminate\Http\Request;

class PinjamdetailController extends Controller
{
    // ─── TAMPIL SEMUA DETAIL PINJAMAN ────────────────────────────────────
    public function tampilpinjamdetail()
    {
        $pinjamdetail = Pinjamdetailmodel::with(['pinjam.siswa', 'pinjam.petugas', 'buku'])->get();
        return view('pinjamdetail/tampilpinjamdetail', compact('pinjamdetail'));
    }

    // ─── FORM TAMBAH DETAIL PINJAMAN ─────────────────────────────────────
    public function pinjamdetailtambah()
    {
        $pinjam = Pinjammodel::with(['siswa'])->get();
        $buku = Bukumodel::where('stok', '>', 0)->get(); // Hanya buku yang stoknya > 0
        return view('pinjamdetail/tambah', compact('pinjam', 'buku'));
    }

    // ─── SIMPAN DETAIL PINJAMAN BARU ─────────────────────────────────────
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'idpinjam' => 'required|exists:tbl_pinjam,idpinjam',
            'idbuku'   => 'required|exists:tbl_buku,idbuku',
        ], [
            'idpinjam.required' => 'Data peminjaman harus dipilih.',
            'idpinjam.exists' => 'Data peminjaman tidak ditemukan.',
            'idbuku.required' => 'Buku harus dipilih.',
            'idbuku.exists' => 'Buku tidak ditemukan.',
        ]);

        // 2. Cek apakah buku sudah dipinjam di transaksi yang sama
        $exists = Pinjamdetailmodel::where('idpinjam', $request->idpinjam)
                                   ->where('idbuku', $request->idbuku)
                                   ->exists();
        
        if ($exists) {
            return back()->withErrors(['error' => 'Buku ini sudah ada dalam daftar peminjaman!']);
        }

        // 3. Cek stok buku
        $buku = Bukumodel::findOrFail($request->idbuku);
        if ($buku->stok <= 0) {
            return back()->withErrors(['error' => 'Stok buku tidak tersedia!']);
        }

        // 4. Simpan detail pinjaman
        try {
            Pinjamdetailmodel::create([
                'idpinjam' => $request->idpinjam,
                'idbuku'   => $request->idbuku,
            ]);

            // 5. Kurangi stok buku
            $buku->decrement('stok');

            return redirect()->route('pinjamdetail.index')->with('success', 'Detail peminjaman berhasil ditambahkan!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    // ─── FORM EDIT DETAIL PINJAMAN ───────────────────────────────────────
    public function edit($idpinjamdetail)
    {
        $pinjamdetail = Pinjamdetailmodel::findOrFail($idpinjamdetail);
        $pinjam = Pinjammodel::with(['siswa'])->get();
        $buku = Bukumodel::all();
        return view('pinjamdetail/edit', compact('pinjamdetail', 'pinjam', 'buku'));
    }

    // ─── UPDATE DETAIL PINJAMAN ──────────────────────────────────────────
    public function update(Request $request, $idpinjamdetail)
    {
        $pinjamdetail = Pinjamdetailmodel::findOrFail($idpinjamdetail);

        $request->validate([
            'idpinjam' => 'required|exists:tbl_pinjam,idpinjam',
            'idbuku'   => 'required|exists:tbl_buku,idbuku',
        ]);

        // Jika buku diganti, kembalikan stok buku lama dan kurangi stok buku baru
        if ($pinjamdetail->idbuku != $request->idbuku) {
            // Kembalikan stok buku lama
            $bukuLama = Bukumodel::findOrFail($pinjamdetail->idbuku);
            $bukuLama->increment('stok');

            // Kurangi stok buku baru
            $bukuBaru = Bukumodel::findOrFail($request->idbuku);
            if ($bukuBaru->stok <= 0) {
                return back()->withErrors(['error' => 'Stok buku baru tidak tersedia!']);
            }
            $bukuBaru->decrement('stok');
        }

        $pinjamdetail->update([
            'idpinjam' => $request->idpinjam,
            'idbuku'   => $request->idbuku,
        ]);

        return redirect()->route('pinjamdetail.index')->with('success', 'Detail peminjaman berhasil diupdate!');
    }

    // ─── HAPUS DETAIL PINJAMAN ─────────────────────────────────────────
    public function destroy($idpinjamdetail)
    {
        $pinjamdetail = Pinjamdetailmodel::findOrFail($idpinjamdetail);
        
        // Kembalikan stok buku
        $buku = Bukumodel::findOrFail($pinjamdetail->idbuku);
        $buku->increment('stok');
        
        $pinjamdetail->delete();
        
        return redirect()->route('pinjamdetail.index')->with('success', 'Detail peminjaman berhasil dihapus!');
    }
}