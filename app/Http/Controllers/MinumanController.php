<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use App\Models\Jenis;  // Impor model Jenis jika diperlukan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MinumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $minuman = Minuman::all();
        return view('home.minuman.index', compact('minuman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.minuman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_minuman' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $validated;

        if ($request->hasFile('photo')) {
            // Generate a unique file name
            $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $data['photo'] = $request->file('photo')->storeAs('public/images', $fileName);
        }

        Minuman::create($data);
        return redirect()->route('minuman.index')->with('success', 'Minuman berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not implemented yet
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $minuman = Minuman::findOrFail($id);
        return view('home.minuman.edit', compact('minuman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $minuman = Minuman::findOrFail($id);

        $validated = $request->validate([
            'nama_minuman' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $validated;

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($minuman->photo) {
                Storage::delete($minuman->photo);
            }

            // Store the new photo with a unique name
            $fileName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $data['photo'] = $request->file('photo')->storeAs('public/images', $fileName);
        }

        $minuman->update($data);
        return redirect()->route('minuman.index')->with('success', 'Minuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $minuman = Minuman::findOrFail($id);

        // Delete the photo if it exists
        if ($minuman->photo) {
            Storage::delete($minuman->photo);
        }

        $minuman->delete();
        return redirect()->route('minuman.index')->with('success', 'Minuman berhasil dihapus.');
    }
}
