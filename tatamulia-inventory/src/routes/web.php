<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\MutasiBarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\SinkronisasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */

    Route::resource('kategori', KategoriController::class);

    Route::resource('satuan', SatuanController::class);

    Route::resource('supplier', SupplierController::class);

    Route::resource('gudang', GudangController::class);

    Route::resource('barang', BarangController::class);

    /*
    |--------------------------------------------------------------------------
    | Transaksi
    |--------------------------------------------------------------------------
    */

    Route::resource('barang-masuk', BarangMasukController::class);

    Route::resource('barang-keluar', BarangKeluarController::class);

    Route::resource('mutasi-barang', MutasiBarangController::class);

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/barang', [LaporanController::class, 'barang'])
        ->name('laporan.barang');

    Route::get('/laporan/barang-masuk', [LaporanController::class, 'barangMasuk'])
        ->name('laporan.barang-masuk');

    Route::get('/laporan/barang-keluar', [LaporanController::class, 'barangKeluar'])
        ->name('laporan.barang-keluar');

    Route::get('/laporan/mutasi', [LaporanController::class, 'mutasi'])
        ->name('laporan.mutasi');

    /*
    |--------------------------------------------------------------------------
    | Export PDF
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan/barang/pdf',
        [LaporanController::class, 'barangPdf'])
        ->name('laporan.barang.pdf');

    Route::get('/laporan/barang-masuk/pdf',
        [LaporanController::class, 'barangMasukPdf'])
        ->name('laporan.barangMasuk.pdf');

    Route::get('/laporan/barang-keluar/pdf',
        [LaporanController::class, 'barangKeluarPdf'])
        ->name('laporan.barangKeluar.pdf');

    Route::get('/laporan/mutasi/pdf',
        [LaporanController::class, 'mutasiPdf'])
        ->name('laporan.mutasi.pdf');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Monitoring
    |--------------------------------------------------------------------------
    */

    Route::get('/monitoring', [MonitoringController::class,'index'])
    ->name('monitoring.index');

    Route::get('/laporan/sinkronisasi', [LaporanController::class, 'sinkronisasi'])
    ->name('laporan.sinkronisasi');

    Route::get('/laporan/sinkronisasi/pdf', [LaporanController::class, 'sinkronisasiPdf'])
    ->name('laporan.sinkronisasi.pdf');
    
});

    Route::post('/sinkronisasi/simulasi', [SinkronisasiController::class, 'simulasi'])
        ->name('sinkronisasi.simulasi');

require __DIR__.'/auth.php';