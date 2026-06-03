<?php
namespace Database\Seeders;

use App\Models\Peminjam;
use Illuminate\Database\Seeder;

class PeminjamSeeder extends Seeder
{
    public function run(): void
    {
        $peminjamData = [
            ['nama_peminjam' => 'Ahmad Fauzan', 'kelas' => 'XI', 'jurusan' => 'PPLG 1', 'no_hp' => '081234567890'],
            ['nama_peminjam' => 'Rizky Pratama', 'kelas' => 'XI', 'jurusan' => 'PPLG 2', 'no_hp' => '081234567891'],
            ['nama_peminjam' => 'Dinda Putri', 'kelas' => 'XI', 'jurusan' => 'PPLG 1', 'no_hp' => '081234567892'],
        ];
        
        foreach ($peminjamData as $data) {
            Peminjam::create($data);
        }
    }
}