<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    
    protected $fillable = ['id_pelanggan', 'id_jenis', 'tgl_pinjam', 'tgl_kembali', 'tgl_kembali_real', 'total_bayar', 'denda', 'status'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_jenis', 'id_jenis');
    }
}
