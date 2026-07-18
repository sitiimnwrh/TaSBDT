<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\Gudang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
    $keyword = request('keyword');

    $barang = Barang::with([
            'kategori',
            'satuan',
            'supplier',
            'gudang'
        ])
        ->when($keyword, function ($query) use ($keyword) {

            $query->where(function ($q) use ($keyword) {

                $q->where('kode_barang', 'like', "%{$keyword}%")
                  ->orWhere('nama_barang', 'like', "%{$keyword}%")
                  ->orWhereHas('kategori', function ($q) use ($keyword) {
                      $q->where('nama_kategori', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('supplier', function ($q) use ($keyword) {
                      $q->where('nama_supplier', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('gudang', function ($q) use ($keyword) {
                      $q->where('nama_gudang', 'like', "%{$keyword}%");
                  });

            });

        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $satuan = Satuan::all();
        $supplier = Supplier::all();
        $gudang = Gudang::all();

        return view('barang.create', compact(
            'kategori',
            'satuan',
            'supplier',
            'gudang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan_id' => 'required|exists:satuans,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'stok' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        Barang::create($request->all());

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        //
    }

    public function edit(Barang $barang)
    {
        $kategori = Kategori::all();
        $satuan = Satuan::all();
        $supplier = Supplier::all();
        $gudang = Gudang::all();

        return view('barang.edit', compact(
            'barang',
            'kategori',
            'satuan',
            'supplier',
            'gudang'
        ));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan_id' => 'required|exists:satuans,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'stok' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        $barang->update($request->all());

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}