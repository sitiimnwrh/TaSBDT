<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_keluars', function (Blueprint $table) {

            $table->unsignedBigInteger('gudang_id')
                  ->nullable()
                  ->after('barang_id');

        });

        DB::table('barang_keluars')->update([
            'gudang_id' => 1
        ]);

        Schema::table('barang_keluars', function (Blueprint $table) {

            $table->foreign('gudang_id')
                  ->references('id')
                  ->on('gudangs')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('barang_keluars', function (Blueprint $table) {

            $table->dropForeign(['gudang_id']);

            $table->dropColumn('gudang_id');

        });
    }
};