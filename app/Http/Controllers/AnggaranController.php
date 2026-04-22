<?php

namespace App\Http\Controllers;

use App\Models\Models\Anggaran;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggaran = Anggaran::all();
        return view('anggaran.index', compact('anggaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('anggaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_kegiatan' => 'required',
            'nama_kegiatan' => 'required',
            'pagu_awal' => 'required|numeric',
            'sisa_pagu' => 'required|numeric',
        ]);
        Anggaran::create($request->all());
        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Anggaran $anggaran)
    {
        return view('anggaran.show', compact('anggaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Anggaran $anggaran)
    {
        return view('anggaran.edit', compact('anggaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Anggaran $anggaran)
    {
        $request->validate([
            'kode_kegiatan' => 'required',
            'nama_kegiatan' => 'required',
            'pagu_awal' => 'required|numeric',
            'sisa_pagu' => 'required|numeric',
        ]);
        $anggaran->update($request->all());
        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anggaran $anggaran)
    {
        $anggaran->delete();
        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil dihapus');
    }
}
