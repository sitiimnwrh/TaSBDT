<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinkronisasiNode extends Model
{
    protected $fillable = [

        'node_asal',
        'node_tujuan',
        'aktivitas',
        'status',
        'waktu'

    ];

    protected $casts = [

        'waktu'=>'datetime'

    ];
}