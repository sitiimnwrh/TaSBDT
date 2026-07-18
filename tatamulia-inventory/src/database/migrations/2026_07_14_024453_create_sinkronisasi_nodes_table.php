<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sinkronisasi_nodes', function (Blueprint $table) {

            $table->id();

            $table->string('node_asal');

            $table->string('node_tujuan');

            $table->string('aktivitas');

            $table->string('status');

            $table->timestamp('waktu');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinkronisasi_nodes');
    }
};