<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class AlatController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alats = Alat::all();
        return view('alat.index', compact('alats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|max:100',
            'tahun'     => 'required|integer',
            'merek'     => 'required|max:60',
            'lokasi'    => 'required|max:10',
        ]);

        Alat::create($request->all());

        return redirect()->route('alat.index')->with('success', 'Data alat medis berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Kosongkan saja atau tidak perlu digunakan
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat' => 'required|max:100',
            'tahun'     => 'required|integer',
            'merek'     => 'required|max:60',
            'lokasi'    => 'required|max:10',
        ]);

        $alat->update($request->all());

        return redirect()->route('alat.index')->with('success', 'Data alat medis berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Data alat medis berhasil dihapus!');
    }
}