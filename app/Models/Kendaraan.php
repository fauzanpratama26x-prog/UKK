<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';
    protected $primaryKey = 'id_jenis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_jenis', 'nama_jenis', 'harga_sewa'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'id_jenis', 'id_jenis');
    }

    public function getStatusAttribute()
    {
        $sedangDipinjam = $this->peminjamans()->where('status', 'dipinjam')->exits();

        return $sedangDipinjam ? 'dipinjam' : 'tersedia';
    }

    public function isDipinjam()
    {
        return $this->peminjamans()->where('status', 'dipinjam')->exists();
    }
}

