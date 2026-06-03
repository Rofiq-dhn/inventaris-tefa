<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Export Peminjaman ke PDF
     */
    public function exportPeminjaman(Request $request)
    {
        // Ambil parameter filter status
        $status = $request->get('status', 'semua');
        
        // Query data peminjaman
        $query = Peminjaman::with(['peminjam', 'barang']);
        
        if ($status == 'dipinjam') {
            $query->where('status_peminjaman', 'Dipinjam');
            $title = 'Laporan Peminjaman - Sedang Dipinjam';
        } elseif ($status == 'dikembalikan') {
            $query->where('status_peminjaman', 'Dikembalikan');
            $title = 'Laporan Peminjaman - Sudah Dikembalikan';
        } else {
            $title = 'Laporan Semua Peminjaman';
        }
        
        $peminjaman = $query->latest()->get();
        
        // Hitung total
        $totalPinjam = $peminjaman->sum('jumlah_pinjam');
        $totalDipinjam = $peminjaman->where('status_peminjaman', 'Dipinjam')->count();
        $totalDikembalikan = $peminjaman->where('status_peminjaman', 'Dikembalikan')->count();
        
        // Data untuk PDF
        $data = [
            'title' => $title,
            'peminjaman' => $peminjaman,
            'totalPinjam' => $totalPinjam,
            'totalDipinjam' => $totalDipinjam,
            'totalDikembalikan' => $totalDikembalikan,
            'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
            'status_filter' => $status
        ];
        
        // Generate PDF
        $pdf = Pdf::loadView('peminjaman.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        // Download file
        return $pdf->download('laporan_peminjaman_' . date('Ymd_His') . '.pdf');
    }
}