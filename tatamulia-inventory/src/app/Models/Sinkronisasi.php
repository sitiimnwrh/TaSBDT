<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sinkronisasi extends Model
{
    protected $fillable = [
        'gudang_id',
        'node',
        'status',
        'waktu_sync'
    ];

    protected $casts = [
        'waktu_sync' => 'datetime'
    ];

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }
}