@extends('layouts.app')

@section('title', 'Tambah Jenis Mobil')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Jenis Mobil</h2>

        <form action="{{ route('kendaraan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">ID Kendaraan</label>
                <input type="text" name="id_jenis" value="{{ old('id_jenis') }}" 
                       class="w-full border p-2 rounded @error('id_jenis') border-red-500 @enderror" required>
                @error('id_jenis') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nama Kendaraan</label>
                <input type="text" name="nama_jenis" value="{{ old('nama_jenis') }}" 
                       class="w-full border p-2 rounded @error('nama_jenis') border-red-500 @enderror" required>
                @error('nama_jenis') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Harga Sewa per Hari</label>
                <input type="number" name="harga_sewa" value="{{ old('harga_sewa') }}" 
                       class="w-full border p-2 rounded @error('harga_sewa') border-red-500 @enderror" required>
                @error('harga_sewa') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('kendaraan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>
@endsection