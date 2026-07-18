<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gudang;
use App\Models\MutasiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiBarangController extends Controller
{
    public function index()
    {
        $mutasi = MutasiBarang::with([
                'barang',
                'gudangAsal',
                'gudangTujuan'
            ])
            ->latest()
            ->paginate(10);

        return view('mutasi.index', compact('mutasi'));
    }

    public function create()
    {
        $barang = Barang::with('gudang')->get();
        $gudang = Gudang::all();

        return view('mutasi.create', compact(
            'barang',
            'gudang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mutasi'     => 'required|unique:mutasi_barangs',
            'tanggal'         => 'required|date',
            'barang_id'       => 'required|exists:barangs,id',
            'gudang_asal'     => 'required|exists:gudangs,id',
            'gudang_tujuan'   => 'required|exists:gudangs,id|different:gudang_asal',
            'jumlah'          => 'required|integer|min:1',
            'keterangan'      => 'nullable'
        ]);

        DB::beginTransaction();

        try {

            $barang = Barang::where('id', $request->barang_id)
                ->where('gudang_id', $request->gudang_asal)
                ->first();

            if (!$barang) {
                return back()
                    ->withInput()
                    ->with('error', 'Barang tidak ditemukan pada gudang asal.');
            }

            if ($barang->stok < $request->jumlah) {
                return back()
                    ->withInput()
                    ->with('error', 'Stok barang tidak mencukupi.');
            }

            // Kurangi stok gudang asal
            $barang->stok -= $request->jumlah;
            $barang->save();

            // Cari apakah barang sudah ada di gudang tujuan
            $barangTujuan = Barang::where('kode_barang', $barang->kode_barang)
                ->where('gudang_id', $request->gudang_tujuan)
                ->first();

            if ($barangTujuan) {

                $barangTujuan->stok += $request->jumlah;
                $barangTujuan->save();

            } else {

                Barang::create([
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $barang->nama_barang,
                    'kategori_id' => $barang->kategori_id,
                    'satuan_id' => $barang->satuan_id,
                    'supplier_id' => $barang->supplier_id,
                    'gudang_id' => $request->gudang_tujuan,
                    'stok' => $request->jumlah,
                    'harga_beli' => $barang->harga_beli,
                    'harga_jual' => $barang->harga_jual,
                    'keterangan' => $barang->keterangan,
                ]);
            }

            // Simpan histori mutasi
            MutasiBarang::create([
                'kode_mutasi'   => $request->kode_mutasi,
                'tanggal'       => $request->tanggal,
                'barang_id'     => $request->barang_id,
                'gudang_asal'   => $request->gudang_asal,
                'gudang_tujuan' => $request->gudang_tujuan,
                'jumlah'        => $request->jumlah,
                'keterangan'    => $request->keterangan,
            ]);

            DB::commit();

            return redirect()
                ->route('mutasi-barang.index')
                ->with('success', 'Mutasi barang berhasil.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(MutasiBarang $mutasiBarang)
    {
        //
    }

    public function edit(MutasiBarang $mutasiBarang)
    {
        $barang = Barang::all();
        $gudang = Gudang::all();

        return view('mutasi.edit', [
            'mutasi' => $mutasiBarang,
            'barang' => $barang,
            'gudang' => $gudang
        ]);
    }

    public function update(Request $request, MutasiBarang $mutasiBarang)
    {
        $request->validate([
            'kode_mutasi'   => 'required|unique:mutasi_barangs,kode_mutasi,' . $mutasiBarang->id,
            'tanggal'       => 'required|date',
            'barang_id'     => 'required|exists:barangs,id',
            'gudang_asal'   => 'required|exists:gudangs,id',
            'gudang_tujuan' => 'required|exists:gudangs,id|different:gudang_asal',
            'jumlah'        => 'required|integer|min:1',
            'keterangan'    => 'nullable',
        ]);

        $mutasiBarang->update([
            'kode_mutasi'   => $request->kode_mutasi,
            'tanggal'       => $request->tanggal,
            'barang_id'     => $request->barang_id,
            'gudang_asal'   => $request->gudang_asal,
            'gudang_tujuan' => $request->gudang_tujuan,
            'jumlah'        => $request->jumlah,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('mutasi-barang.index')
            ->with('success', 'Mutasi berhasil diperbarui.');
    }

    public function destroy(MutasiBarang $mutasiBarang)
    {
        $mutasiBarang->delete();

        return redirect()
            ->route('mutasi-barang.index')
            ->with('success', 'Mutasi berhasil dihapus.');
    }
}