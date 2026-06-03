<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::latest()->paginate(10);
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'     => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok'            => 'required|integer|min:0',
            'kondisi_barang'  => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'gambar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Buat folder otomatis kalau belum ada
            if (!Storage::disk('public')->exists('barang')) {
                Storage::disk('public')->makeDirectory('barang');
            }

            $file     = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public'); // ← disk 'public'
            $data['gambar'] = $filename;
        }

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        $totalDipinjam    = $barang->peminjaman()->count();
        $sedangDipinjam   = $barang->peminjaman()->where('status_peminjaman', 'Dipinjam')->count();
        $riwayatPeminjaman = $barang->peminjaman()->with('peminjam')->latest()->limit(5)->get();

        return view('barang.show', compact('barang', 'totalDipinjam', 'sedangDipinjam', 'riwayatPeminjaman'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang'     => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok'            => 'required|integer|min:0',
            'kondisi_barang'  => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'gambar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama kalau ada
            if ($barang->gambar) {
                Storage::disk('public')->delete('barang/' . $barang->gambar);
            }

            // Buat folder otomatis kalau belum ada
            if (!Storage::disk('public')->exists('barang')) {
                Storage::disk('public')->makeDirectory('barang');
            }

            $file     = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public'); // ← disk 'public'
            $data['gambar'] = $filename;
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete('barang/' . $barang->gambar);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}