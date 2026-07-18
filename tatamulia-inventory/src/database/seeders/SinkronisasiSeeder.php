<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sinkronisasi;

class SinkronisasiSeeder extends Seeder
{
    public function run()
    {
        Sinkronisasi::insert([

            [
                'gudang_id' => 1,
                'node' => 'Node-01',
                'status' => 'Online',
                'waktu_sync' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'gudang_id' => 2,
                'node' => 'Node-02',
                'status' => 'Online',
                'waktu_sync' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'gudang_id' => 3,
                'node' => 'Node-03',
                'status' => 'Offline',
                'waktu_sync' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]

        ]);
    }
}