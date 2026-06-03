{{-- resources/views/barang/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Tambah Barang Baru</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-primary">← Kembali</a>
    </div>
    
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label>Nama Barang *</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required>
        </div>
        
        <div class="form-group">
            <label>Kategori Barang *</label>
            <input type="text" name="kategori_barang" value="{{ old('kategori_barang') }}" required>
        </div>
        
        <div class="form-group">
            <label>Stok *</label>
            <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required>
        </div>
        
        <div class="form-group">
            <label>Kondisi Barang *</label>
            <select name="kondisi_barang" required>
                <option value="">Pilih Kondisi</option>
                <option value="Baik" {{ old('kondisi_barang') == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ old('kondisi_barang') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ old('kondisi_barang') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Gambar (Opsional)</label>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/jpg">
            <small style="color: #6c757d;">Format: JPG, JPEG, PNG (Max 2MB)</small>
        </div>
        
        <div class="form-buttons">
            <a href="{{ route('barang.index') }}" class="btn" style="background: #6c757d; color: white;">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection