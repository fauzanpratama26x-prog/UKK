@extends('layouts.app')

@section('title', 'Detail Jenis Mobil')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Detail Jenis Mobil</h2>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">ID Jenis</label>
            <p class="text-gray-900">{{ $kendaraan->id_jenis }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Jenis</label>
            <p class="text-gray-900">{{ $kendaraan->nama_jenis }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Harga Sewa per Hari</label>
            <p class="text-gray-900">Rp {{ number_format($kendaraan->harga_sewa, 0, ',', '.') }}</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('kendaraan.edit', $kendaraan->id_jenis) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('kendaraan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </div>
@endsection