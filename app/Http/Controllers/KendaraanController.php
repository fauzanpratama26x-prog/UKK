<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kendaraan::query();
        
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_jenis', 'like', '%'.$request->search.'%')
                  ->orWhere('id_jenis', 'like', '%'.$request->search.'%');
        }
        
        $kendaraan = $query->get();
        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jenis' => 'required|unique:kendaraans|max:10',
            'nama_jenis' => 'required|max:50',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        Kendaraan::create($request->all());
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $kendaraan = Kendaraan::where('id_jenis', $id)->firstOrFail();
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit($id)
    {
        $kendaraan = Kendaraan::where('id_jenis', $id)->firstOrFail();
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis' => 'required|max:50',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        $kendaraan = Kendaraan::where('id_jenis', $id)->firstOrFail();
        $kendaraan->update($request->only(['nama_jenis', 'harga_sewa']));
        
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $kendaraan = Kendaraan::where('id_jenis', $id)->firstOrFail();
        

        $sedangDipinjam = $kendaraan->peminjamans()->where('status', 'dipinjam')->exists();
        if ($sedangDipinjam) {
            return back()->with('error', 'Kendaraan sedang dipinjam, tidak bisa dihapus!');
        }
        
        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus!');
    }
}