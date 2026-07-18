<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'satuan_id',
        'supplier_id',
        'gudang_id',
        'stok',
        'harga_beli',
        'harga_jual',
        'keterangan',
    ];

    /**
     * Relasi ke Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Relasi ke Satuan
     */
    public function satuan()
    {
        return $this->belongsTo(Satuan::class);
    }

    /**
     * Relasi ke Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relasi ke Gudang
     */
    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }

    /**
     * Relasi Barang Masuk
     */
    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    /**
     * Relasi Barang Keluar
     */
    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class);
    }
}