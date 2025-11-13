<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    // Menampilkan daftar kasir
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    // Menampilkan form tambah kasir
    public function create()
    {
        return view('home.kasir.create');
    }

    // Menyimpan data kasir
    public function store(Request $request)
    {
        $request->validate([
            'nama_kasir' => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:kasirs,username',
            'password'   => 'required|string|min:8',
            'kd_kasir'   => 'required|string|min:5',
            'no_telp'    => 'required|string|max:20',
        ]);

        $kasir = new Kasir();
        $kasir->nama_kasir = $request->nama_kasir;
        $kasir->username   = $request->username;
        $kasir->password   = Hash::make($request->password);
        $kasir->kd_kasir   = $request->kd_kasir;
        $kasir->no_telp    = $request->no_telp;
        $kasir->save();

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil ditambahkan!');
    }

    // Menampilkan form edit kasir
    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    // Mengupdate data kasir
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kasir' => 'required|max:255',
            'username'   => 'required|max:255',
            'password'   => 'nullable|min:8',
            'kd_kasir'   => 'required|max:50',
            'no_telp'    => 'required|max:20',
        ]);

        $kasir = Kasir::findOrFail($id);
        $kasir->nama_kasir = $request->nama_kasir;
        $kasir->username   = $request->username;
        if ($request->filled('password')) {
            $kasir->password = Hash::make($request->password);
        }
        $kasir->kd_kasir   = $request->kd_kasir;
        $kasir->no_telp    = $request->no_telp;
        $kasir->save();

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil diperbarui!');
    }

    // Menghapus data kasir
    public function destroy($id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil dihapus!');
    }
}
