<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            // Hapus unique lama pada kode_barang
            $table->dropUnique('barangs_kode_barang_unique');

            // Buat unique baru: kode_barang + gudang_id
            $table->unique(
                ['kode_barang', 'gudang_id'],
                'barangs_kode_barang_gudang_unique'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            // Hapus unique gabungan
            $table->dropUnique('barangs_kode_barang_gudang_unique');

            // Kembalikan unique lama
            $table->unique(
                'kode_barang',
                'barangs_kode_barang_unique'
            );

        });
    }
};