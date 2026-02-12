<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pelanggan = Pelanggan::simplePaginate(10);
        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'no_pelanggan' => 'required|integer',
            'nama_pelanggan' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
        ]);
        Pelanggan::create([
            'no_pelanggan' => $request->no_pelanggan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
        ]);
        return redirect()->route('pelanggan.index')->with('success', 'Barang Berhasil Ditambahkan');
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
    public function edit(string $no_pelanggan)
    {
        //
        $pelanggan = Pelanggan::findOrFail($no_pelanggan);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $no_pelanggan)
    {
        //
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
        ]);

        $pelanggan = Pelanggan::findOrFail($no_pelanggan);
        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
        ]);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $no_pelanggan)
    {
        //
        $pelanggan = Pelanggan::findOrFail($no_pelanggan);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'pelanggan Berhasil dihapus');
    }
}
