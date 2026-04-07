@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-blue-600 text-3xl mb-2">
                <i class="fas fa-car"></i>
            </div>
            <h3 class="text-lg font-semibold">Total Kendaraan</h3>
            <p class="text-3xl font-bold">{{ $totalJenis }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-green-600 text-3xl mb-2">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-lg font-semibold">Total Pelanggan</h3>
            <p class="text-3xl font-bold">{{ $totalPelanggan ?? 0 }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-yellow-600 text-3xl mb-2">
                <i class="fas fa-handshake"></i>
            </div>
            <h3 class="text-lg font-semibold">Peminjaman Aktif</h3>
            <p class="text-3xl font-bold">{{ $peminjamanAktif ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-bold mb-4">Peminjaman Terbaru</h3>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-2 text-left">Pelanggan</th>
                    <th class="p-2 text-left">Kendaraan</th>
                    <th class="p-2 text-left">Tgl Pinjam</th>
                    <th class="p-2 text-left">Tgl Kembali</th>
                    <th class="p-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru ?? [] as $p)
                <tr class="border-b">
                    <td class="p-2">{{ $p->pelanggan->nama ?? '-' }}</td>
                    <td class="p-2">{{ $p->kendaraan->nama_jenis ?? '-' }}</td>  
                    <td class="p-2">{{ $p->tgl_pinjam }}</td>
                    <td class="p-2">{{ $p->tgl_kembali }}</td>
                    <td class="p-2">
                        <span class="px-2 py-1 rounded text-sm {{ $p->status == 'dipinjam' ? 'bg-yellow-200' : 'bg-green-200' }}">
                            {{ $p->status == 'dipinjam' ? 'Dipinjam' : 'Kembali' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-2 text-center">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection