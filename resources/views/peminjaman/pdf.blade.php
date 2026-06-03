{{-- resources/views/peminjaman/pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 11px;
            color: #666;
        }
        
        .info {
            margin-bottom: 15px;
            font-size: 11px;
        }
        
        .info table {
            width: 100%;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .summary {
            margin-top: 15px;
            padding: 10px;
            background-color: #f0f2f5;
            border-radius: 5px;
            font-size: 11px;
        }
        
        .summary h3 {
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
        }
        
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 {{ $title }}</h1>
        <p>Inventaris TEFA - Laporan Data Peminjaman</p>
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>
    
    <div class="info">
        <table style="border: none; width: auto;">
            <tr>
                <td style="border: none; padding: 2px;"><strong>Total Data:</strong></td>
                <td style="border: none; padding: 2px;">{{ $peminjaman->count() }} peminjaman</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px;"><strong>Sedang Dipinjam:</strong></td>
                <td style="border: none; padding: 2px;">{{ $totalDipinjam }} peminjaman</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px;"><strong>Selesai:</strong></td>
                <td style="border: none; padding: 2px;">{{ $totalDikembalikan }} peminjaman</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px;"><strong>Total Barang Dipinjam:</strong></td>
                <td style="border: none; padding: 2px;">{{ $totalPinjam }} unit</td>
            </tr>
        </table>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Kelas</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->peminjam->nama_peminjam }}</td>
                <td>{{ $p->peminjam->kelas }} {{ $p->peminjam->jurusan }}</td>
                <td>{{ $p->barang->nama_barang }}</td>
                <td style="text-align: center;">{{ $p->jumlah_pinjam }}</td>
                <td>{{ date('d/m/Y', strtotime($p->tanggal_pinjam)) }}</td>
                <td>{{ date('d/m/Y', strtotime($p->tanggal_kembali)) }}</td>
                <td style="text-align: center;">
                    @if($p->status_peminjaman == 'Dipinjam')
                        <span class="badge badge-warning">Dipinjam</span>
                    @else
                        <span class="badge badge-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Tidak ada data peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak dari Sistem Inventaris TEFA | {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>