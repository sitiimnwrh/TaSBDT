<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('sinkronisasis', function (Blueprint $table) {

        $table->id();

        $table->foreignId('gudang_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('node');

        $table->string('status');

        $table->timestamp('waktu_sync');

        $table->timestamps();

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinkronisasis');
    }
};
