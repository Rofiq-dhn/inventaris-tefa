{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Dashboard Inventaris</h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        <div style="background: linear-gradient(135deg, #3498db, #2980b9); color: white; padding: 1.5rem; border-radius: 10px;">
            <h3 style="font-size: 2rem;">{{ $totalBarang }}</h3>
            <p>Total Barang</p>
        </div>
        <div style="background: linear-gradient(135deg, #27ae60, #229954); color: white; padding: 1.5rem; border-radius: 10px;">
            <h3 style="font-size: 2rem;">{{ $totalPeminjam }}</h3>
            <p>Total Peminjam</p>
        </div>
        <div style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white; padding: 1.5rem; border-radius: 10px;">
            <h3 style="font-size: 2rem;">{{ $totalPeminjaman }}</h3>
            <p>Total Peminjaman</p>
        </div>
        <div style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; padding: 1.5rem; border-radius: 10px;">
            <h3 style="font-size: 2rem;">{{ $sedangDipinjam }}</h3>
            <p>Sedang Dipinjam</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Peminjaman Terbaru</h2>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru as $p)
                <tr>
                    <td>{{ $p->peminjam->nama_peminjam }}</td>
                    <td>{{ $p->barang->nama_barang }}</td>
                    <td>{{ $p->jumlah_pinjam }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $p->status_peminjaman == 'Dipinjam' ? 'badge-warning' : 'badge-success' }}">
                            {{ $p->status_peminjaman }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection