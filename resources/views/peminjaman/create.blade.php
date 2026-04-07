@extends('layouts.app')

@section('title', 'Form Peminjaman')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Form Peminjaman Mobil</h2>

        <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Pilih Pelanggan</label>
                <select name="id_pelanggan" id="id_pelanggan" class="w-full border p-2 rounded" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id_pelanggan }}">{{ $p->id_pelanggan }} - {{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Pilih Jenis Mobil</label>
                <select name="id_jenis" id="id_jenis" class="w-full border p-2 rounded" required>
                    <option value="">-- Pilih Mobil --</option>
                    @foreach($kendaraans as $j)
                        <option value="{{ $j->id_jenis }}" data-harga="{{ $j->harga_sewa }}">
                            {{ $j->id_jenis }} - {{ $j->nama_jenis }} (Rp {{ number_format($j->harga_sewa, 0, ',', '.') }}/hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4 p-4 bg-gray-100 rounded">
                <h3 class="font-bold mb-2">Rincian Pembayaran</h3>
                <p>Lama Sewa: <span id="lama_hari">0</span> hari</p>
                <p>Harga per Hari: Rp <span id="harga_per_hari">0</span></p>
                <p class="font-bold text-lg">Total Bayar: Rp <span id="total_bayar">0</span></p>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan Peminjaman</button>
                <a href="{{ route('peminjaman.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const id_jenis = document.getElementById('id_jenis');
        const tgl_pinjam = document.getElementById('tgl_pinjam');
        const tgl_kembali = document.getElementById('tgl_kembali');
        const lamaSpan = document.getElementById('lama_hari');
        const hargaSpan = document.getElementById('harga_per_hari');
        const totalSpan = document.getElementById('total_bayar');

        function hitungTotal() {
            const selected = id_jenis.options[id_jenis.selectedIndex];
            const harga = selected.dataset.harga || 0;
            hargaSpan.innerText = parseInt(harga).toLocaleString('id-ID');

            if (tgl_pinjam.value && tgl_kembali.value && harga > 0) {
                const start = new Date(tgl_pinjam.value);
                const end = new Date(tgl_kembali.value);
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                lamaSpan.innerText = diffDays;
                const total = diffDays * harga;
                totalSpan.innerText = total.toLocaleString('id-ID');
            } else {
                lamaSpan.innerText = '0';
                totalSpan.innerText = '0';
            }
        }

        id_jenis.addEventListener('change', hitungTotal);
        tgl_pinjam.addEventListener('change', hitungTotal);
        tgl_kembali.addEventListener('change', hitungTotal);
    </script>
@endsection