<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
       $query = Pelanggan::query();
   
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('id_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
        }
        
        $pelanggan = $query->orderBy('created_at', 'desc')->get();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }


    public function store(Request $request)
    {
       $request->validate([
            'id_pelanggan' => 'required|unique:pelanggans,id_pelanggan|max:10',
            'nama' => 'required|max:100',
            'alamat' => 'required',
            'no_hp' => 'required|max:15',
        ]);

        Pelanggan::create($request->all());
        
        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function show(Pelanggan $pelanggan)
    {
        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::where('id_pelanggan', $id)->firstOrFail();
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'alamat' => 'required',
            'no_hp' => 'required|max:15',
        ]);

        $pelanggan = Pelanggan::where('id_pelanggan', $id)->firstOrFail();
        $pelanggan->update($request->only(['nama', 'alamat', 'no_hp']));
        
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diupdate!');

    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::where('id_pelanggan', $id)->firstOrFail();
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
