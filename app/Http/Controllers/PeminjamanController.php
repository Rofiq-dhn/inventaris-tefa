<?php
// app/Http/Controllers/PeminjamanController.php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'barang'])->latest()->paginate(10);
        return view('peminjaman.index', compact('peminjaman'));
    }
    
    public function create()
    {
        $peminjam = Peminjam::all();
        $barang = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('peminjam', 'barang'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1'
        ]);
        
        $barang = Barang::findOrFail($request->barang_id);
        
        if ($request->jumlah_pinjam > $barang->stok) {
            return back()->with('error', 'Jumlah pinjam melebihi stok yang tersedia (Stok: ' . $barang->stok . ')');
        }
        
        DB::beginTransaction();
        try {
            $barang->kurangiStok($request->jumlah_pinjam);
            
            Peminjaman::create([
                'peminjam_id' => $request->peminjam_id,
                'barang_id' => $request->barang_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah_pinjam' => $request->jumlah_pinjam,
                'status_peminjaman' => 'Dipinjam'
            ]);
            
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    // SHOW - Menampilkan detail peminjaman
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['peminjam', 'barang']);
        
        // Hitung selisih hari
        $tanggalPinjam = new \DateTime($peminjaman->tanggal_pinjam);
        $tanggalKembali = new \DateTime($peminjaman->tanggal_kembali);
        $selisihHari = $tanggalPinjam->diff($tanggalKembali)->days;
        
        // Cek apakah terlambat (jika status masih Dipinjam dan melewati tanggal kembali)
        $isTerlambat = false;
        if ($peminjaman->status_peminjaman == 'Dipinjam' && $peminjaman->tanggal_kembali < now()) {
            $isTerlambat = true;
        }
        
        return view('peminjaman.show', compact('peminjaman', 'selisihHari', 'isTerlambat'));
    }
    
    public function edit(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman === 'Dikembalikan') {
            return redirect()->route('peminjaman.index')->with('error', 'Peminjaman yang sudah dikembalikan tidak dapat diedit');
        }
        
        $peminjam = Peminjam::all();
        $barang = Barang::where('stok', '>', 0)->orWhere('id', $peminjaman->barang_id)->get();
        
        return view('peminjaman.edit', compact('peminjaman', 'peminjam', 'barang'));
    }
    
    public function update(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman === 'Dikembalikan') {
            return back()->with('error', 'Peminjaman yang sudah dikembalikan tidak dapat diubah');
        }
        
        $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1'
        ]);
        
        $barangBaru = Barang::findOrFail($request->barang_id);
        $barangLama = $peminjaman->barang;
        
        DB::beginTransaction();
        try {
            if ($peminjaman->barang_id != $request->barang_id) {
                $barangLama->tambahStok($peminjaman->jumlah_pinjam);
                
                if ($request->jumlah_pinjam > $barangBaru->stok) {
                    throw new \Exception('Stok tidak mencukupi');
                }
                $barangBaru->kurangiStok($request->jumlah_pinjam);
            } else {
                $selisih = $request->jumlah_pinjam - $peminjaman->jumlah_pinjam;
                
                if ($selisih > 0) {
                    if ($selisih > $barangBaru->stok) {
                        throw new \Exception('Stok tidak mencukupi');
                    }
                    $barangBaru->kurangiStok($selisih);
                } elseif ($selisih < 0) {
                    $barangBaru->tambahStok(abs($selisih));
                }
            }
            
            $peminjaman->update([
                'peminjam_id' => $request->peminjam_id,
                'barang_id' => $request->barang_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah_pinjam' => $request->jumlah_pinjam,
            ]);
            
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    public function destroy(Peminjaman $peminjaman)
    {
        DB::beginTransaction();
        try {
            if ($peminjaman->status_peminjaman === 'Dipinjam') {
                $peminjaman->barang->tambahStok($peminjaman->jumlah_pinjam);
            }
            
            $peminjaman->delete();
            DB::commit();
            
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan');
        }
    }
    
    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman === 'Dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan');
        }
        
        DB::beginTransaction();
        try {
            $peminjaman->barang->tambahStok($peminjaman->jumlah_pinjam);
            
            $peminjaman->update([
                'status_peminjaman' => 'Dikembalikan'
            ]);
            
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan');
        }
    }
}