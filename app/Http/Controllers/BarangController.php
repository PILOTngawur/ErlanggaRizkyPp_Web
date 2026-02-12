<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $barang = Barang::simplePaginate(10);
        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'kode_barang' => 'required|integer',
            'nama_barang' => 'required|string|max:50',
            'harga_barang' => 'required|integer',
        ]);
        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang,
        ]);
        return redirect()->route('barang.index')->with('success', 'Barang Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kode_barang)
    {
        //
        $barang = Barang::findOrFail($kode_barang);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kode_barang)
    {
                
        //
        $request->validate([
            'nama_barang' => 'required|string|max:50',
            'harga_barang' => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($kode_barang);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang,
        ]);
        return redirect()->route('barang.index')->with('success', 'Barang Berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_barang)
    {
        //
        $barang = Barang::findOrFail($kode_barang);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'barang Berhasil dihapus');
    }
}
