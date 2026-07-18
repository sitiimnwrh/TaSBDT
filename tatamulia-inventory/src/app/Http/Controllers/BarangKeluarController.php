<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\Gudang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluar = BarangKeluar::with([
            'barang',
            'gudang'
        ])
        ->latest()
        ->paginate(10);

        return view('barang_keluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();

        return view('barang_keluar.create', compact(
            'barang',
            'gudang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_keluars',
            'tanggal'        => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'gudang_id'      => 'required|exists:gudangs,id',
            'jumlah'         => 'required|integer|min:1',
            'tujuan'         => 'required',
            'keterangan'     => 'nullable',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok < $request->jumlah) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Stok barang tidak mencukupi.'
                ]);
        }

        BarangKeluar::create([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal'        => $request->tanggal,
            'barang_id'      => $request->barang_id,
            'gudang_id'      => $request->gudang_id,
            'jumlah'         => $request->jumlah,
            'tujuan'         => $request->tujuan,
            'keterangan'     => $request->keterangan,
        ]);

        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil ditambahkan.');
    }

    public function edit(BarangKeluar $barangKeluar)
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $gudang = Gudang::orderBy('nama_gudang')->get();

        return view('barang_keluar.edit', compact(
            'barangKeluar',
            'barang',
            'gudang'
        ));
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $request->validate([
            'kode_transaksi' => 'required|unique:barang_keluars,kode_transaksi,' . $barangKeluar->id,
            'tanggal'        => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'gudang_id'      => 'required|exists:gudangs,id',
            'jumlah'         => 'required|integer|min:1',
            'tujuan'         => 'required',
            'keterangan'     => 'nullable',
        ]);

        // Kembalikan stok lama
        $barangLama = Barang::findOrFail($barangKeluar->barang_id);
        $barangLama->stok += $barangKeluar->jumlah;
        $barangLama->save();

        // Cek stok baru
        $barangBaru = Barang::findOrFail($request->barang_id);

        if ($barangBaru->stok < $request->jumlah) {
            // Balikkan lagi stok lama
            $barangLama->stok -= $barangKeluar->jumlah;
            $barangLama->save();

            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Stok barang tidak mencukupi.'
                ]);
        }

        $barangKeluar->update([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal'        => $request->tanggal,
            'barang_id'      => $request->barang_id,
            'gudang_id'      => $request->gudang_id,
            'jumlah'         => $request->jumlah,
            'tujuan'         => $request->tujuan,
            'keterangan'     => $request->keterangan,
        ]);

        $barangBaru->stok -= $request->jumlah;
        $barangBaru->save();

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil diperbarui.');
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        $barang = Barang::findOrFail($barangKeluar->barang_id);

        $barang->stok += $barangKeluar->jumlah;
        $barang->save();

        $barangKeluar->delete();

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil dihapus.');
    }
}