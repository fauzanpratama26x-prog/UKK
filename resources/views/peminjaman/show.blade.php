@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Detail Peminjaman</h2>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">ID Peminjaman</label>
                <p class="text-gray-900">{{ $peminjaman->id }}</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Pelanggan</label>
                <p class="text-gray-900">{{ $peminjaman->pelanggan->nama }} ({{ $peminjaman->id_pelanggan }})</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Jenis Mobil</label>
                <p class="text-gray-900">{{ $peminjaman->kendaraan->nama_jenis }} ({{ $peminjaman->id_jenis }})</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Harga Sewa/Hari</label>
                <p class="text-gray-900">Rp {{ number_format($peminjaman->kendaraan->harga_sewa, 0, ',', '.') }}</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Tanggal Pinjam</label>
                <p class="text-gray-900">{{ $peminjaman->tgl_pinjam }}</p>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Tanggal Kembali (Jadwal)</label>
                <p class="text-gray-900">{{ $peminjaman->tgl_kembali }}</p>
            </div>
            @if($peminjaman->tgl_kembali_real)
            <div>
                <label class="block text-gray-700 font-bold mb-2">Tanggal Kembali (Real)</label>
                <p class="text-gray-900">{{ $peminjaman->tgl_kembali_real }}</p>
            </div>
            @endif
            <div>
                <label class="block text-gray-700 font-bold mb-2">Total Bayar</label>
                <p class="text-gray-900">Rp {{ number_format($peminjaman->total_bayar, 0, ',', '.') }}</p>
            </div>
            @if($peminjaman->denda > 0)
            <div>
                <label class="block text-gray-700 font-bold mb-2">Denda</label>
                <p class="text-red-500">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</p>
            </div>
            @endif
            <div>
                <label class="block text-gray-700 font-bold mb-2">Status</label>
                <p>
                    <span class="px-2 py-1 rounded text-sm {{ $peminjaman->status == 'dipinjam' ? 'bg-yellow-200' : 'bg-green-200' }}">
                        {{ $peminjaman->status }}
                    </span>
                </p>
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            @if($peminjaman->status == 'dipinjam')
                <a href="{{ route('peminjaman.kembali', $peminjaman->id) }}" class="bg-green-500 text-white px-4 py-2 rounded"
                   onclick="return confirm('Proses pengembalian mobil?')">
                    Proses Pengembalian
                </a>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </div>
@endsection