<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $fillable = [
        'kode_satuan',
        'nama_satuan',
        'keterangan',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}