<?php

namespace App\Http\Controllers;

use App\Models\Gudang;

class MonitoringController extends Controller
{
    public function index()
    {
        $nodes = Gudang::with('barangs')
            ->orderBy('nama_gudang')
            ->get();

        return view('monitoring.index', compact('nodes'));
    }
}