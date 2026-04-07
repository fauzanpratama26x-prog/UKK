<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Peminjaman;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $query = Peminjaman::with(['pelanggan', 'kendaraan']); 
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('pelanggan', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('id_pelanggan', 'like', "%{$search}%");
            })->orWhereHas('kendaraan', function($q) use ($search) { 
                $q->where('nama_jenis', 'like', "%{$search}%");
            });
        }
        
        $peminjaman = $query->orderBy('created_at', 'desc')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        $kendaraans = Kendaraan::all();
        $kendaraans =  Kendaraan::all()->filter(function($item){
            return !$item->isDipinjam();
        });
        return view('peminjaman.create', compact('pelanggans', 'kendaraans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_jenis' => 'required|exists:kendaraans,id_jenis',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after:tgl_pinjam',
        ]);


        $kendaraan = Kendaraan::findOrFail($request->id_jenis);
    
    if ($kendaraan->isDipinjam()) {
        return back()->with('error', 'X Mobil ' . $kendaraan->nama_jenis . ' sedang dipinjam! Tidak bisa diproses.')
            ->withInput();
    }

        $jenis = Kendaraan::where('id_jenis', $request->id_jenis)->firstOrFail();
            $tglPinjam = Carbon::parse($request->tgl_pinjam);
            $tglKembali = Carbon::parse($request->tgl_kembali);
            $lamaHari = $tglPinjam->diffInDays($tglKembali) + 1;
            $totalBayar = $lamaHari * $jenis->harga_sewa;

        Peminjaman::create([
            'id_pelanggan' => $request->id_pelanggan,
            'id_jenis' => $request->id_jenis,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'total_bayar' => $totalBayar,
            'denda' => 0,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['pelanggan', 'kendaraan']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $peminjaman = Peminjaman::with(['pelanggan', 'kendaraan'])->findOrFail($id);
        $pelanggans = Pelanggan::all();
        $kendaraans = Kendaraan::all();
        return view('peminjaman.edit', compact('peminjaman', 'pelanggans', 'kendaraans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_jenis' => 'required|exists:kendaraans,id_jenis',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after:tgl_pinjam',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        
        $jenis = Kendaraan::where('id_jenis', $request->id_jenis)->firstOrFail();
        $tglPinjam = Carbon::parse($request->tgl_pinjam);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $lamaHari = $tglPinjam->diffInDays($tglKembali) + 1;
        $totalBayar = $lamaHari * $jenis->harga_sewa;

        $peminjaman->update([
            'id_pelanggan' => $request->id_pelanggan,
            'id_jenis' => $request->id_jenis,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'total_bayar' => $totalBayar,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if($peminjaman->status == 'dipinjam')
            {
                return redirect()->route('peminjaman.index')->with('error', 'Sedang dipinjam, tidak bisa dihapus!');
            }
        $peminjaman->delete();
        
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus!');
    }

     public function kembali($id)
    {
        $peminjaman = Peminjaman::with(['kendaraan'])->findOrFail($id);
        

        if ($peminjaman->status == 'kembali') {
            return redirect()->route('peminjaman.index')->with('error', 'Mobil sudah dikembalikan!');
        }
        
        $tglReal = Carbon::now();
        $tglJadwal = Carbon::parse($peminjaman->tgl_kembali);
        
   
        $denda = 0;
        if ($tglReal->gt($tglJadwal)) {
            $terlambat = $tglJadwal->diffInDays($tglReal);
            $dendaPerHari = 50000; 
            $denda = $terlambat * $dendaPerHari;
        }

        $peminjaman->update([
            'tgl_kembali_real' => $tglReal->format('Y-m-d'),
            'denda' => $denda,
            'total_bayar' => $peminjaman->total_bayar + $denda,
            'status' => 'kembali',
        ]);
        
        $message = 'Mobil berhasil dikembalikan!';
        if ($denda > 0) {
            $message .= " Denda keterlambatan: Rp " . number_format($denda, 0, ',', '.');
        }
        
        return redirect()->route('peminjaman.index')->with('success', $message);
    }
}
