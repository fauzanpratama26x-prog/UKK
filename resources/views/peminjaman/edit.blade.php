<x-app-layout>
    <x-slot name="header">
        <h2>Edit Peminjaman</h2>
    </x-slot>

    <div class="py-6">
        <a href="{{ route('peminjaman.index') }}">Kembali ke daftar</a>

        <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST" style="margin-top: 1rem; max-width: 600px;">
            @csrf
            @method('PATCH')
            @include('peminjaman._form')
            <button type="submit">Perbarui</button>
        </form>
    </div>
</x-app-layout>
