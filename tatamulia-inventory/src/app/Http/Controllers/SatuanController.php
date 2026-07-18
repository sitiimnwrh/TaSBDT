<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $satuan = Satuan::when($keyword, function ($query) use ($keyword) {

            $query->where('kode_satuan', 'like', "%$keyword%")
                  ->orWhere('nama_satuan', 'like', "%$keyword%");

        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('satuan.index', compact('satuan', 'keyword'));
    }

    public function create()
    {
        return view('satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'kode_satuan' => 'required|unique:satuans',
            'nama_satuan' => 'required',

        ]);

        Satuan::create([

            'kode_satuan' => $request->kode_satuan,
            'nama_satuan' => $request->nama_satuan,
            'keterangan' => $request->keterangan,

        ]);

        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil ditambahkan.');
    }

    public function show(Satuan $satuan)
    {
        //
    }

    public function edit(Satuan $satuan)
    {
        return view('satuan.edit', compact('satuan'));
    }

    public function update(Request $request, Satuan $satuan)
    {
        $request->validate([

            'kode_satuan' => 'required|unique:satuans,kode_satuan,' . $satuan->id,
            'nama_satuan' => 'required',

        ]);

        $satuan->update([

            'kode_satuan' => $request->kode_satuan,
            'nama_satuan' => $request->nama_satuan,
            'keterangan' => $request->keterangan,

        ]);

        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil diupdate.');
    }

    public function destroy(Satuan $satuan)
    {
        $satuan->delete();

        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil dihapus.');
    }
}