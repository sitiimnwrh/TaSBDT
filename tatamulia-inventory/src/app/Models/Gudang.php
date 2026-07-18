<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $fillable = [
        'kode_gudang',
        'nama_gudang',
        'kota',
        'alamat'
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }

    public function sinkronisasi()
    {
    return $this->hasMany(Sinkronisasi::class);
    }
}