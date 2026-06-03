{{-- resources/views/barang/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Edit Barang</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-primary">← Kembali</a>
    </div>

    @if($errors->any())
    <div style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 1rem; margin: 1rem; border-radius: 5px;">
        <strong>Terjadi kesalahan:</strong>
        <ul style="margin: 0.5rem 0 0 1rem;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Barang *</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>

        <div class="form-group">
            <label>Kategori Barang *</label>
            <input type="text" name="kategori_barang" value="{{ old('kategori_barang', $barang->kategori_barang) }}" required>
        </div>

        <div class="form-group">
            <label>Stok *</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" required>
        </div>

        <div class="form-group">
            <label>Kondisi Barang *</label>
            <select name="kondisi_barang" required>
                <option value="Baik" {{ $barang->kondisi_barang == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ $barang->kondisi_barang == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ $barang->kondisi_barang == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>

        @if($barang->gambar)
        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <div>
                <img src="{{ asset('storage/barang/' . $barang->gambar) }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
            </div>
        </div>
        @endif

        <div class="form-group">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/jpg">
            <small style="color: #6c757d;">Format: JPG, JPEG, PNG (Max 2MB)</small>
        </div>

        <div class="form-buttons">
            <a href="{{ route('barang.index') }}" class="btn" style="background: #6c757d; color: white;">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection