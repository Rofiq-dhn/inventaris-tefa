<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = ['nama_barang', 'kategori_barang', 'stok', 'gambar', 'kondisi_barang'];
    
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
    
    // Update stok saat dipinjam
    public function kurangiStok($jumlah)
    {
        $this->stok -= $jumlah;
        $this->save();
    }
    
    // Update stok saat dikembalikan
    public function tambahStok($jumlah)
    {
        $this->stok += $jumlah;
        $this->save();
    }
}