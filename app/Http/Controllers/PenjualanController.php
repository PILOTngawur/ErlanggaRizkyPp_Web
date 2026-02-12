<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $penjualan = Penjualan::simplePaginate(10);
        return view('penjualan.index', compact('penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('penjualan.create', [
        'pelanggan' => Pelanggan::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd ($request);

        $request->validate([
            'faktur' => 'required|integer',
            'no_pelanggan' => 'required|integer',
            'tanggal_penjualan' => 'required',
        ]);
        Penjualan::create([
            'faktur' => $request->faktur,
            'no_pelanggan' => $request->no_pelanggan,
            'tanggal_penjualan' => $request->tanggal_penjualan,
        ]);
        return redirect()->route('penjualan.index')->with('success', 'Penjualan Berhasil');
    }


    public function destroy(string $faktur)
    {
        //
        $penjualan = Penjualan::findOrFail($faktur);
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Data Berhasil dihapus');
    }

}