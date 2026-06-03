{{-- resources/views/barang/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>📦 Data Barang</h2>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barang as $index => $item)
                <tr>
                    <td>{{ ($barang->currentPage() - 1) * $barang->perPage() + $index + 1 }}</td>
                    <td>
                        @if($item->gambar && file_exists(storage_path('app/public/barang/' . $item->gambar)))
                            <img src="{{ asset('storage/barang/' . $item->gambar) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        @else
                            <span style="color: #999;">No Image</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_barang }}</strong></td>
                    <td>{{ $item->kategori_barang }}</td>
                    <td>
                        <span style="font-weight: bold;">
                            {{ $item->stok }}
                        </span>
                    </td>
                    <td>
                        <span class="badge 
                            @if($item->kondisi_barang == 'Baik') badge-success
                            @elseif($item->kondisi_barang == 'Rusak Ringan') badge-warning
                            @else badge-danger @endif">
                            {{ $item->kondisi_barang }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('barang.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('barang.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('barang.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus barang ini?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $barang->links() }}
    </div>
</div>
@endsection