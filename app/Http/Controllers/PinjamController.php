<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pinjammodel;
use App\Models\Siswamodel;
use App\Models\Petugasmodel;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    // ─── TAMPIL SEMUA PINJAMAN ────────────────────────────────────
    public function tampilpinjam()
    {
        $pinjam = Pinjammodel::with(['siswa', 'petugas'])->get();
        return view('pinjam/tampilpinjam', compact('pinjam'));
    }

    // ─── FORM TAMBAH PINJAMAN ─────────────────────────────────────
    public function pinjamtambah()
    {
        $siswa = Siswamodel::all();
        $petugas = Petugasmodel::all();
        return view('pinjam/tambah', compact('siswa', 'petugas'));
    }

    // ─── SIMPAN PINJAMAN BARU ─────────────────────────────────────
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id'           => 'required|exists:tbl_siswa,id',
            'idpetugas'    => 'required|exists:tbl_petugas,idpetugas',
            'waktu_pinjam'    => 'required|date',
        ], [
            // Pesan error kustom (opsional)
            'id.required' => 'Siswa harus dipilih.',
            'id.exists' => 'Siswa tidak ditemukan di sistem.',
            'idpetugas.required' => 'Petugas harus dipilih.',
            'idpetugas.exists' => 'Petugas tidak ditemukan di sistem.',
            'waktu_pinjam.required' => 'Tanggal pinjam harus diisi.',
            'waktu_pinjam.date' => 'Format tanggal pinjam tidak valid.',
        ]);

        // 2. Simpan ke Database menggunakan Model
        try {
            Pinjammodel::create([
                'id'        => $request->id,
                'idpetugas' => $request->idpetugas,
                'waktu_pinjam' => $request->waktu_pinjam,
            ]);

            // 3. Redirect ke halaman tampil pinjam dengan pesan sukses
            return redirect()->route('pinjam.index')->with('success', 'Data peminjaman berhasil ditambahkan!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    // ─── FORM EDIT PINJAMAN ───────────────────────────────────────
    public function edit($idpinjam)
    {
        $pinjam  = Pinjammodel::findOrFail($idpinjam);
        $siswa   = Siswamodel::all();
        $petugas = Petugasmodel::all();
        return view('pinjam/edit', compact('pinjam', 'siswa', 'petugas'));
    }

    // ─── UPDATE PINJAMAN ──────────────────────────────────────────
    public function update(Request $request, $idpinjam)
    {
        $pinjam = Pinjammodel::findOrFail($idpinjam);

        $request->validate([
            'id'           => 'required|exists:tbl_siswa,id',
            'idpetugas'    => 'required|exists:tbl_petugas,idpetugas',
            'waktu_pinjam'    => 'required|date',
        ]);

        $pinjam->update([
            'id'        => $request->id,
            'idpetugas' => $request->idpetugas,
            'waktu_pinjam' => $request->waktu_pinjam,
        ]);

        return redirect()->route('pinjam.index')->with('success', 'Data peminjaman berhasil diupdate!');
    }

    // ─── HAPUS PINJAMAN ─────────────────────────────────────────
    public function destroy($idpinjam)
    {
        $pinjam = Pinjammodel::findOrFail($idpinjam);
        $pinjam->delete();
        return redirect()->route('pinjam.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}