{{-- resources/views/peminjam/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Peminjam')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Peminjam</h2>
        <small style="color: #6c757d;">Data dari Seeder (Tidak dapat diedit)</small>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Peminjam</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>No. HP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjam as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><strong>{{ $p->nama_peminjam }}</strong></td>
                    <td>{{ $p->kelas }}</td>
                    <td>{{ $p->jurusan }}</td>
                    <td>{{ $p->no_hp }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data peminjam</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $peminjam->links() }}
    </div>
</div>
@endsection