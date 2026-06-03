{{-- resources/views/peminjaman/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="card">
   <div class="card-header">
    <h2>📋 Data Peminjaman</h2>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
        <a href="{{ route('laporan.peminjaman.excel', ['status' => 'semua']) }}" class="btn btn-success">📊 Export Excel</a>
        <!-- Dropdown Export PDF -->
        <div style="position: relative; display: inline-block;">
            <button class="btn btn-info" style="background-color: #dc3545;" onclick="toggleDropdown()">
                📄 Export PDF ▼
            </button>
            <div id="dropdownExport" style="display: none; position: absolute; right: 0; background: white; min-width: 180px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 5px; z-index: 1;">
                <a href="{{ route('laporan.peminjaman.pdf', ['status' => 'semua']) }}" style="display: block; padding: 10px; text-decoration: none; color: #333; border-bottom: 1px solid #eee;">📄 Semua Peminjaman</a>
                <a href="{{ route('laporan.peminjaman.pdf', ['status' => 'dipinjam']) }}" style="display: block; padding: 10px; text-decoration: none; color: #333; border-bottom: 1px solid #eee;">🟡 Sedang Dipinjam</a>
                <a href="{{ route('laporan.peminjaman.pdf', ['status' => 'dikembalikan']) }}" style="display: block; padding: 10px; text-decoration: none; color: #333;">✅ Sudah Dikembalikan</a>
            </div>
        </div>
    </div>
    
</div>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById('dropdownExport');
        if (dropdown.style.display === 'none') {
            dropdown.style.display = 'block';
        } else {
            dropdown.style.display = 'none';
        }
    }
    
    // Tutup dropdown jika klik di luar
    window.onclick = function(event) {
        if (!event.target.matches('.btn-info')) {
            var dropdown = document.getElementById('dropdownExport');
            if (dropdown && dropdown.style.display === 'block') {
                dropdown.style.display = 'none';
            }
        }
    }
</script>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>
                        <strong>{{ $item->peminjam->nama_peminjam }}</strong><br>
                        <small>{{ $item->peminjam->kelas }} {{ $item->peminjam->jurusan }}</small>
                    </td>
                    <td>{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->jumlah_pinjam }}</td>
                    <td>{{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($item->tanggal_kembali)) }}</td>
                    <td>
                        <span class="badge {{ $item->status_peminjaman == 'Dipinjam' ? 'badge-warning' : 'badge-success' }}">
                            {{ $item->status_peminjaman }}
                        </span>
                    </td>
                    {{-- Tambahkan di bagian Aksi --}}
                    <td class="px-6 py-4">
                        <div class="action-buttons">
                            <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                            @if($item->status_peminjaman == 'Dipinjam')
                            <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Kembalikan barang ini?')">Kembalikan</button>
                            </form>
                            @endif
                            <form action="{{ route('peminjaman.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection