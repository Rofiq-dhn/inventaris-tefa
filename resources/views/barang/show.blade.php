{{-- resources/views/barang/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Barang - ' . $barang->nama_barang)

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Detail Barang</h2>
        <div>
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('barang.index') }}" class="btn btn-primary">← Kembali</a>
        </div>
    </div>

    <div class="grid-2-col">
        <!-- Kolom Gambar -->
        <div style="text-align: center;">
            @if($barang->gambar)
            <img src="{{ asset('storage/barang/' . $barang->gambar) }}" style="width: 100%; max-width: 300px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            @else
            <div style="background: #ecf0f1; padding: 3rem; border-radius: 10px; text-align: center;">
                <span style="font-size: 3rem;"></span>
                <p style="margin-top: 0.5rem;">Tidak ada gambar</p>
            </div>
            @endif
        </div>

        <!-- Kolom Informasi -->
        <div>
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold; width: 130px;">Nama Barang</td>
                    <td style="padding: 0.5rem;">: <strong>{{ $barang->nama_barang }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Kategori</td>
                    <td style="padding: 0.5rem;">: {{ $barang->kategori_barang }}</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Stok</td>
                    <td style="padding: 0.5rem;">:
                        <span style="font-size: 1.5rem; font-weight: bold;">
                            {{ $barang->stok }}
                        </span> unit
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Kondisi</td>
                    <td style="padding: 0.5rem;">:
                        <span class="badge 
                            @if($barang->kondisi_barang == 'Baik') badge-success
                            @elseif($barang->kondisi_barang == 'Rusak Ringan') badge-warning
                            @else badge-danger @endif">
                            {{ $barang->kondisi_barang }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Total Dipinjam</td>
                    <td style="padding: 0.5rem;">: {{ $totalDipinjam }} kali</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Sedang Dipinjam</td>
                    <td style="padding: 0.5rem;">:
                        <span class="badge {{ $sedangDipinjam > 0 ? 'badge-warning' : 'badge-success' }}">
                            {{ $sedangDipinjam }} unit
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Dibuat pada</td>
                    <td style="padding: 0.5rem;">: {{ $barang->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; font-weight: bold;">Terakhir update</td>
                    <td style="padding: 0.5rem;">: {{ $barang->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card">
    <div class="card-header">
        <h2>Riwayat Peminjaman (5 Terakhir)</h2>
    </div>

    @if($riwayatPeminjaman->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Peminjam</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatPeminjaman as $pinjam)
                <tr>
                    <td>{{ date('d/m/Y', strtotime($pinjam->tanggal_pinjam)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($pinjam->tanggal_kembali)) }}</td>
                    <td>
                        {{ $pinjam->peminjam->nama_peminjam }}<br>
                        <small style="color: #6c757d;">{{ $pinjam->peminjam->kelas }} {{ $pinjam->peminjam->jurusan }}</small>
                    </td>
                    <td>{{ $pinjam->jumlah_pinjam }}</td>
                    <td>
                        <span class="badge {{ $pinjam->status_peminjaman == 'Dipinjam' ? 'badge-warning' : 'badge-success' }}">
                            {{ $pinjam->status_peminjaman }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="text-align: center; padding: 2rem; color: #6c757d;">Belum ada riwayat peminjaman</p>
    @endif
</div>
@endsection