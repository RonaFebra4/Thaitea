<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::orderBy('tgl', 'desc')->get();
        return view('penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penjualan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_bon' => 'required|unique:penjualans,no_bon|max:50',
            'total' => 'required|numeric|min:0',
            'tgl' => 'required|date',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:belum_bayar,lunas,batal',
            'kd_kasir' => 'required|max:50',
        ]);

        Penjualan::create([
            'no_bon' => $request->no_bon,
            'total' => $request->total,
            'tgl' => $request->tgl,
            'diskon' => $request->diskon ?? 0,
            'status' => $request->status,
            'kd_kasir' => $request->kd_kasir,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return view('penjualan.edit', compact('penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $request->validate([
            'no_bon' => 'required|max:50|unique:penjualans,no_bon,' . $penjualan->id,
            'total' => 'required|numeric|min:0',
            'tgl' => 'required|date',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:belum_bayar,lunas,batal',
            'kd_kasir' => 'required|max:50',
        ]);

        $penjualan->update([
            'no_bon' => $request->no_bon,
            'total' => $request->total,
            'tgl' => $request->tgl,
            'diskon' => $request->diskon ?? 0,
            'status' => $request->status,
            'kd_kasir' => $request->kd_kasir,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil dihapus.');
    }
}
