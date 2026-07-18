<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Gudang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with([
            'barang',
            'gudang'
        ])
        ->latest()
        ->paginate(10);

        return view('barang_masuk.index', compact('barangMasuk'));
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();

        return view('barang_masuk.create', compact(
            'barang',
            'gudang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_masuks',
            'tanggal'        => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'gudang_id'      => 'required|exists:gudangs,id',
            'jumlah'         => 'required|integer|min:1',
            'harga_beli'     => 'required|numeric',
            'keterangan'     => 'nullable',
        ]);

        BarangMasuk::create([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal'        => $request->tanggal,
            'barang_id'      => $request->barang_id,
            'gudang_id'      => $request->gudang_id,
            'jumlah'         => $request->jumlah,
            'harga_beli'     => $request->harga_beli,
            'keterangan'     => $request->keterangan,
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $barang->stok += $request->jumlah;
        $barang->save();

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil ditambahkan.');
    }

    public function show(BarangMasuk $barangMasuk)
    {
        //
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();

        return view('barang_masuk.edit', compact(
            'barangMasuk',
            'barang',
            'gudang'
        ));
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_masuks,kode_transaksi,' . $barangMasuk->id,
            'tanggal'        => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'gudang_id'      => 'required|exists:gudangs,id',
            'jumlah'         => 'required|integer|min:1',
            'harga_beli'     => 'required|numeric',
            'keterangan'     => 'nullable',
        ]);

        // Kembalikan stok lama
        $barangLama = Barang::findOrFail($barangMasuk->barang_id);
        $barangLama->stok -= $barangMasuk->jumlah;
        $barangLama->save();

        // Update transaksi
        $barangMasuk->update([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal'        => $request->tanggal,
            'barang_id'      => $request->barang_id,
            'gudang_id'      => $request->gudang_id,
            'jumlah'         => $request->jumlah,
            'harga_beli'     => $request->harga_beli,
            'keterangan'     => $request->keterangan,
        ]);

        // Tambahkan stok baru
        $barangBaru = Barang::findOrFail($request->barang_id);
        $barangBaru->stok += $request->jumlah;
        $barangBaru->save();

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil diperbarui.');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        // Kurangi stok barang
        $barang = Barang::findOrFail($barangMasuk->barang_id);
        $barang->stok -= $barangMasuk->jumlah;
        $barang->save();

        $barangMasuk->delete();

        return redirect()
            ->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus.');
    }
}