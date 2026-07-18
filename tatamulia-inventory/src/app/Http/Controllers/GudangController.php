<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keyword = request('keyword');

        $gudang = Gudang::when($keyword, function ($query) use ($keyword) {

                $query->where('kode_gudang', 'like', "%{$keyword}%")
                      ->orWhere('nama_gudang', 'like', "%{$keyword}%")
                      ->orWhere('kota', 'like', "%{$keyword}%")
                      ->orWhere('alamat', 'like', "%{$keyword}%");

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('gudang.index', compact('gudang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gudang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_gudang' => 'required|unique:gudangs,kode_gudang',
            'nama_gudang' => 'required',
            'kota'         => 'required',
            'alamat'       => 'required',
        ]);

        Gudang::create([
            'kode_gudang' => $request->kode_gudang,
            'nama_gudang' => $request->nama_gudang,
            'kota'         => $request->kota,
            'alamat'       => $request->alamat,
        ]);

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Gudang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gudang $gudang)
    {
        return redirect()->route('gudang.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gudang $gudang)
    {
        return view('gudang.edit', compact('gudang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gudang $gudang)
    {
        $request->validate([
            'kode_gudang' => 'required|unique:gudangs,kode_gudang,' . $gudang->id,
            'nama_gudang' => 'required',
            'kota'         => 'required',
            'alamat'       => 'required',
        ]);

        $gudang->update([
            'kode_gudang' => $request->kode_gudang,
            'nama_gudang' => $request->nama_gudang,
            'kota'         => $request->kota,
            'alamat'       => $request->alamat,
        ]);

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Gudang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gudang $gudang)
    {
        $gudang->delete();

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Gudang berhasil dihapus.');
    }
}