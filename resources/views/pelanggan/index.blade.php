@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Data Pelanggan</h2>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="Cari nama/ID/HP..." 
                       value="{{ request('search') }}"
                       class="border p-2 rounded">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cari</button>
            </form>
            <a href="{{ route('pelanggan.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">ID Pelanggan</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Alamat</th>
                    <th class="p-3 text-left">No HP</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $item->id_pelanggan }}</td>
                    <td class="p-3">{{ $item->nama }}</td>
                    <td class="p-3">{{ Str::limit($item->alamat, 30) }}</td>
                    <td class="p-3">{{ $item->no_hp }}</td>
                    <td class="p-3">
                        <a href="{{ route('pelanggan.show', $item->id_pelanggan) }}" class="text-blue-500 mr-2">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pelanggan.edit', $item->id_pelanggan) }}" class="text-yellow-500 mr-2">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pelanggan.destroy', $item->id_pelanggan) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" onclick="return confirm('Yakin hapus pelanggan ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-3 text-center text-gray-500">
                        Belum ada data pelanggan. 
                        <a href="{{ route('pelanggan.create') }}" class="text-blue-500">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 text-sm text-gray-500">
        Total: {{ count($pelanggan) }} data
    </div>
@endsection