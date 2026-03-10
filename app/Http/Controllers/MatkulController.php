<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matkul = Matkul::all();
        return view('matkul.index', compact('matkul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matkul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:matkuls',
            'nama' => 'required',
            'jurusan' => 'required'
        ]);

        Matkul::create($request->all());
        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matkul $matkul)
    {
        return view('matkul.edit', compact('matkul'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matkul $matkul)
    {
        $request->validate([
            'kode' => 'required|unique:matkuls,kode,' . $matkul->id,
            'nama' => 'required',
            'jurusan' => 'required'
        ]);

        $matkul->update($request->all());
        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matkul $matkul)
    {
        $matkul->delete();
        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil dihapus!');
    }
}

