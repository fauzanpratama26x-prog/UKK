@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Detail Pelanggan</h2>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">ID Pelanggan</label>
                <p class="text-gray-900">{{ $pelanggan->id_pelanggan }}</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Nama</label>
                <p class="text-gray-900">{{ $pelanggan->nama }}</p>
            </div>
            <div class="col-span-2">
                <label class="block text-gray-700 font-bold mb-2">Alamat</label>
                <p class="text-gray-900">{{ $pelanggan->alamat }}</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">No HP</label>
                <p class="text-gray-900">{{ $pelanggan->no_hp }}</p>
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('pelanggan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </div>
@endsection