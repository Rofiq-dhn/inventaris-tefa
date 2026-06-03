{{-- resources/views/peminjaman/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Edit Peminjaman</h2>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">← Kembali</a>
    </div>
    
    <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Peminjam *</label>
            <select name="peminjam_id" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach($peminjam as $p)
                    <option value="{{ $p->id }}" {{ old('peminjam_id', $peminjaman->peminjam_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_peminjam }} - {{ $p->kelas }} {{ $p->jurusan }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Barang *</label>
            <select name="barang_id" id="barang_id" required>
                @foreach($barang as $b)
                    <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" 
                        {{ old('barang_id', $peminjaman->barang_id) == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah Pinjam *</label>
            <input type="number" name="jumlah_pinjam" id="jumlah_pinjam" value="{{ old('jumlah_pinjam', $peminjaman->jumlah_pinjam) }}" min="1" required>
            <small id="stokInfo" style="color: #6c757d;"></small>
        </div>
        
        <div class="form-group">
            <label>Tanggal Pinjam *</label>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required>
        </div>
        
        <div class="form-group">
            <label>Tanggal Kembali *</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" required>
        </div>
        
        <div style="display: flex; justify-content: flex-end; gap: 1rem;">
            <a href="{{ route('peminjaman.index') }}" class="btn" style="background: #6c757d; color: white;">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>

<script>
    const barangSelect = document.getElementById('barang_id');
    const jumlahInput = document.getElementById('jumlah_pinjam');
    const stokInfo = document.getElementById('stokInfo');
    
    const jumlahPinjamSaatIni = parseInt("{{ $peminjaman->jumlah_pinjam }}");
    
    function updateStokInfo() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        const stok = selectedOption.dataset.stok;
        if(stok) {
            stokInfo.innerHTML = `Stok tersedia: ${stok} unit (termasuk barang yang sedang dipinjam ini)`;
            jumlahInput.max = parseInt(stok) + jumlahPinjamSaatIni;
        }
    }
    
    barangSelect.addEventListener('change', updateStokInfo);
    updateStokInfo();
</script>
@endsection