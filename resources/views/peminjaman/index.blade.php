@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Data Peminjaman</h2>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="Cari pelanggan/mobil..." 
                       value="{{ request('search') }}"
                       class="border p-2 rounded">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cari</button>
            </form>
            <a href="{{ route('peminjaman.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">
                <i class="fas fa-plus"></i> Peminjaman Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Pelanggan</th>
                    <th class="p-3 text-left">Mobil</th>
                    <th class="p-3 text-left">Tgl Pinjam</th>
                    <th class="p-3 text-left">Tgl Kembali</th>
                    <th class="p-3 text-left">Total Bayar</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr class="border-b">
                    <td class="p-3">{{ $p->id }}</td>
                    <td class="p-3">{{ $p->pelanggan->nama }}</td>
                    <td class="p-3">{{ $p->kendaraan->nama_jenis }}</td>
                    <td class="p-3">{{ $p->tgl_pinjam }}</td>
                    <td class="p-3">{{ $p->tgl_kembali }}</td>
                    <td class="p-3">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-sm {{ $p->status == 'dipinjam' ? 'bg-yellow-200' : 'bg-green-200' }}">
                            {{ $p->status }}
                        </span>
                        @if($p->denda > 0)
                            <br><span class="text-red-500 text-xs">Denda: Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <a href="{{ route('peminjaman.show', $p->id) }}" class="text-blue-500 mr-2">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($p->status == 'dipinjam')
                            <a href="{{ route('peminjaman.kembali', $p->id) }}" class="text-green-500 mr-2"
                               onclick="return confirm('Proses pengembalian?')">
                                <i class="fas fa-undo-alt"></i>
                            </a>
                        @endif
                        <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-3 text-center">Tidak ada</td> 
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection