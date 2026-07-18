<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiBarang extends Model
{
    protected $fillable = [
        'kode_mutasi',
        'tanggal',
        'barang_id',
        'gudang_asal',
        'gudang_tujuan',
        'jumlah',
        'keterangan'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi Barang
    |--------------------------------------------------------------------------
    */

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Gudang Asal
    |--------------------------------------------------------------------------
    */

    public function gudangAsal()
    {
        return $this->belongsTo(Gudang::class, 'gudang_asal');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Gudang Tujuan
    |--------------------------------------------------------------------------
    */

    public function gudangTujuan()
    {
        return $this->belongsTo(Gudang::class, 'gudang_tujuan');
    }
}