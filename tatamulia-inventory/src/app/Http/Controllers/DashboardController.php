<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Supplier;
use App\Models\Kategori;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\MutasiBarang;
use Illuminate\Support\Facades\DB;
use App\Models\SinkronisasiNode;
use App\Models\Sinkronisasi;


class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Statistik Dashboard
        |--------------------------------------------------------------------------
        */

        $totalBarang    = Barang::count();
        $totalGudang    = Gudang::count();
        $totalKategori  = Kategori::count();
        $totalSupplier  = Supplier::count();

        $barangMasuk    = BarangMasuk::count();
        $barangKeluar   = BarangKeluar::count();
        $mutasiBarang   = MutasiBarang::count();

        /*
        |--------------------------------------------------------------------------
        | Barang dengan stok menipis
        |--------------------------------------------------------------------------
        */

        $stokMenipis = Barang::with([
            'gudang',
            'kategori',
            'supplier'
        ])
        ->where('stok', '<=', 10)
        ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Barang Masuk
        |--------------------------------------------------------------------------
        */

        $grafikMasuk = BarangMasuk::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Barang Keluar
        |--------------------------------------------------------------------------
        */

        $grafikKeluar = BarangKeluar::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Mutasi Barang
        |--------------------------------------------------------------------------
        */

        $grafikMutasi = MutasiBarang::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get();

        
        /*
        |--------------------------------------------------------------------------
        | Grafik Total Stok per Gudang
        |--------------------------------------------------------------------------
        */

        $stokGudang = Gudang::withSum('barangs', 'stok')
            ->orderBy('nama_gudang')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Barang per Kategori
        |--------------------------------------------------------------------------
        */

        $grafikKategori = Kategori::withCount('barangs')
            ->orderBy('nama_kategori')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Barang per Supplier
        |--------------------------------------------------------------------------
        */

        $grafikSupplier = Supplier::withCount('barangs')
            ->orderBy('nama_supplier')
            ->get();
        
        /*
        |--------------------------------------------------------------------------
        | Grafik Aktivitas Sinkronisasi
        |--------------------------------------------------------------------------
        */

        $grafikSinkronisasi = SinkronisasiNode::select(
                'node_asal',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('node_asal')
            ->orderBy('node_asal')
            ->get();
        

        /*
        |--------------------------------------------------------------------------
        | Monitoring Distribusi Data
        |--------------------------------------------------------------------------
        */

        $monitoringNode = Gudang::withCount('barangs')
            ->withSum('barangs', 'stok')
            ->get()
            ->map(function ($item) {

                $sync = Sinkronisasi::where('gudang_id', $item->id)
                            ->latest('waktu_sync')
                            ->first();

                return [

                    'node' => 'Node-' . str_pad($item->id, 2, '0', STR_PAD_LEFT),

                    'nama_gudang' => $item->nama_gudang,

                    'jumlah_barang' => $item->barangs_count,

                    'total_stok' => $item->barangs_sum_stok ?? 0,

                    'status' => $sync->status ?? 'Offline',

                    'sinkron' => optional($sync)->waktu_sync
                        ? $sync->waktu_sync->format('d-m-Y H:i')
                        : '-',

                ];

            });
            $riwayatSinkronisasi = SinkronisasiNode::latest('waktu')
                ->take(10)
                ->get();

    

        /*
        |--------------------------------------------------------------------------
        | Monitoring Node
        |--------------------------------------------------------------------------
        */

        $totalNode = \App\Models\Sinkronisasi::count();

        $nodeOnline = \App\Models\Sinkronisasi::where('status','Online')->count();

        $nodeOffline = \App\Models\Sinkronisasi::where('status','Offline')->count();

        $nodeSinkron = \App\Models\Sinkronisasi::where('status','Sinkron')->count();

        $lastSync = \App\Models\Sinkronisasi::latest('waktu_sync')->first();

        return view('dashboard', compact(

            'totalBarang',
            'totalGudang',
            'totalKategori',
            'totalSupplier',

            'barangMasuk',
            'barangKeluar',
            'mutasiBarang',

            'stokMenipis',

            'grafikMasuk',
            'grafikKeluar',
            'grafikMutasi',
            'grafikKategori',
            'grafikSupplier',
            'grafikSinkronisasi',

            'monitoringNode',

            'riwayatSinkronisasi',

            'totalNode',
            'nodeOnline',
            'nodeOffline',
            'nodeSinkron',
            'lastSync',
            
            'stokGudang'

        ));
    }
}