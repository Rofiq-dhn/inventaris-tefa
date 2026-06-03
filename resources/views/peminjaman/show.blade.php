{{-- resources/views/peminjaman/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Peminjaman #' . $peminjaman->id)

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Detail Peminjaman #{{ $peminjaman->id }}</h2>
        <div>
            @if($peminjaman->status_peminjaman == 'Dipinjam')
                <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Kembalikan barang ini?')"> Kembalikan</button>
                </form>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">← Kembali</a>
        </div>
    </div>
    
    @php
        $bannerClass = $peminjaman->status_peminjaman == 'Dipinjam' ? 'status-banner-dipinjam' : 'status-banner-dikembalikan';
    @endphp
    
    <div class="status-banner {{ $bannerClass }}">
        <h3>
            Status: {{ $peminjaman->status_peminjaman }}
            @if($isTerlambat)
                <span class="text-danger">TERLAMBAT!</span>
            @endif
        </h3>
    </div>
    
    <div class="grid-2-col">
        <!-- Informasi Peminjam -->
        <div class="info-box">
            <h3>Informasi Peminjam</h3>
            <table class="info-table">
                <tr><td>Nama</td><td>: <strong>{{ $peminjaman->peminjam->nama_peminjam }}</strong></td></tr>
                <tr><td>Kelas</td><td>: {{ $peminjaman->peminjam->kelas }}</td></tr>
                <tr><td>Jurusan</td><td>: {{ $peminjaman->peminjam->jurusan }}</td></tr>
                <tr><td>No. HP</td><td>: {{ $peminjaman->peminjam->no_hp }}</td></tr>
            </table>
        </div>
        
        <!-- Informasi Barang -->
        <div class="info-box">
            <h3>Informasi Barang</h3>
            <table class="info-table">
                <tr><td>Nama Barang</td><td>: <strong>{{ $peminjaman->barang->nama_barang }}</strong></td></tr>
                <tr><td>Kategori</td><td>: {{ $peminjaman->barang->kategori_barang }}</td></tr>
                <tr><td>Jumlah Pinjam</td><td>: <strong>{{ $peminjaman->jumlah_pinjam }}</strong> unit</td></tr>
                <tr>
                    <td>Kondisi Barang</td>
                    <td>: 
                        <span class="badge 
                            @if($peminjaman->barang->kondisi_barang == 'Baik') badge-success
                            @elseif($peminjaman->barang->kondisi_barang == 'Rusak Ringan') badge-warning
                            @else badge-danger @endif">
                            {{ $peminjaman->barang->kondisi_barang }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <!-- Informasi Waktu Peminjaman -->
    <div class="info-box" style="margin-top: 1.5rem;">
        <h3>Waktu Peminjaman</h3>
        <div class="grid-3-col">
            <div>
                <p style="color: #6c757d;">Tanggal Pinjam</p>
                <p style="font-size: 1.2rem; font-weight: bold;">{{ date('d/m/Y', strtotime($peminjaman->tanggal_pinjam)) }}</p>
            </div>
            <div>
                <p style="color: #6c757d;">Tanggal Kembali</p>
                <p style="font-size: 1.2rem; font-weight: bold;">
                    {{ date('d/m/Y', strtotime($peminjaman->tanggal_kembali)) }}
                </p>
            </div>
            <div>
                <p style="color: #6c757d;">Durasi</p>
                <p style="font-size: 1.2rem; font-weight: bold;">{{ $selisihHari }} hari</p>
            </div>
        </div>
    </div>
    
    <!-- Informasi Tambahan -->
    <div class="info-box" style="margin-top: 1.5rem;">
        <h3>Informasi Lainnya</h3>
        <table class="info-table">
            <tr><td>ID Peminjaman</td><td>: #{{ $peminjaman->id }}</td></tr>
            <tr><td>Dibuat pada</td><td>: {{ $peminjaman->created_at->format('d/m/Y H:i:s') }}</td></tr>
            <tr><td>Terakhir update</td><td>: {{ $peminjaman->updated_at->format('d/m/Y H:i:s') }}</td></tr>
        </table>
    </div>
</div>
@endsection