<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalPeminjam = Peminjam::count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('status_peminjaman', 'Dipinjam')->count();
        
        $peminjamanTerbaru = Peminjaman::with(['peminjam', 'barang'])
            ->latest()
            ->limit(5)
            ->get();
        
        return view('dashboard.index', compact(
            'totalBarang',
            'totalPeminjam', 
            'totalPeminjaman',
            'sedangDipinjam',
            'peminjamanTerbaru'
        ));
    }
}