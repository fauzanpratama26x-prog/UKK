@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('content')
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Data Kendaraan</h2>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="Cari kendaraan..." 
                       value="{{ request('search') }}"
                       class="border p-2 rounded">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cari</button>
            </form>
            <a href="{{ route('kendaraan.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">ID Jenis</th>
                    <th class="p-3 text-left">Nama Jenis</th>
                    <th class="p-3 text-left">Harga Sewa/Hari</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kendaraan as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $item->id_jenis }}</td>
                    <td class="p-3">{{ $item->nama_jenis }}</td>
                    <td class="p-3">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                    <td class="p-3">
                        @if($item->isDipinjam())
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-sm">
                             Dipinjam
                            </span>
                        @else
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm">
                             Tersedia
                            </span>
                        @endif
                    </td>
                    <td class="p-3">
                        <a href="{{ route('kendaraan.show', $item->id_jenis) }}" class="text-blue-500 mr-2" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('kendaraan.edit', $item->id_jenis) }}" class="text-yellow-500 mr-2" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kendaraan.destroy', $item->id_jenis) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" title="Hapus" onclick="return confirm('Yakin hapus kendaraan ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-3 text-center text-gray-500">
                        <i class="fas fa-car fa-2x mb-2 block"></i>
                        Belum ada data kendaraan.
                        <a href="{{ route('kendaraan.create') }}" class="text-blue-500 block mt-2">Tambah kendaraan sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 text-sm text-gray-500">
        Total: {{ count($kendaraan) }} data kendaraan
    </div>
@endsection