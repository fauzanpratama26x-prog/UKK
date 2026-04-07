@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Pelanggan</h2>

        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">ID Pelanggan</label>
                <input type="text" name="id_pelanggan" value="{{ old('id_pelanggan') }}" 
                       class="w-full border p-2 rounded @error('id_pelanggan') border-red-500 @enderror" required>
                @error('id_pelanggan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nama Pelanggan</label>
                <input type="text" name="nama" value="{{ old('nama') }}" 
                       class="w-full border p-2 rounded @error('nama') border-red-500 @enderror" required>
                @error('nama') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full border p-2 rounded @error('alamat') border-red-500 @enderror" required>{{ old('alamat') }}</textarea>
                @error('alamat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" 
                       class="w-full border p-2 rounded @error('no_hp') border-red-500 @enderror" required>
                @error('no_hp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('pelanggan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>
@endsection