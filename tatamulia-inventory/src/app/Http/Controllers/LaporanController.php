<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\MutasiBarang;
use App\Models\Sinkronisasi;
use App\Models\SinkronisasiNode;
use Barryvdh\DomPDF\Facade\Pdf;


class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Barang
    |--------------------------------------------------------------------------
    */

    public function barang()
    {
        $barang = Barang::with([
            'kategori',
            'supplier',
            'satuan',
            'gudang'
        ])->get();

        return view('laporan.barang', compact('barang'));
    }

    /*
    |--------------------------------------------------------------------------
    | Barang Masuk
    |--------------------------------------------------------------------------
    */

    public function barangMasuk()
    {
        $barangMasuk = BarangMasuk::with([
            'barang',
            'gudang'
        ])
        ->latest()
        ->get();

        return view('laporan.barang-masuk', compact('barangMasuk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Barang Keluar
    |--------------------------------------------------------------------------
    */

    public function barangKeluar()
    {
        $barangKeluar = BarangKeluar::with([
            'barang',
            'gudang'
        ])
        ->latest()
        ->get();

        return view('laporan.barang-keluar', compact('barangKeluar'));
    }

    /*
    |--------------------------------------------------------------------------
    | Mutasi
    |--------------------------------------------------------------------------
    */

    public function mutasi()
    {
        $mutasi = MutasiBarang::with([
            'barang',
            'gudangAsal',
            'gudangTujuan'
        ])
        ->latest()
        ->get();

        return view('laporan.mutasi', compact('mutasi'));
    }
    
    /*
    |--------------------------------------------------------------------------
    | PDF BARANG
    |--------------------------------------------------------------------------
    */

    public function barangPdf()
    {
        $barang = Barang::with([
            'kategori',
            'supplier',
            'satuan',
            'gudang'
        ])->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.barang',
            compact('barang')
        );

        return $pdf->download('laporan_barang.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | PDF BARANG MASUK
    |--------------------------------------------------------------------------
    */

    public function barangMasukPdf()
    {
        $barangMasuk = BarangMasuk::with([
            'barang',
            'gudang'
        ])->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.barang-masuk',
            compact('barangMasuk')
        );

        return $pdf->download('laporan_barang_masuk.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | PDF BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    public function barangKeluarPdf()
    {
        $barangKeluar = BarangKeluar::with([
            'barang',
            'gudang'
        ])->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.barang-keluar',
            compact('barangKeluar')
        );

        return $pdf->download('laporan_barang_keluar.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | PDF MUTASI
    |--------------------------------------------------------------------------
    */

    public function mutasiPdf()
    {
        $mutasi = MutasiBarang::with([
            'barang',
            'gudangAsal',
            'gudangTujuan'
        ])->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.mutasi',
            compact('mutasi')
        );

        return $pdf->download('laporan_mutasi.pdf');
    }
    /*
    |--------------------------------------------------------------------------
    | LAPORAN SINKRONISASI
    |--------------------------------------------------------------------------
    */

    public function sinkronisasi()
    {
        $sinkronisasi = SinkronisasiNode::latest('waktu')->get();

        return view(
            'laporan.sinkronisasi',
            compact('sinkronisasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PDF SINKRONISASI
    |--------------------------------------------------------------------------
    */

    public function sinkronisasiPdf()
    {
        $sinkronisasi = SinkronisasiNode::latest('waktu')->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.sinkronisasi',
            compact('sinkronisasi')
        );

        return $pdf->download('laporan_sinkronisasi.pdf');
    }
    }