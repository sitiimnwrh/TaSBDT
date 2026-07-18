<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\Sinkronisasi;
use App\Models\SinkronisasiNode;

class SinkronisasiController extends Controller
{
    public function simulasi()
    {
        $gudangs = Gudang::all();

        foreach ($gudangs as $gudang) {

            // Update status node
            Sinkronisasi::updateOrCreate(
                [
                    'gudang_id' => $gudang->id
                ],
                [
                    'node' => 'Node-'.str_pad($gudang->id,2,'0',STR_PAD_LEFT),
                    'status' => 'Online',
                    'waktu_sync' => now()
                ]
            );
        }

        // Simulasi log sinkronisasi
        if($gudangs->count() >= 2){

            for($i=0;$i<$gudangs->count()-1;$i++){

                SinkronisasiNode::create([

                    'node_asal'   => $gudangs[$i]->nama_gudang,

                    'node_tujuan' => $gudangs[$i+1]->nama_gudang,

                    'aktivitas'   => 'Sinkronisasi Data Persediaan',

                    'status'      => 'Berhasil',

                    'waktu'       => now()

                ]);

            }

        }

        return redirect()
            ->back()
            ->with('success','Sinkronisasi seluruh node berhasil.');
    }
}